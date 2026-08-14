<?php
/**
 * Template Name: Login Page
 * @package MakerBud
 */

// Redirect to app if already logged in
if (is_user_logged_in()) {
    $app_url = 'https://app.makerbud.net';
    echo '<script>window.location.href="' . esc_js($app_url) . '";</script>';
    exit;
}

get_header();
?>

<?php
$lang = makerbud_determine_language();
$login_title = $lang === 'es' ? 'Iniciar sesión en MakerBud' : 'Log In to MakerBud';
$login_subtitle = $lang === 'es' ? 'Accedé a tus cotizaciones, proyectos, clientes, máquinas y finanzas.' : 'Access your quotes, projects, clients, machines, and finances.';
?>

<div class="login-page-container">
    <div class="login-page-wrapper">
        <div class="login-header" style="text-align:center;margin-bottom:24px;">
            <h1 class="login-title" style="font-size:1.75rem;margin-bottom:8px;"><?php echo esc_html($login_title); ?></h1>
            <p class="login-subtitle" style="color:var(--clr-muted);font-size:0.95rem;"><?php echo esc_html($login_subtitle); ?></p>
        </div>
        <?php echo do_shortcode('[pmpro_login]'); ?>
    </div>
</div>

<?php get_footer(); ?>
