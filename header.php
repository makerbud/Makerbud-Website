<?php
/**
 * Header Template — MakerBud v2
 * @package MakerBud
 */
$lang = makerbud_determine_language();
$logo_url   = get_template_directory_uri() . '/assets/images/LogoWebsite7.png';
$current_url = home_url( '/' . ltrim( $_SERVER['REQUEST_URI'], '/' ) );
$lang_en_url = add_query_arg( 'lang', 'en', $current_url );
$lang_es_url = add_query_arg( 'lang', 'es', $current_url );
$app_url     = 'https://app.makerbud.net';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang === 'es' ? 'es' : 'en-US'; ?>" class="lang-<?php echo esc_attr($lang); ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
    <div class="container">
        <div class="header-inner">

            <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/')) ); ?>" class="site-logo" aria-label="MakerBud Home">
                <img src="<?php echo esc_url( $logo_url ); ?>" alt="MakerBud" width="130" height="36">
            </a>

            <nav class="site-nav" aria-label="Primary">
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/')) ); ?>"
                   class="<?php echo is_front_page() ? 'active' : ''; ?>"
                   data-translate="nav_home"><?php echo __t('nav_home'); ?></a>
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/features/')) ); ?>"
                   class="<?php echo is_page('features') ? 'active' : ''; ?>"
                   data-translate="nav_features"><?php echo __t('nav_features'); ?></a>
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/#pricing')) ); ?>"
                   data-translate="nav_pricing"><?php echo __t('nav_pricing'); ?></a>
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/help-videos/')) ); ?>"
                   class="<?php echo is_page('help-videos') ? 'active' : ''; ?>"
                   data-translate="nav_help"><?php echo __t('nav_help'); ?></a>
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/contact-us/')) ); ?>"
                   class="<?php echo is_page('contact-us') ? 'active' : ''; ?>"
                   data-translate="nav_contact"><?php echo __t('nav_contact'); ?></a>
            </nav>

            <div class="header-actions">
                <div class="language-switcher" role="navigation" aria-label="Language">
                    <a href="<?php echo esc_url( $lang_en_url ); ?>"
                       class="<?php echo $lang === 'en' ? 'active' : ''; ?>"
                       hreflang="en" data-lang="en">EN</a>
                    <a href="<?php echo esc_url( $lang_es_url ); ?>"
                       class="<?php echo $lang === 'es' ? 'active' : ''; ?>"
                       hreflang="es" data-lang="es">ES</a>
                </div>

                <?php if ( is_user_logged_in() ) :
                    $handoff_url = home_url('/?makerbud_handoff=1');
                ?>
                    <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/dashboard/')) ); ?>" class="btn btn-secondary btn-sm" data-translate="nav_dashboard">
                        <i class="fas fa-tachometer-alt"></i> <?php echo __t('nav_dashboard'); ?>
                    </a>
                    <a href="<?php echo esc_url( makerbud_preserve_lang_in_url($handoff_url) ); ?>" class="btn btn-primary btn-sm"
                       data-translate="nav_app"><?php echo __t('nav_app'); ?></a>
                    <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="btn btn-outline-danger btn-sm" style="padding: 9px 12px; border: 1.5px solid rgba(239, 68, 68, 0.2); color: #ef4444; background: transparent;" data-translate="nav_logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/log-in/')) ); ?>" class="btn btn-secondary btn-sm"
                       data-translate="nav_login"><?php echo __t('nav_login'); ?></a>
                    <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/#pricing')) ); ?>" class="btn btn-primary btn-sm"
                       data-translate="nav_signup"><?php echo __t('nav_signup'); ?></a>
                <?php endif; ?>
            </div>

            <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle navigation" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>

    <nav class="mobile-menu" id="mobile-menu" aria-label="Mobile navigation">
        <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/')) ); ?>" data-translate="nav_home"><?php echo __t('nav_home'); ?></a>
        <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/features/')) ); ?>" data-translate="nav_features"><?php echo __t('nav_features'); ?></a>
        <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/#pricing')) ); ?>" data-translate="nav_pricing"><?php echo __t('nav_pricing'); ?></a>
        <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/help-videos/')) ); ?>" data-translate="nav_help"><?php echo __t('nav_help'); ?></a>
        <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/contact-us/')) ); ?>" data-translate="nav_contact"><?php echo __t('nav_contact'); ?></a>
        <div style="display:flex;flex-direction:column;gap:10px;padding:10px 14px 4px;">
            <?php if ( is_user_logged_in() ) :
                $handoff_url = home_url('/?makerbud_handoff=1');
            ?>
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/dashboard/')) ); ?>" class="btn btn-secondary btn-sm" style="justify-content:center;" data-translate="nav_dashboard">
                    <i class="fas fa-tachometer-alt"></i> <?php echo __t('nav_dashboard'); ?>
                </a>
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url($handoff_url) ); ?>" class="btn btn-primary btn-sm" style="justify-content:center;"
                   data-translate="nav_app"><?php echo __t('nav_app'); ?></a>
                <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="btn btn-secondary btn-sm" style="justify-content:center;color:#ef4444;border-color:rgba(239, 68, 68, 0.2);" data-translate="nav_logout">
                    <i class="fas fa-sign-out-alt"></i> <?php echo $lang === 'es' ? 'Cerrar Sesión' : 'Sign Out'; ?>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/log-in/')) ); ?>" class="btn btn-secondary btn-sm" style="justify-content:center;"
                   data-translate="nav_login"><?php echo __t('nav_login'); ?></a>
                <a href="<?php echo esc_url( makerbud_preserve_lang_in_url(home_url('/#pricing')) ); ?>" class="btn btn-primary btn-sm" style="justify-content:center;"
                   data-translate="nav_signup"><?php echo __t('nav_signup'); ?></a>
            <?php endif; ?>
        </div>
        <div style="display:flex;gap:8px;padding:4px 14px 14px;">
            <a href="<?php echo esc_url( $lang_en_url ); ?>" class="btn btn-sm <?php echo $lang==='en'?'btn-primary':'btn-secondary';?>" hreflang="en" data-lang="en">EN</a>
            <a href="<?php echo esc_url( $lang_es_url ); ?>" class="btn btn-sm <?php echo $lang==='es'?'btn-primary':'btn-secondary';?>" hreflang="es" data-lang="es">ES</a>
        </div>
    </nav>
</header>
