<?php
/**
 * Paid Memberships Pro Integration
 *
 * @package MakerBud
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Redirect membership checkout to preserve language and tracking params
 */
function makerbud_pmpro_checkout_url($url, $level_id) {
    $current_lang = makerbud_determine_language();
    $url = add_query_arg('lang', $current_lang, $url);

    // Preserve UTM / referral parameters from the landing page
    $utm_params = array('utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'ref');
    foreach ($utm_params as $param) {
        if (!empty($_GET[$param])) {
            $url = add_query_arg($param, sanitize_text_field($_GET[$param]), $url);
        }
    }

    return $url;
}
add_filter('pmpro_checkout_url', 'makerbud_pmpro_checkout_url', 10, 2);

/**
 * Remove unwanted large logo image from PMPro page content
 */
function makerbud_remove_unwanted_logo_from_content($content) {
    global $post;
    if (!$post) {
        return $content;
    }

    $pmpro_pages = array(
        'membership-account',
        'membership-checkout',
        'membership-billing',
        'membership-cancel',
        'membership-confirmation',
        'membership-invoice',
        'membership-levels',
    );

    $current_slug = get_post_field('post_name', $post->ID);
    if (!in_array($current_slug, $pmpro_pages)) {
        return $content;
    }

    $pattern = '/<p>\s*<img[^>]*src="[^"]*MakerbudBlueLogo[^"]*"[^>]*>\s*<\/p>/i';
    $content = preg_replace($pattern, '', $content);
    $pattern = '/<img[^>]*src="[^"]*MakerbudBlueLogo[^"]*"[^>]*>/i';
    $content = preg_replace($pattern, '', $content);

    return $content;
}
add_filter('the_content', 'makerbud_remove_unwanted_logo_from_content', 10, 1);

/**
 * Add language and UTM/referral tracking to PMPro checkout form
 */
function makerbud_pmpro_checkout_after_form() {
    $current_lang = makerbud_determine_language();
    ?>
    <input type="hidden" name="lang" value="<?php echo esc_attr($current_lang); ?>">
    <?php
    $utm_params = array('utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'ref');
    foreach ($utm_params as $param) {
        $value = !empty($_GET[$param]) ? sanitize_text_field($_GET[$param]) : '';
        if ($value !== '') {
            echo '<input type="hidden" name="' . esc_attr($param) . '" value="' . esc_attr($value) . '">' . "\n";
        }
    }
}
add_action('pmpro_checkout_after_form', 'makerbud_pmpro_checkout_after_form');

/**
 * Add lang param to PMPro confirmation redirect
 */
function makerbud_pmpro_confirmation_url($url) {
    return add_query_arg('lang', makerbud_determine_language(), $url);
}
add_filter('pmpro_confirmation_url', 'makerbud_pmpro_confirmation_url');

/**
 * Helper: PMPro URL with current language preserved
 */
function makerbud_pmpro_url($page) {
    if (!function_exists('pmpro_url')) {
        $fallbacks = array(
            'levels'       => home_url('/membership-levels/'),
            'checkout'     => home_url('/membership-checkout/'),
            'account'      => home_url('/dashboard/'),
            'billing'      => home_url('/membership-billing/'),
            'cancel'       => home_url('/membership-cancel/'),
            'confirmation' => home_url('/membership-confirmation/'),
            'invoice'      => home_url('/membership-invoice/'),
            'profile'      => home_url('/profile/'),
        );
        $url = isset($fallbacks[$page]) ? $fallbacks[$page] : home_url('/');
        return makerbud_preserve_lang_in_url($url);
    }

    // Force account page to dashboard
    if ($page === 'account') {
        $url = home_url('/dashboard/');
    } else {
        $url = pmpro_url($page);
    }

    $lang = makerbud_determine_language();
    return add_query_arg('lang', $lang, $url);
}

/**
 * Filter PMPro page URLs directly
 */
function makerbud_pmpro_pages_custom_urls($url, $page) {
    if ($page === 'account') {
        return home_url('/dashboard/');
    }
    return $url;
}
add_filter('pmpro_pages_shortcode_account_url', function() { return home_url('/dashboard/'); });

/**
 * PMPro Level Translation - Official Recipe
 * https://www.paidmembershipspro.com/translate-membership-level-information/
 */
function makerbud_translate_pmpro_level_info($level) {
    if (empty($level) || !is_object($level)) {
        return $level;
    }
    $lang = makerbud_determine_language();
    if ($lang !== 'es') return $level;

    if (!empty($level->name)) $level->name = __($level->name, 'paid-memberships-pro');
    if (!empty($level->description)) $level->description = __($level->description, 'paid-memberships-pro');
    if (!empty($level->confirmation)) $level->confirmation = __($level->confirmation, 'paid-memberships-pro');

    return $level;
}
add_filter('pmpro_get_membership_level', 'makerbud_translate_pmpro_level_info', 10, 1);
add_filter('pmpro_checkout_level', 'makerbud_translate_pmpro_level_info', 10, 1);

/**
 * Robust Translation for dynamically assembled PMPro Strings
 */
function makerbud_translate_checkout_dynamic_texts($text) {
    if (makerbud_determine_language() !== 'es' || !is_string($text)) return $text;

    $replacements = array(
        'You have selected the' => 'Has seleccionado el',
        'membership level.' => 'nivel de membresía.',
        'The price for membership is' => 'El precio de la membresía es',
        'now.' => 'ahora.',
        'now' => 'ahora',
        'now and then' => 'ahora y luego',
        'Membership expires after' => 'La membresía vence después de',
        'Do you have a discount code?' => '¿Tienes un código de descuento?',
    );

    return strtr($text, $replacements);
}
add_filter('the_content', 'makerbud_translate_checkout_dynamic_texts', 99, 1);
add_filter('pmpro_level_cost_text', 'makerbud_translate_checkout_dynamic_texts', 99, 1);
add_filter('pmpro_checkout_message', 'makerbud_translate_checkout_dynamic_texts', 99, 1);



/**
 * Single gettext filter for PMPro dynamic strings
 * Consolidated from multiple conflicting filters
 */
function makerbud_translate_pmpro_gettext($translated, $text, $domain) {
    if ($domain !== 'paid-memberships-pro') {
        return $translated;
    }

    $lang = makerbud_determine_language();
    if ($lang !== 'es') {
        return $translated;
    }

    $map = array(
        // Template strings for message assembly
        'You have selected the %s membership level.' => 'Has seleccionado el nivel de membresía %s.',
        'membership level.' => 'nivel de membresía.',
        'The price for membership is %s now.' => 'El precio de la membresía es %s ahora.',
        'now.' => 'ahora.',
        // Discount code
        'Do you have a discount code?' => '¿Tienes un código de descuento?',
        // Full description string
        'Try all Premium features free for 30 days and see how Makerbud can help you save time, stay organized, and grow your business.' => 'Prueba todas las funciones Premium gratis durante 30 días y descubre cómo MakerBud puede ayudarte a ahorrar tiempo, mantenerte organizado y hacer crecer tu negocio.',
        'Membership Checkout' => 'Pago de Membresía',
        'Membership Information' => 'Información de Membresía',
        'Account Information' => 'Información de la Cuenta',
        'You have selected the' => 'Has seleccionado el',
        'membership level' => 'nivel de membresía',
        'The price for membership is' => 'El precio de la membresía es',
        'now' => 'ahora',
        'and then' => 'y luego',
        'Membership expires after' => 'La membresía expira después de',
        'per' => 'por',
        'after' => 'después de',
        'the first' => 'el primer',
        'Free Premium Trial' => 'Prueba Premium Gratuita',
        'Free' => 'Gratis',
        'Basic' => 'Básico',
        'Premium' => 'Premium',
        'Professional' => 'Profesional',
        'Enjoy all the benefits of the Premium Membership For 30 Days!' => '¡Disfruta de todos los beneficios de la Membresía Premium por 30 Días!',
        'A simple and affordable way to get started with Makerbud. The Basic Plan is perfect for makers and small businesses who want an easy way to manage 1 machine, organize unlimited clients, create quotes, track costs, and stay on top of finances.' => 'Una forma simple y asequible de comenzar con MakerBud. El Plan Básico es perfecto para creadores y pequeñas empresas que desean una manera fácil de gestionar 1 máquina, organizar clientes ilimitados, crear cotizaciones, rastrear costos y mantenerse al día con las finanzas.',
        'A great fit for growing businesses that need more flexibility. With the Premium Plan, you can manage up to 3 machines, handle unlimited clients, and access more powerful tools for quoting, cost tracking, and business management, all with priority support when you need it.' => 'Ideal para negocios en crecimiento que necesitan más flexibilidad. Con el Plan Premium, puedes gestionar hasta 3 máquinas, manejar clientes ilimitados y acceder a herramientas más poderosas para cotización, seguimiento de costos y gestión empresarial, todo con soporte prioritario cuando lo necesitas.',
        'Made for businesses that are ready for more. The Professional Plan gives you the freedom to manage unlimited machines, work with unlimited clients, and handle larger or more complex projects with ease. It also includes priority access to new features and dedicated support to help your business keep growing.' => 'Diseñado para negocios que están listos para más. El Plan Profesional te da la libertad de gestionar máquinas ilimitadas, trabajar con clientes ilimitados y manejar proyectos más grandes o complejos con facilidad. También incluye acceso prioritario a nuevas funciones y soporte dedicado para ayudar a tu negocio a seguir creciendo.',
        'Try all Premium features free for 30 days and see how Makerbud can help you save time, stay organized, and grow your business.' => 'Prueba todas las funciones Premium gratis durante 30 días y descubre cómo MakerBud puede ayudarte a ahorrar tiempo, mantenerte organizado y hacer crecer tu negocio.',
        'Log in here' => 'Inicia sesión aquí',
        'Log in' => 'Iniciar sesión',
        'Checkout' => 'Pagar',
        'Level' => 'Nivel',
        'Month' => 'Mes',
        'Months' => 'Meses',
        'Year' => 'Año',
        'Years' => 'Años',
        'Day' => 'Día',
        'Days' => 'Días',
        'Week' => 'Semana',
        'Weeks' => 'Semanas',
        'Membership Account' => 'Cuenta de Membresía',
        'Your Membership' => 'Tu Membresía',
        'Membership Level' => 'Nivel de Membresía',
        'Expiration' => 'Vencimiento',
        'Never' => 'Sin fecha de vencimiento',
        'Billing Information' => 'Información de Facturación',
        'Payment Method' => 'Método de Pago',
        'Invoices' => 'Facturas',
        'Invoice' => 'Factura',
        'Date' => 'Fecha',
        'Amount' => 'Monto',
        'Status' => 'Estado',
        'Update Billing Information' => 'Actualizar Información de Pago',
        'Cancel Your Membership' => 'Cancelar Membresía',
        'Cancel' => 'Cancelar',
        'Confirm Cancellation' => 'Confirmar Cancelación',
        'Select a Membership Level' => 'Selecciona un Plan',
        'Membership Levels' => 'Planes de Membresía',
        'Submit and Checkout' => 'Confirmar y Pagar',
        'Change Membership Level' => 'Cambiar Plan',
        'Profile' => 'Perfil',
        'Username' => 'Usuario',
        'Email Address' => 'Correo Electrónico',
        'First Name' => 'Nombre',
        'Last Name' => 'Apellido',
        'Password' => 'Contraseña',
        'Confirm Password' => 'Confirmar Contraseña',
        'Save Changes' => 'Guardar Cambios',
        'Order' => 'Orden',
        'Success' => 'Éxito',
        'Pending' => 'Pendiente',
        'Token' => 'Token',
        'Gateway' => 'Pasarela',
        'per month' => 'por mes',
        'per year' => 'por año',
        'Select' => 'Seleccionar',
        'Current Level' => 'Plan Actual',
        'Confirm Email Address' => 'Confirmar Correo Electrónico',
        'Already have an account?' => '¿Ya tienes una cuenta?',
        'Log In' => 'Iniciar Sesión',
        'Check Out with PayPal' => 'Pagar con PayPal',
        'Check Out With PayPal' => 'Pagar con PayPal',
        'Click here to enter your discount code' => 'Haz clic aquí para ingresar tu código de descuento',
        'Billing Address' => 'Dirección de Facturación',
        'Payment Information' => 'Información de Pago',
        'Apply' => 'Aplicar',
        'Membership Level Description' => 'Descripción del Nivel de Membresía',
        'Discount Code' => 'Código de Descuento',
        'Expiration Date' => 'Fecha de Vencimiento',
        'Security Code' => 'Código de Seguridad (CVV)',
        'Card Number' => 'Número de Tarjeta',
        'Card Type' => 'Tipo de Tarjeta',
        'Membership' => 'Membresía',
        'Discount' => 'Descuento',
        'Tax' => 'Impuesto',
        'Total' => 'Total',
        'now and then' => 'ahora y luego',
        'per Month' => 'por Mes',
        'per Year' => 'por Año',
        'free' => 'gratis',
    );

    return isset($map[$text]) ? $map[$text] : $translated;
}
add_filter('gettext', 'makerbud_translate_pmpro_gettext', 10, 3);
add_filter('gettext_with_context', function($translated, $text, $context, $domain) {
    return makerbud_translate_pmpro_gettext($translated, $text, $domain);
}, 10, 4);

/**
 * Translate PMPro page titles
 */
function makerbud_translate_pmpro_page_title($title, $id = null) {
    if (!is_admin() && is_page()) {
        $lang = makerbud_determine_language();
        if ($lang === 'es') {
            $slug = get_post_field('post_name', $id);
            $title_map = array(
                'membership-checkout' => 'Pago de Membresía',
                'membership-account' => 'Cuenta de Membresía',
                'membership-billing' => 'Información de Facturación',
                'membership-cancel' => 'Cancelar Membresía',
                'membership-confirmation' => 'Confirmación de Pedido',
                'membership-invoice' => 'Factura',
                'membership-levels' => 'Planes de Membresía',
            );
            if (isset($title_map[$slug])) {
                return $title_map[$slug];
            }
        }
    }
    return $title;
}
add_filter('the_title', 'makerbud_translate_pmpro_page_title', 10, 2);

/**
 * Custom pricing display shortcode
 */
function makerbud_pricing_display() {
    if (!function_exists('pmpro_getAllLevels')) {
        return '<p>' . __('Pricing plans will be available soon.', 'makerbud') . '</p>';
    }

    $levels = pmpro_getAllLevels(false, true);
    $current_lang = makerbud_determine_language();

    $price_to_level_id = array();
    foreach ($levels as $level) {
        $price_key = (string) round((float) $level->initial_payment, 2);
        $price_to_level_id[$price_key] = (int) $level->id;
    }

    $plans = array(
        array(
            'name_key' => 'plan_free_name',
            'price' => 0,
            'display_price' => 'Free',
            'desc_keys' => array('plan_free_desc_1', 'plan_free_desc_2', 'plan_free_desc_3'),
            'featured' => false,
            'fallback_level_id' => 4,
        ),
        array(
            'name_key' => 'plan_basic_name',
            'price' => 20,
            'display_price' => '$20',
            'desc_keys' => array('plan_basic_desc_1', 'plan_basic_desc_2', 'plan_basic_desc_3'),
            'featured' => false,
            'fallback_level_id' => 1,
        ),
        array(
            'name_key' => 'plan_premium_name',
            'price' => 30,
            'display_price' => '$30',
            'desc_keys' => array('plan_premium_desc_1', 'plan_premium_desc_2', 'plan_premium_desc_3'),
            'featured' => true,
            'fallback_level_id' => 2,
        ),
        array(
            'name_key' => 'plan_professional_name',
            'price' => 45,
            'display_price' => '$45',
            'desc_keys' => array('plan_professional_desc_1', 'plan_professional_desc_2', 'plan_professional_desc_3'),
            'featured' => false,
            'fallback_level_id' => 3,
        ),
    );

    ob_start();
    ?>
    <div class="pricing-grid">
        <?php foreach ($plans as $plan):
            $price_key    = (string) round((float) $plan['price'], 2);
            $level_id     = isset($price_to_level_id[$price_key]) ? $price_to_level_id[$price_key] : (int) $plan['fallback_level_id'];
            $checkout_url = $level_id > 0 ? makerbud_pmpro_url('checkout') . '&level=' . $level_id : makerbud_pmpro_url('levels');
            $is_free      = ((float) $plan['price'] === 0.0);
            
            // Current level check
            $is_current = false;
            if (is_user_logged_in()) {
                $current_user_level = pmpro_getMembershipLevelForUser();
                if ($current_user_level && (int)$current_user_level->id === (int)$level_id) {
                    $is_current = true;
                }
            }
        ?>
        <div class="pricing-card <?php echo $plan['featured'] ? 'featured' : ''; ?> <?php echo $is_current ? 'current-plan' : ''; ?>" data-level="<?php echo esc_attr($level_id); ?>">
            <?php if ($plan['featured']): ?>
                <div class="pricing-badge"><?php echo esc_html(__t('pricing_most_popular')); ?></div>
            <?php endif; ?>

            <?php if ($is_current): ?>
                <div class="pricing-card__current-tag"><i class="fas fa-check-circle"></i> <?php echo $lang === 'es' ? 'Tu Plan Actual' : 'Your Current Plan'; ?></div>
            <?php endif; ?>

            <p class="pricing-card__name" style="text-align:center;"><?php echo esc_html(__t($plan['name_key'])); ?></p>

            <div class="pricing-card__price">
                <?php echo esc_html($plan['display_price']); ?>
            </div>
            <p class="pricing-card__price-sub">
                <?php echo $is_free ? '' : esc_html(__t('pricing_per_month')); ?>
            </p>

            <div class="pricing-card__divider"></div>

            <ul class="pricing-card__features">
                <?php foreach ($plan['desc_keys'] as $desc_key):
                    $desc_text = __t($desc_key);
                    if (!empty($desc_text)): ?>
                    <li class="pricing-card__feature">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo esc_html($desc_text); ?></span>
                    </li>
                <?php endif; endforeach; ?>
            </ul>

            <?php if ($is_current): ?>
                <div class="btn btn-secondary disabled" style="width:100%;justify-content:center;cursor:default;">
                    <?php echo $lang === 'es' ? 'Plan Actual' : 'Current Plan'; ?>
                </div>
            <?php else: ?>
                <a href="<?php echo esc_url($checkout_url); ?>" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <?php echo $is_free ? esc_html(__t('pricing_get_started')) : esc_html(__t('pricing_order_now')); ?>
                </a>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('makerbud_pricing', 'makerbud_pricing_display');

/**
 * Override PMPro shortcodes with fully-styled custom versions
 */
add_action('init', 'makerbud_override_pmpro_shortcodes', 20);
function makerbud_override_pmpro_shortcodes() {
    remove_shortcode('pmpro_account');
    remove_shortcode('pmpro_invoice');
    remove_shortcode('pmpro_login');
    remove_shortcode('pmpro_levels');
    add_shortcode('pmpro_account', 'makerbud_sc_account');
    add_shortcode('pmpro_invoice', 'makerbud_sc_invoice');
    add_shortcode('pmpro_login',   'makerbud_sc_login');
    add_shortcode('pmpro_levels',  'makerbud_pricing_display');
}

/* -------------------------------------------------------
   [pmpro_login] — styled login form
------------------------------------------------------- */
function makerbud_sc_login($atts = array()) {
    $lang = makerbud_determine_language();
    if (is_user_logged_in()) {
        return '<script>window.location.href="' . esc_js(makerbud_pmpro_url('account')) . '";</script>';
    }
    $t = array(
        'title'    => $lang === 'es' ? 'Iniciar Sesión'                  : 'Log In',
        'subtitle' => $lang === 'es' ? 'Accede a tu cuenta MakerBud'     : 'Sign in to your MakerBud account',
        'email'    => $lang === 'es' ? 'Usuario o Correo Electrónico'    : 'Username or Email Address',
        'pass'     => $lang === 'es' ? 'Contraseña'                      : 'Password',
        'remember' => $lang === 'es' ? 'Recordarme'                      : 'Remember Me',
        'login'    => $lang === 'es' ? 'Iniciar Sesión'                  : 'Log In',
        'lost'     => $lang === 'es' ? '¿Olvidaste tu contraseña?'       : 'Lost your password?',
        'signup'   => $lang === 'es' ? '¿No tienes cuenta?'              : "Don't have an account?",
        'cta'      => $lang === 'es' ? 'Regístrate →'                    : 'Sign up →',
    );
    ob_start(); ?>
<div class="pmpro-login-split">
    <div class="pmpro-login-marketing">
        <span class="pmpro-login-badge"><i class="fas fa-rocket"></i> <?php echo $lang === 'es' ? 'Bienvenido de nuevo' : 'Welcome Back'; ?></span>
        <h2 class="marketing-title"><?php echo $lang === 'es' ? 'Gestiona tu taller como un Profesional' : 'Manage your workshop like a Pro'; ?></h2>
        <p class="marketing-desc"><?php echo $lang === 'es' ? 'Vuelve a acceder a tus proyectos, clientes y finanzas con MakerBud.' : 'Get back to managing your projects, clients, and financials with MakerBud.'; ?></p>
        
        <ul class="marketing-list">
            <li><i class="fas fa-check-circle"></i> <span><?php echo $lang === 'es' ? 'Cotizaciones rápidas y precisas' : 'Quick and accurate quoting'; ?></span></li>
            <li><i class="fas fa-check-circle"></i> <span><?php echo $lang === 'es' ? 'Seguimiento de producción' : 'Production tracking'; ?></span></li>
            <li><i class="fas fa-check-circle"></i> <span><?php echo $lang === 'es' ? 'Control financiero total' : 'Full financial control'; ?></span></li>
        </ul>
        
        <div class="marketing-quote">
            <p>"<?php echo $lang === 'es' ? 'MakerBud ha cambiado por completo cómo gestiono mi negocio.' : 'MakerBud has completely changed how I run my business.'; ?>"</p>
            <span>- Jorge R., Maker</span>
        </div>
    </div>
    
    <div class="pmpro-login-card">
        <div class="pmpro-login-icon">
            <i class="fas fa-user-lock"></i>
        </div>
        <h2 class="pmpro-login-title"><?php echo esc_html($t['title']); ?></h2>
        <p class="pmpro-login-subtitle"><?php echo esc_html($t['subtitle']); ?></p>
        
        <?php if (isset($_GET['login']) && $_GET['login'] === 'failed'): ?>
            <div style="background:#fee2e2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:20px; font-size:0.88rem; text-align:center;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $lang === 'es' ? 'Usuario o contraseña incorrectos.' : 'Incorrect username or password.'; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['reset']) && $_GET['reset'] === 'success'): ?>
            <div style="background:#dcfce7; border:1px solid #bbf7d0; color:#166534; padding:12px 16px; border-radius:12px; margin-bottom:20px; font-size:0.88rem; text-align:center;">
                <i class="fas fa-check-circle"></i> <?php echo $lang === 'es' ? 'Contraseña actualizada con éxito. Ya puedes iniciar sesión.' : 'Password updated successfully. You can now log in.'; ?>
            </div>
        <?php endif; ?>
        
        <?php wp_login_form(array(
            'redirect'       => makerbud_pmpro_url('account'),
            'label_username' => $t['email'],
            'label_password' => $t['pass'],
            'label_remember' => $t['remember'],
            'label_log_in'   => $t['login'],
            'remember'       => true,
        )); ?>
        
        <div class="pmpro-login-footer">
            <p class="pmpro-login-lost">
                <a href="<?php echo esc_url(wp_lostpassword_url()); ?>"><?php echo esc_html($t['lost']); ?></a>
            </p>
            <p class="pmpro-login-signup">
                <?php echo esc_html($t['signup']); ?>
                <a href="<?php echo esc_url(home_url('/#pricing')); ?>"><?php echo esc_html($t['cta']); ?></a>
            </p>
        </div>
    </div>
</div>
<?php return ob_get_clean();
}

/* -------------------------------------------------------
   [pmpro_account] — card-based account dashboard
------------------------------------------------------- */
function makerbud_sc_account($atts = array()) {
    if (!is_user_logged_in()) {
        return '<script>window.location.href="' . esc_js(home_url('/log-in/')) . '";</script>';
    }
    $lang       = makerbud_determine_language();
    $user       = wp_get_current_user();
    $user_id    = $user->ID;
    $initial    = strtoupper(substr($user->display_name ?: $user->user_login, 0, 1));
    $app_url    = 'https://app.makerbud.net';
    $membership = function_exists('pmpro_getMembershipLevelForUser') ? pmpro_getMembershipLevelForUser($user_id) : null;
    if ($membership && !empty($membership->enddate) && $membership->enddate !== '0000-00-00 00:00:00') {
        $expiry = date_i18n(get_option('date_format'), strtotime($membership->enddate));
    } else {
        $expiry = $lang === 'es' ? 'Sin vencimiento' : 'No expiry date';
    }
    ob_start(); ?>
<div class="mb-account">

    <div style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);border-radius:20px;padding:24px 28px;margin-bottom:20px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
        <div style="width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;color:#fff;flex-shrink:0;"><?php echo esc_html($initial); ?></div>
        <div style="flex:1;min-width:120px;">
            <p style="margin:0;color:#fff;font-size:1.1rem;font-weight:800;"><?php echo ($lang==='es'?'¡Hola, ':'Welcome, ').esc_html($user->display_name ?: $user->user_login).'!'; ?></p>
            <p style="margin:3px 0 0;color:rgba(255,255,255,.75);font-size:.83rem;"><?php echo esc_html($user->user_email); ?></p>
        </div>
        <?php $handoff_url = home_url('/?makerbud_handoff=1'); ?>
        <a href="<?php echo esc_url($handoff_url); ?>" style="background:#fff;color:#667eea;font-weight:700;padding:10px 20px;border-radius:12px;text-decoration:none;display:inline-flex;align-items:center;gap:7px;font-size:.88rem;box-shadow:0 4px 14px rgba(0,0,0,.14);white-space:nowrap;">
            <i class="fas fa-rocket"></i> <?php echo $lang==='es'?'Abrir App':'Open App'; ?>
        </a>
    </div>

    <?php if ($membership): ?>
    <div style="background:#fff;border:1.5px solid #c8d2ff;border-radius:20px;padding:22px 26px;margin-bottom:20px;box-shadow:0 4px 18px rgba(60,72,138,.08);">
        <p style="font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#667eea;margin:0 0 12px;"><?php echo $lang==='es'?'Tu Membresía':'Your Membership'; ?></p>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
            <div>
                <p style="font-size:1.25rem;font-weight:800;color:#1a1f3a;margin:0 0 6px;"><?php echo esc_html($membership->name); ?></p>
                <span style="background:#dcfce7;color:#166534;padding:3px 12px;border-radius:999px;font-size:.76rem;font-weight:700;"><?php echo $lang==='es'?'✓ Activa':'✓ Active'; ?></span>
            </div>
            <div style="text-align:right;">
                <p style="color:#64748b;font-size:.8rem;margin:0;"><?php echo $lang==='es'?'Vencimiento':'Expires'; ?></p>
                <p style="color:#1a1f3a;font-weight:700;margin:3px 0 0;font-size:.88rem;"><?php echo esc_html($expiry); ?></p>
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap;">
            <a href="<?php echo esc_url(makerbud_pmpro_url('levels')); ?>" style="flex:1;min-width:140px;background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;font-weight:700;padding:11px 16px;border-radius:12px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:7px;font-size:.86rem;">
                <i class="fas fa-arrow-up"></i> <?php echo $lang==='es'?'Cambiar Plan':'Upgrade Plan'; ?>
            </a>
            <a href="<?php echo esc_url(makerbud_pmpro_url('billing')); ?>" style="flex:1;min-width:140px;background:#fff;color:#667eea;font-weight:700;padding:11px 16px;border-radius:12px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:7px;border:1.5px solid #c8d2ff;font-size:.86rem;">
                <i class="fas fa-credit-card"></i> <?php echo $lang==='es'?'Facturación':'Billing Info'; ?>
            </a>
        </div>
    </div>
    <?php else: ?>
    <div style="background:#f0f4ff;border:1.5px solid #c8d2ff;border-radius:20px;padding:28px 24px;text-align:center;margin-bottom:20px;">
        <i class="fas fa-crown" style="font-size:2rem;color:#667eea;margin-bottom:12px;display:block;"></i>
        <p style="font-size:1.05rem;font-weight:700;color:#1a1f3a;margin-bottom:14px;"><?php echo $lang==='es'?'Sin membresía activa':'No active membership'; ?></p>
        <a href="<?php echo esc_url(makerbud_pmpro_url('levels')); ?>" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;font-weight:700;padding:11px 22px;border-radius:12px;text-decoration:none;display:inline-flex;align-items:center;gap:7px;">
            <i class="fas fa-rocket"></i> <?php echo $lang==='es'?'Ver Planes':'View Plans'; ?>
        </a>
    </div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:12px;">
        <?php
        $links = array(
            array('fas fa-file-invoice-dollar','#667eea', $lang==='es'?'Historial de Pagos':'Payment History',   makerbud_pmpro_url('invoice')),
            array('fas fa-user',               '#10b981', $lang==='es'?'Actualizar Perfil':'Update Profile',      get_edit_profile_url()),
            array('fas fa-lock',               '#f59e0b', $lang==='es'?'Cambiar Contraseña':'Change Password',    get_edit_profile_url().'#password'),
            array('fas fa-times-circle',       '#ef4444', $lang==='es'?'Cancelar Membresía':'Cancel Membership',  makerbud_pmpro_url('cancel')),
        );
        foreach ($links as $l): ?>
        <a href="<?php echo esc_url($l[3]); ?>" style="background:#fff;border:1px solid #e2e8ff;border-radius:14px;padding:17px 15px;text-decoration:none;display:flex;align-items:center;gap:11px;box-shadow:0 2px 8px rgba(60,72,138,.05);">
            <div style="width:38px;height:38px;border-radius:10px;background:<?php echo esc_attr($l[1]); ?>1a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas <?php echo esc_attr(str_replace('fas ','',$l[0])); ?>" style="color:<?php echo esc_attr($l[1]); ?>;font-size:1rem;"></i>
            </div>
            <span style="font-size:.86rem;font-weight:700;color:#2d3561;flex:1;"><?php echo esc_html($l[2]); ?></span>
            <i class="fas fa-chevron-right" style="font-size:.65rem;color:#94a3b8;"></i>
        </a>
        <?php endforeach; ?>
    </div>

</div>
<?php return ob_get_clean();
}

/* -------------------------------------------------------
   [pmpro_invoice] — styled payment history table
------------------------------------------------------- */
function makerbud_sc_invoice($atts = array()) {
    if (!is_user_logged_in()) {
        return '<script>window.location.href="' . esc_js(home_url('/log-in/')) . '";</script>';
    }
    $lang    = makerbud_determine_language();
    $user_id = get_current_user_id();
    $orders  = array();
    if (function_exists('pmpro_getMemberOrdersForUser')) {
        $orders = pmpro_getMemberOrdersForUser($user_id, 'success', 20);
        if (empty($orders)) {
            $orders = pmpro_getMemberOrdersForUser($user_id, '', 20);
        }
    }
    ob_start(); ?>
<div class="mb-invoice">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
        <div>
            <h2 style="font-size:1.25rem;font-weight:800;color:#1a1f3a;margin:0 0 4px;display:flex;align-items:center;gap:9px;">
                <i class="fas fa-file-invoice-dollar" style="color:#667eea;"></i>
                <?php echo $lang==='es'?'Historial de Pagos':'Payment History'; ?>
            </h2>
            <p style="color:#64748b;font-size:.83rem;margin:0;"><?php echo $lang==='es'?'Todas tus transacciones de membresía':'All your membership transactions'; ?></p>
        </div>
        <a href="<?php echo esc_url(makerbud_pmpro_url('account')); ?>" style="background:#fff;color:#667eea;font-weight:700;padding:8px 16px;border-radius:10px;text-decoration:none;border:1.5px solid #c8d2ff;font-size:.83rem;display:inline-flex;align-items:center;gap:6px;">
            <i class="fas fa-arrow-left"></i> <?php echo $lang==='es'?'Mi Cuenta':'My Account'; ?>
        </a>
    </div>
    <?php if (!empty($orders)): ?>
    <div style="background:#fff;border:1px solid #e2e8ff;border-radius:18px;overflow:hidden;box-shadow:0 4px 18px rgba(60,72,138,.07);">
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f0f4ff;">
                <th style="padding:12px 16px;text-align:left;font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #e2e8ff;"><?php echo $lang==='es'?'Fecha':'Date'; ?></th>
                <th style="padding:12px 16px;text-align:left;font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #e2e8ff;"><?php echo $lang==='es'?'Plan':'Plan'; ?></th>
                <th style="padding:12px 16px;text-align:left;font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #e2e8ff;">Total</th>
                <th style="padding:12px 16px;text-align:left;font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#64748b;border-bottom:1px solid #e2e8ff;"><?php echo $lang==='es'?'Estado':'Status'; ?></th>
            </tr></thead>
            <tbody>
            <?php foreach ($orders as $order):
                $s = strtolower($order->status);
                if ($s === 'success') { $bg='#dcfce7'; $fg='#166534'; $lbl=$lang==='es'?'Pagado':'Paid'; }
                elseif ($s === 'pending') { $bg='#fef9c3'; $fg='#854d0e'; $lbl=$lang==='es'?'Pendiente':'Pending'; }
                else { $bg='#fee2e2'; $fg='#991b1b'; $lbl=ucfirst($s); }
                $lvl  = function_exists('pmpro_getLevel') ? pmpro_getLevel($order->membership_id) : null;
                $name = $lvl ? $lvl->name : ('Level '.$order->membership_id);
                $date = !empty($order->timestamp) ? date_i18n(get_option('date_format'), $order->timestamp) : '-';
                $amt  = '$'.number_format((float)$order->total, 2);
            ?>
            <tr style="border-bottom:1px solid #f0f4ff;">
                <td style="padding:12px 16px;font-size:.88rem;color:#2d3561;"><?php echo esc_html($date); ?></td>
                <td style="padding:12px 16px;font-size:.88rem;color:#2d3561;"><?php echo esc_html($name); ?></td>
                <td style="padding:12px 16px;font-size:.88rem;font-weight:700;color:#1a1f3a;"><?php echo esc_html($amt); ?></td>
                <td style="padding:12px 16px;">
                    <span style="background:<?php echo $bg; ?>;color:<?php echo $fg; ?>;padding:3px 11px;border-radius:999px;font-size:.76rem;font-weight:700;"><?php echo esc_html($lbl); ?></span>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div style="background:#fff;border:1px solid #e2e8ff;border-radius:18px;padding:56px 24px;text-align:center;box-shadow:0 4px 18px rgba(60,72,138,.07);">
        <i class="fas fa-receipt" style="font-size:2.8rem;color:#e2e8ff;display:block;margin-bottom:14px;"></i>
        <p style="color:#64748b;margin-bottom:18px;"><?php echo $lang==='es'?'No se encontraron pagos.':'No payments found.'; ?></p>
        <a href="<?php echo esc_url(makerbud_pmpro_url('levels')); ?>" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;font-weight:700;padding:10px 20px;border-radius:12px;text-decoration:none;display:inline-flex;align-items:center;gap:7px;">
            <i class="fas fa-rocket"></i> <?php echo $lang==='es'?'Ver Planes':'View Plans'; ?>
        </a>
    </div>
    <?php endif; ?>
</div>
<?php return ob_get_clean();
}

/**
 * Translate PMPro membership levels page text
 */
function makerbud_pmpro_translate_levels_text($text) {
    $lang = makerbud_determine_language();
    
    if ($lang === 'es') {
        $translations = array(
            'Level' => 'Nivel',
            'Price' => 'Precio',
            'Action' => 'Acción',
            'now and then' => 'ahora y luego',
            'per Month' => 'por mes',
            'Select' => 'Seleccionar',
            'Free' => 'Gratis',
            'Membership expires after' => 'La membresía vence después de',
            'Month' => 'Mes',
            'Select the' => 'Seleccionar el',
            'membership level' => 'nivel de membresía',
        );
        
        foreach ($translations as $english => $spanish) {
            $text = str_replace($english, $spanish, $text);
        }
    }
    
    return $text;
}
add_filter('pmpro_levels_table_header', 'makerbud_pmpro_translate_levels_text');
add_filter('pmpro_levels_table_cell', 'makerbud_pmpro_translate_levels_text');
add_filter('pmpro_levels_description', 'makerbud_pmpro_translate_levels_text');

/**
 * Translate PMPro membership account page text
 */
function makerbud_pmpro_translate_account_text($text) {
    $lang = makerbud_determine_language();
    
    if ($lang === 'es') {
        $translations = array(
            'My Account' => 'Mi Cuenta',
            'Welcome' => 'Bienvenido',
            'Email:' => 'Correo electrónico:',
            'Edit Profile' => 'Editar Perfil',
            'Change Password' => 'Cambiar Contraseña',
            'Log Out' => 'Cerrar Sesión',
            'My Memberships' => 'Mis Membresías',
            'Change' => 'Cambiar',
            'Cancel' => 'Cancelar',
            'Cancel Premium Membership' => 'Cancelar Membresía Premium',
            'Order History' => 'Historial de Pedidos',
            'Paid' => 'Pagado',
            'Date' => 'Fecha',
            'Level' => 'Nivel',
            'Total' => 'Total',
            'Status' => 'Estado',
            'Invoice History' => 'Historial de Facturas',
            'View Your Membership Account →' => 'Ver Tu Cuenta de Membresía →',
        );
        
        foreach ($translations as $english => $spanish) {
            $text = str_replace($english, $spanish, $text);
        }
    }
    
    return $text;
}
add_filter('pmpro_account_bullets_header', 'makerbud_pmpro_translate_account_text');
add_filter('pmpro_account_membership_section_header', 'makerbud_pmpro_translate_account_text');
add_filter('pmpro_account_membership_action', 'makerbud_pmpro_translate_account_text');
add_filter('pmpro_account_orders_header', 'makerbud_pmpro_translate_account_text');
add_filter('pmpro_account_order_status', 'makerbud_pmpro_translate_account_text');

/**
 * Checkout field simplification
 * - Remove duplicate confirm email / confirm password
 * - Keep first and last name (explicit business requirement)
 * - Hide the honeypot field accessibly
 */
add_filter('pmpro_checkout_confirm_email', '__return_false');
add_filter('pmpro_checkout_confirm_password', '__return_false');

/**
 * Checkout trust message before submit
 */
function makerbud_checkout_trust_message() {
    // Output the name fields in the same guaranteed hook as the trust message
    makerbud_checkout_name_fields();

    $lang = makerbud_determine_language();

    $level = null;
    if (!empty($_REQUEST['level']) && function_exists('pmpro_getLevel')) {
        $level = pmpro_getLevel(intval($_REQUEST['level']));
    }

    $has_free_trial = $level && floatval($level->trial_amount) == 0 && !empty($level->trial_limit);

    if ($has_free_trial) {
        $message = ($lang === 'es')
            ? 'No se te cobrará hoy. Tu prueba gratuita comienza ahora; podés cancelar cuando quieras antes de la renovación.'
            : 'You will not be charged today. Your free trial starts now; cancel anytime before renewal.';
    } else {
        $message = ($lang === 'es')
            ? 'Proceso seguro. Cancelá tu membresía en cualquier momento desde tu cuenta.'
            : 'Secure checkout. Cancel your membership anytime from your account.';
    }
    ?>
    <div class="makerbud-checkout-trust" role="note" aria-label="<?php echo $lang === 'es' ? 'Información de pago' : 'Billing information'; ?>">
        <i class="fas fa-shield-alt" style="color:#22c55e;margin-right:6px;"></i>
        <?php echo esc_html($message); ?>
    </div>
    <?php
}
add_action('pmpro_checkout_before_submit_button', 'makerbud_checkout_trust_message');

/**
 * Checkout-specific CSS: hide honeypot, mobile sizing, trust message style
 */
function makerbud_checkout_inline_styles() {
    if (!function_exists('is_page') || !is_page('membership-checkout')) {
        return;
    }

    $css = '
        .pmpro_honeypot, .pmpro_checkout-field-honeypot, #pmpro_form .pmpro_honeypot {
            position: absolute !important;
            left: -9999px !important;
            top: 0 !important;
            width: 1px !important;
            height: 1px !important;
            overflow: hidden !important;
            clip: rect(0,0,0,0) !important;
            border: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .makerbud-checkout-name-fields { margin: 16px 0; }
        .makerbud-checkout-name-fields h3 { margin-bottom: 12px; font-size: 1rem; color: #2d3561; }
        .makerbud-name-fields-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .makerbud-name-field label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.9rem; color: #2d3561; }
        .makerbud-name-field input { width: 100%; padding: 13px 15px; border: 1.5px solid #cfd8fd; border-radius: 12px; font-size: 16px; background: #f8f9ff; min-height: 48px; box-sizing: border-box; }
        .makerbud-name-field input:focus { background: #fff; outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,.18); }
        .makerbud-required { color: #ef4444; }
        .makerbud-checkout-trust {
            background: #f0f4ff;
            border: 1px solid #c8d2ff;
            border-radius: 12px;
            padding: 14px 16px;
            margin: 16px 0;
            font-size: 0.9rem;
            color: #2d3561;
            text-align: center;
        }
        .pmpro_checkout-fields input,
        .pmpro_checkout-fields select,
        #pmpro_submit_span .pmpro_btn,
        #pmpro_submit_span .pmpro_btn-submit {
            width: 100%;
            min-height: 48px;
            font-size: 16px;
        }
        @media (max-width: 640px) {
            .pmpro_checkout .pmpro_card,
            .pmpro_login_wrap,
            #pmpro_form {
                padding: 12px !important;
            }
            .pmpro_checkout h3 {
                font-size: 1.1rem;
            }
            .pmpro_checkout-fields input,
            .pmpro_checkout-fields select,
            #pmpro_submit_span .pmpro_btn,
            #pmpro_submit_span .pmpro_btn-submit {
                min-height: 48px;
                font-size: 16px;
            }
            .makerbud-name-fields-row {
                grid-template-columns: 1fr;
            }
        }
    ';

    wp_add_inline_style('makerbud-design-v2', $css);
}
add_action('wp_enqueue_scripts', 'makerbud_checkout_inline_styles', 20);

/**
 * Add first/last name fields to the checkout form
 * Hooked before the trust message and submit button
 */
function makerbud_checkout_name_fields() {
    static $rendered = false;
    if ($rendered) {
        return;
    }
    $rendered = true;

    $lang = makerbud_determine_language();
    $first = isset($_REQUEST['first_name']) ? sanitize_text_field($_REQUEST['first_name']) : '';
    $last  = isset($_REQUEST['last_name'])  ? sanitize_text_field($_REQUEST['last_name'])  : '';

    $first_label = $lang === 'es' ? 'Nombre'      : 'First Name';
    $last_label  = $lang === 'es' ? 'Apellido'    : 'Last Name';
    $heading     = $lang === 'es' ? 'Tus datos'   : 'Your details';
    ?>
    <div class="makerbud-checkout-name-fields" aria-label="<?php echo esc_attr($heading); ?>">
        <h3><?php echo esc_html($heading); ?></h3>
        <div class="makerbud-name-fields-row">
            <div class="makerbud-name-field">
                <label for="makerbud_first_name">
                    <?php echo esc_html($first_label); ?> <span class="makerbud-required" aria-hidden="true">*</span>
                </label>
                <input type="text" id="makerbud_first_name" name="first_name" value="<?php echo esc_attr($first); ?>" required autocomplete="given-name" minlength="1">
            </div>
            <div class="makerbud-name-field">
                <label for="makerbud_last_name">
                    <?php echo esc_html($last_label); ?> <span class="makerbud-required" aria-hidden="true">*</span>
                </label>
                <input type="text" id="makerbud_last_name" name="last_name" value="<?php echo esc_attr($last); ?>" required autocomplete="family-name" minlength="1">
            </div>
        </div>
    </div>
    <?php
}
// Called from makerbud_checkout_trust_message() so it renders in a guaranteed hook.

/**
 * Persist checkout first/last name to WordPress user meta
 * so it can be synced to the MakerBud app database.
 */
function makerbud_save_checkout_name($user_id, $order) {
    if (!empty($_REQUEST['first_name'])) {
        update_user_meta($user_id, 'first_name', sanitize_text_field($_REQUEST['first_name']));
    }
    if (!empty($_REQUEST['last_name'])) {
        update_user_meta($user_id, 'last_name', sanitize_text_field($_REQUEST['last_name']));
    }
}
add_action('pmpro_after_checkout', 'makerbud_save_checkout_name', 10, 2);
