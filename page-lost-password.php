<?php
/**
 * Template Name: Lost Password Page
 * @package MakerBud
 */

if (is_user_logged_in()) {
    wp_redirect(makerbud_preserve_lang_in_url(home_url('/dashboard/')));
    exit;
}

get_header();
$lang = makerbud_determine_language();
$errors = array();
$messages = array();

// Handle checkemail parameter from WordPress redirect
if (isset($_GET['checkemail']) && $_GET['checkemail'] === 'confirm') {
    $messages[] = $lang === 'es' ? 'Se ha enviado un correo electrónico con instrucciones para restablecer tu contraseña.' : 'A password reset email has been sent to your address.';
}

// Handle Reset Password Step (from Email link)
$action = isset($_GET['mb_action']) ? $_GET['mb_action'] : (isset($_GET['action']) ? $_GET['action'] : 'lostpassword');
$login = isset($_GET['login']) ? $_GET['login'] : (isset($_GET['rp_login']) ? $_GET['rp_login'] : '');
$key = isset($_GET['key']) ? $_GET['key'] : (isset($_GET['rp_key']) ? $_GET['rp_key'] : '');

$user = null;
if (($action === 'rp' || $action === 'mb_rp') && !empty($key) && !empty($login)) {
    $user = check_password_reset_key($key, $login);
    if (is_wp_error($user)) {
        $errors[] = $lang === 'es' ? 'El enlace de restablecimiento de contraseña no es válido o ha caducado.' : 'Your password reset link is invalid or has expired.';
        $action = 'lostpassword';
    } else {
        $action = 'rp'; // Normalize to rp for the rest of the template
    }
}

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = isset($_POST['mb_action']) ? $_POST['mb_action'] : '';
    
    if (isset($_POST['makerbud_lostpassword']) || $post_action === 'lostpassword') {
        // Verify CSRF nonce
        if (!check_admin_referer('makerbud_password_reset', 'mb_reset_nonce')) {
            $errors[] = $lang === 'es' ? 'Error de validación del formulario. Por favor, intenta de nuevo.' : 'Form validation error. Please try again.';
        } else {
            $user_data = strpos($_POST['user_login'], '@') ? get_user_by('email', $_POST['user_login']) : get_user_by('login', $_POST['user_login']);
            if ($user_data) {
                // Intercept WordPress redirect after retrieve_password
                add_filter('wp_redirect', function($location) {
                    if (strpos($location, 'wp-login.php?checkemail=confirm') !== false) {
                        return makerbud_preserve_lang_in_url(add_query_arg(array('checkemail' => 'confirm', 'mb_action' => 'lostpassword'), home_url('/lost-password/')));
                    }
                    return $location;
                });
                
                // Translate password reset email content
                add_filter('retrieve_password_message', function($message, $key, $user_login, $user_data) use ($lang) {
                    $site_name = get_bloginfo('name');
                    // Use custom lost-password URL directly with mb_action to bypass TML
                    $reset_url = makerbud_preserve_lang_in_url(add_query_arg(array(
                        'mb_action' => 'rp',
                        'key' => $key,
                        'login' => $user_login
                    ), home_url('/lost-password/')));
                    
                    if ($lang === 'es') {
                        $message = "Alguien ha solicitado restablecer la contraseña para la siguiente cuenta:\n\n" . $site_name . "\n\nNombre de usuario: " . $user_login . "\n\nSi esto fue un error, ignora este correo y no pasará nada.\n\nPara restablecer tu contraseña, visita el siguiente enlace:\n\n" . $reset_url . "\n\nEste enlace expirará en una hora.";
                    } else {
                        $message = "Someone has requested a password reset for the following account:\n\n" . $site_name . "\n\nUsername: " . $user_login . "\n\nIf this was a mistake, ignore this email and nothing will happen.\n\nTo reset your password, visit the following address:\n\n" . $reset_url . "\n\nThis link will expire in one hour.";
                    }
                    return $message;
                }, 10, 4);
                
                // Translate password reset email subject
                add_filter('retrieve_password_title', function($title) use ($lang) {
                    $site_name = get_bloginfo('name');
                    if ($lang === 'es') {
                        return '[' . $site_name . '] Restablecimiento de contraseña';
                    }
                    return '[' . $site_name . '] Password Reset';
                });
                
                // Use WordPress native password reset
                $ret = retrieve_password($user_data->user_login);
                if (is_wp_error($ret)) {
                    $errors[] = $ret->get_error_message();
                } else {
                    $messages[] = $lang === 'es' ? 'Se ha enviado un correo electrónico con instrucciones para restablecer tu contraseña.' : 'A password reset email has been sent to your address.';
                }
            } else {
                // Generic error message to prevent user enumeration
                $messages[] = $lang === 'es' ? 'Si existe una cuenta asociada, se han enviado instrucciones a tu correo electrónico.' : 'If an account exists, instructions have been sent to your email address.';
            }
        }
    } elseif (isset($_POST['makerbud_resetpassword']) || ($post_action === 'rp' && $action === 'rp')) {
        // Verify CSRF nonce
        if (!check_admin_referer('makerbud_password_reset', 'mb_reset_nonce')) {
            $errors[] = $lang === 'es' ? 'Error de validación del formulario. Por favor, intenta de nuevo.' : 'Form validation error. Please try again.';
        } elseif (!$user) {
            $errors[] = $lang === 'es' ? 'Sesión inválida. Por favor, solicita un nuevo enlace.' : 'Invalid session. Please request a new link.';
        } elseif ($_POST['pass1'] !== $_POST['pass2']) {
            $errors[] = $lang === 'es' ? 'Las contraseñas no coinciden.' : 'Passwords do not match.';
        } elseif (strlen($_POST['pass1']) < 8) {
            $errors[] = $lang === 'es' ? 'La contraseña debe tener al menos 8 caracteres.' : 'Password must be at least 8 characters long.';
        } elseif (!preg_match('/[a-z]/', $_POST['pass1']) || !preg_match('/[A-Z]/', $_POST['pass1'])) {
            $errors[] = $lang === 'es' ? 'La contraseña debe tener al menos 1 mayúscula y 1 minúscula.' : 'Password must contain at least 1 uppercase and 1 lowercase letter.';
        } elseif (!preg_match('/[0-9]/', $_POST['pass1'])) {
            $errors[] = $lang === 'es' ? 'La contraseña debe tener al menos 1 número.' : 'Password must contain at least 1 number.';
        } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $_POST['pass1'])) {
            $errors[] = $lang === 'es' ? 'La contraseña debe tener al menos 1 símbolo.' : 'Password must contain at least 1 symbol.';
        } else {
            // Reset password using WordPress native function
            reset_password($user, $_POST['pass1']);
            wp_redirect(makerbud_preserve_lang_in_url(add_query_arg('reset', 'success', home_url('/log-in/'))));
            exit;
        }
    }
}

