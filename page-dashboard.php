<?php
/**
 * Template Name: Dashboard Page
 * @package MakerBud
 */

if (!is_user_logged_in()) {
    wp_redirect(makerbud_preserve_lang_in_url(home_url('/log-in/')));
    exit;
}

get_header();
$user = wp_get_current_user();
$lang = makerbud_determine_language();
$initial = strtoupper(substr($user->display_name ?: $user->user_login, 0, 1));
$membership_url = function_exists('pmpro_url') ? pmpro_url('account') : home_url('/membership-account/');
$levels_url = function_exists('pmpro_url') ? pmpro_url('levels') : home_url('/membership-levels/');
$billing_url = function_exists('pmpro_url') ? pmpro_url('billing') : home_url('/membership-billing/');
$invoice_url = function_exists('pmpro_url') ? pmpro_url('invoice') : home_url('/membership-invoice/');
$cancel_url = function_exists('pmpro_url') ? pmpro_url('cancel') : home_url('/membership-cancel/');
$profile_url = get_edit_profile_url();
$change_password_url = $profile_url . '#password';
$app_url = 'https://app.makerbud.net';
// Generate handoff token directly for logged-in users
$user_id = get_current_user_id();
if (function_exists('random_bytes')) {
    $handoff_token = bin2hex(random_bytes(16));
} else {
    $handoff_token = wp_generate_password(32, false);
}
// Store token in transient for 30 seconds
set_transient('makerbud_handoff_' . $handoff_token, $user_id, 30);
// Generate direct handoff URL to app (include language so the app loads in the user's preferred language)
$handoff_url = add_query_arg(array('handoff' => $handoff_token, 'lang' => $lang), $app_url);
?>

<main id="main-content" class="dashboard-page">
    <div class="page-banner">
        <div class="container">
            <div class="page-banner__inner">
                <div class="page-banner__breadcrumb">
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/'))); ?>"><?php echo __t('nav_home'); ?></a>
                    <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                    <span><?php echo $lang === 'es' ? 'Panel de Usuario' : 'User Dashboard'; ?></span>
                </div>
                <div class="dashboard-user-greeting">
                    <div class="user-avatar"><?php echo esc_html($initial); ?></div>
                    <div class="greeting-text">
                        <h1 class="page-banner__title"><?php echo ($lang === 'es' ? '¡Hola, ' : 'Welcome, ') . esc_html($user->display_name ?: $user->user_login) . '!'; ?></h1>
                        <p class="page-banner__subtitle"><?php echo esc_html($user->user_email); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container">
            <div class="dashboard-grid">
                
                <!-- Primary Action: Go to Makerbud -->
                <a href="<?php echo esc_url($handoff_url); ?>" class="dashboard-card dashboard-card--primary">
                    <div class="dashboard-card__icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div class="dashboard-card__content">
                        <h3><?php echo $lang === 'es' ? 'Ir a Makerbud' : 'Go to Makerbud'; ?></h3>
                        <p><?php echo $lang === 'es' ? 'Accede a tu plataforma de gestión' : 'Launch your management platform'; ?></p>
                    </div>
                    <div class="dashboard-card__arrow">
                        <i class="fas fa-external-link-alt"></i>
                    </div>
                </a>

                <!-- Your Membership -->
                <a href="<?php echo esc_url($membership_url); ?>" class="dashboard-card">
                    <div class="dashboard-card__icon dashboard-card__icon--membership">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="dashboard-card__content">
                        <h3><?php echo $lang === 'es' ? 'Tu Membresía' : 'Your Membership'; ?></h3>
                        <p><?php echo $lang === 'es' ? 'Ver detalles de tu suscripción' : 'View your subscription details'; ?></p>
                    </div>
                    <div class="dashboard-card__arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

                <!-- Upgrade Membership -->
                <a href="<?php echo esc_url($levels_url); ?>" class="dashboard-card">
                    <div class="dashboard-card__icon dashboard-card__icon--upgrade">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div class="dashboard-card__content">
                        <h3><?php echo $lang === 'es' ? 'Cambiar Membresía' : 'Upgrade your Membership'; ?></h3>
                        <p><?php echo $lang === 'es' ? 'Explora planes más avanzados' : 'Explore more advanced plans'; ?></p>
                    </div>
                    <div class="dashboard-card__arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

                <!-- Payment History -->
                <a href="<?php echo esc_url($invoice_url); ?>" class="dashboard-card">
                    <div class="dashboard-card__icon dashboard-card__icon--payments">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div class="dashboard-card__content">
                        <h3><?php echo $lang === 'es' ? 'Historial de Pagos' : 'Payment History'; ?></h3>
                        <p><?php echo $lang === 'es' ? 'Revisa tus facturas y recibos' : 'Review your invoices and receipts'; ?></p>
                    </div>
                    <div class="dashboard-card__arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

                <!-- Update Profile -->
                <a href="<?php echo esc_url($profile_url); ?>" class="dashboard-card">
                    <div class="dashboard-card__icon dashboard-card__icon--profile">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div class="dashboard-card__content">
                        <h3><?php echo $lang === 'es' ? 'Actualizar Perfil' : 'Update your Profile'; ?></h3>
                        <p><?php echo $lang === 'es' ? 'Gestiona tus datos personales' : 'Manage your personal details'; ?></p>
                    </div>
                    <div class="dashboard-card__arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

                <!-- Change Password -->
                <a href="<?php echo esc_url($change_password_url); ?>" class="dashboard-card">
                    <div class="dashboard-card__icon dashboard-card__icon--password">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="dashboard-card__content">
                        <h3><?php echo $lang === 'es' ? 'Cambiar Contraseña' : 'Change Password'; ?></h3>
                        <p><?php echo $lang === 'es' ? 'Mantén tu cuenta segura' : 'Keep your account secure'; ?></p>
                    </div>
                    <div class="dashboard-card__arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

                <!-- Cancel Membership -->
                <a href="<?php echo esc_url($cancel_url); ?>" class="dashboard-card dashboard-card--danger">
                    <div class="dashboard-card__icon dashboard-card__icon--cancel">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <div class="dashboard-card__content">
                        <h3><?php echo $lang === 'es' ? 'Cancelar membresía' : 'Cancel membership'; ?></h3>
                        <p><?php echo $lang === 'es' ? 'Detener tu suscripción actual' : 'Stop your current subscription'; ?></p>
                    </div>
                    <div class="dashboard-card__arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