?>

<div class="login-page-container">
    <div class="login-page-wrapper">
        <div class="pmpro-login-card">
            <div class="pmpro-login-icon">
                <i class="fas <?php echo $action === 'rp' ? 'fa-lock-open' : 'fa-key'; ?>"></i>
            </div>
            
            <h2 class="pmpro-login-title">
                <?php 
                    if ($action === 'rp') {
                        echo $lang === 'es' ? 'Nueva Contraseña' : 'New Password';
                    } else {
                        echo $lang === 'es' ? '¿Olvidaste tu contraseña?' : 'Forgot Password?';
                    }
                ?>
            </h2>
            <p class="pmpro-login-subtitle">
                <?php 
                    if ($action === 'rp') {
                        echo $lang === 'es' ? 'Crea una contraseña segura para tu cuenta' : 'Create a strong password for your account';
                    } else {
                        echo $lang === 'es' ? 'Introduce tu usuario o correo electrónico' : 'Enter your username or email address';
                    }
                ?>
            </p>

        <?php if (!empty($errors)): ?>
            <div class="mb-alert mb-alert--error" style="background:#fee2e2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:20px; font-size:0.88rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo esc_html($errors[0]); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($messages)): ?>
            <div class="mb-alert mb-alert--success" style="background:#dcfce7; border:1px solid #bbf7d0; color:#166534; padding:12px 16px; border-radius:12px; margin-bottom:20px; font-size:0.88rem;">
                <i class="fas fa-check-circle"></i> <?php echo esc_html($messages[0]); ?>
            </div>
        <?php endif; ?>

        <?php if ($action === 'rp'): ?>
            <form method="post" class="pmpro-form">
                <?php wp_nonce_field('makerbud_password_reset', 'mb_reset_nonce'); ?>
                <input type="hidden" name="mb_action" value="rp">
                <input type="hidden" name="rp_key" value="<?php echo esc_attr($key); ?>">
                <input type="hidden" name="rp_login" value="<?php echo esc_attr($login); ?>">
                <div class="pmpro-form-group" style="margin-bottom:15px;">
                    <label style="display:block;margin-bottom:6px;font-size:0.85rem;font-weight:700;color:#2d3561;">
                        <?php echo $lang === 'es' ? 'Nueva Contraseña' : 'New Password'; ?>
                    </label>
                    <input type="password" name="pass1" class="pmpro-input" required style="width:100%;padding:11px 14px;border:1.5px solid #e2e8ff;border-radius:12px;outline:none;">
                </div>
                <div class="pmpro-form-group" style="margin-bottom:20px;">
                    <label style="display:block;margin-bottom:6px;font-size:0.85rem;font-weight:700;color:#2d3561;">
                        <?php echo $lang === 'es' ? 'Confirmar Contraseña' : 'Confirm Password'; ?>
                    </label>
                    <input type="password" name="pass2" class="pmpro-input" required style="width:100%;padding:11px 14px;border:1.5px solid #e2e8ff;border-radius:12px;outline:none;">
                </div>
                <div style="margin-bottom:20px;padding:12px;background:#f8fafc;border-radius:8px;font-size:0.8rem;color:#64748b;">
                    <p style="margin:0 0 8px 0;font-weight:600;color:#475569;">
                        <?php echo $lang === 'es' ? 'Requisitos de contraseña:' : 'Password requirements:'; ?>
                    </p>
                    <ul style="margin:0;padding-left:20px;" id="password-requirements">
                        <li style="margin-bottom:4px;" id="req-length">
                            <span style="color:#ef4444;">✗</span> <?php echo $lang === 'es' ? 'Mínimo 8 caracteres' : 'Minimum 8 characters'; ?>
                        </li>
                        <li style="margin-bottom:4px;" id="req-case">
                            <span style="color:#ef4444;">✗</span> <?php echo $lang === 'es' ? 'Al menos 1 mayúscula y 1 minúscula' : 'At least 1 uppercase and 1 lowercase'; ?>
                        </li>
                        <li style="margin-bottom:4px;" id="req-number">
                            <span style="color:#ef4444;">✗</span> <?php echo $lang === 'es' ? 'Al menos 1 número' : 'At least 1 number'; ?>
                        </li>
                        <li style="margin-bottom:4px;" id="req-symbol">
                            <span style="color:#ef4444;">✗</span> <?php echo $lang === 'es' ? 'Al menos 1 símbolo' : 'At least 1 symbol'; ?>
                        </li>
                    </ul>
                </div>
                <button type="submit" name="makerbud_resetpassword" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;transition:all 0.2s ease;" id="reset-password-btn" disabled>
                    <?php echo $lang === 'es' ? 'Actualizar Contraseña' : 'Update Password'; ?>
                </button>
                
                <style>
                #reset-password-btn:disabled {
                    opacity: 0.6;
                    cursor: not-allowed;
                    filter: grayscale(1);
                    transform: none !important;
                    box-shadow: none !important;
                }
                </style>
                
                <script>
                (function() {
                    const pass1 = document.querySelector('input[name="pass1"]');
                    const pass2 = document.querySelector('input[name="pass2"]');
                    const btn = document.getElementById('reset-password-btn');
                    const reqLength = document.getElementById('req-length');
                    const reqCase = document.getElementById('req-case');
                    const reqNumber = document.getElementById('req-number');
                    const reqSymbol = document.getElementById('req-symbol');
                    
                    function validatePassword(password) {
                        if (!password) {
                            updateRequirement(reqLength, false);
                            updateRequirement(reqCase, false);
                            updateRequirement(reqNumber, false);
                            updateRequirement(reqSymbol, false);
                            return false;
                        }
                        
                        const checks = {
                            length: password.length >= 8,
                            case: /[a-z]/.test(password) && /[A-Z]/.test(password),
                            number: /[0-9]/.test(password),
                            symbol: /[!@#$%^&*(),.?":{}|<>]/.test(password)
                        };
                        
                        updateRequirement(reqLength, checks.length);
                        updateRequirement(reqCase, checks.case);
                        updateRequirement(reqNumber, checks.number);
                        updateRequirement(reqSymbol, checks.symbol);
                        
                        return Object.values(checks).every(Boolean);
                    }
                    
                    function updateRequirement(element, valid) {
                        if (!element) return;
                        const span = element.querySelector('span');
                        if (valid) {
                            span.textContent = '✓';
                            span.style.color = '#22c55e';
                            element.style.color = '#166534';
                        } else {
                            span.textContent = '✗';
                            span.style.color = '#ef4444';
                            element.style.color = '#64748b';
                        }
                    }
                    
                    function checkForm() {
                        const passwordValid = validatePassword(pass1.value);
                        const passwordsMatch = pass1.value === pass2.value && pass1.value !== '';
                        btn.disabled = !(passwordValid && passwordsMatch);
                    }
                    
                    if (pass1 && pass2 && btn) {
                        pass1.addEventListener('input', checkForm);
                        pass2.addEventListener('input', checkForm);
                        pass1.addEventListener('change', checkForm); // Support for some autofill behaviors
                        pass2.addEventListener('change', checkForm);
                        
                        // Initial check
                        checkForm();
                    }
                })();
                </script>
            </form>
        <?php else: ?>
            <form method="post" class="pmpro-form">
                <?php wp_nonce_field('makerbud_password_reset', 'mb_reset_nonce'); ?>
                <input type="hidden" name="mb_action" value="lostpassword">
                <div class="pmpro-form-group" style="margin-bottom:20px;">
                    <label style="display:block;margin-bottom:6px;font-size:0.85rem;font-weight:700;color:#2d3561;">
                        <?php echo $lang === 'es' ? 'Usuario o Correo' : 'Username or Email'; ?>
                    </label>
                    <input type="text" name="user_login" class="pmpro-input" required style="width:100%;padding:11px 14px;border:1.5px solid #e2e8ff;border-radius:12px;outline:none;" placeholder="<?php echo $lang === 'es' ? 'tu@ejemplo.com' : 'you@example.com'; ?>">
                </div>
                <button type="submit" name="makerbud_lostpassword" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                    <?php echo $lang === 'es' ? 'Enviar Instrucciones' : 'Send Instructions'; ?>
                </button>
            </form>
        <?php endif; ?>
        
        <div class="pmpro-login-footer">
            <p class="pmpro-login-signup">
                <a href="<?php echo esc_url(home_url('/log-in/')); ?>">
                    <i class="fas fa-arrow-left"></i> <?php echo $lang === 'es' ? 'Volver al Inicio de Sesión' : 'Back to Login'; ?>
                </a>
            </p>
        </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
