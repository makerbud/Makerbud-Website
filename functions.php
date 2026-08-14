<?php
/**
 * MakerBud Theme Functions
 * 
 * @package MakerBud
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function makerbud_theme_setup() {
    // Theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'gallery', 'caption'));
    add_theme_support('woocommerce'); // For future e-commerce integration
    
    // Load text domain for translations
    load_theme_textdomain('makerbud', get_template_directory() . '/languages');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'makerbud'),
        'footer' => __('Footer Menu', 'makerbud'),
    ));
    
    // Set default content width
    $GLOBALS['content_width'] = 1200;
}
add_action('after_setup_theme', 'makerbud_theme_setup');

/**
 * Enqueue Styles and Scripts
 */
function makerbud_enqueue_scripts() {
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0', 'all');
    
    // Theme styles
    $theme_version = '2.2.5.' . time();
    wp_enqueue_style('makerbud-style', get_stylesheet_uri(), array(), $theme_version, 'all');

    // New v2 design system
    wp_enqueue_style('makerbud-design-v2', get_template_directory_uri() . '/assets/css/design-v2.css', array('makerbud-style'), $theme_version, 'all');

    // Main JavaScript
    wp_enqueue_script('makerbud-main', get_template_directory_uri() . '/assets/js/main.js', array(), '2.0.0', true);
    
    // Language switcher
    wp_enqueue_script('makerbud-language', get_template_directory_uri() . '/assets/js/language-switcher.js', array(), '2.0.0', true);
    
    // Schema markup
    wp_enqueue_script('makerbud-schema', get_template_directory_uri() . '/assets/js/seo-schema.js', array(), '2.0.0', true);
    
    // Help Videos page script
    if (is_page_template('page-help-videos.php') || is_page('help-videos')) {
        wp_enqueue_script('makerbud-help-videos', get_template_directory_uri() . '/assets/js/help-videos.js', array(), '1.0.0', true);
    }
    
    // Pass data to JS
    wp_localize_script('makerbud-language', 'makerbudData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'currentLang' => makerbud_determine_language(),
        'translations' => makerbud_get_all_translations(),
        'isLoggedIn' => is_user_logged_in(),
        'nonce' => wp_create_nonce('makerbud_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'makerbud_enqueue_scripts');

/**
 * Include theme files
 */
require_once get_template_directory() . '/inc/translations.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/pmpro-integration.php';

/**
 * Set language preference
 */
function makerbud_set_language_cookie() {
    $lang = null;

    // 1. URL Parameter (takes priority and updates cookie/meta)
    if (isset($_GET['lang'])) {
        $lang = sanitize_text_field($_GET['lang']);
        if (in_array($lang, array('en', 'es'))) {
            $expire = time() + (86400 * 365);
            // Set cookie with explicit domain for the whole site
            $domain = $_SERVER['HTTP_HOST'];
            // Remove www prefix for domain to work across subdomains
            $domain = preg_replace('/^www\./', '', $domain);
            setcookie('makerbud_lang', $lang, $expire, '/', $domain, is_ssl(), true);
            $_COOKIE['makerbud_lang'] = $lang;

            if (is_user_logged_in()) {
                update_user_meta(get_current_user_id(), 'preferred_language', $lang);
            }
        }
    }
}
add_action('init', 'makerbud_set_language_cookie');

/**
 * Add language parameter to URL for both English and Spanish
 * This ensures language persistence across navigation
 */
function makerbud_preserve_lang_in_url($url) {
    $lang = makerbud_determine_language();
    // Add lang parameter for both languages to ensure consistency
    if (strpos($url, 'lang=') === false) {
        return add_query_arg('lang', $lang, $url);
    }
    return $url;
}

/**
 * AJAX handler to save user language preference
 */
function makerbud_ajax_save_user_language() {
    check_ajax_referer('makerbud_nonce', 'nonce');
    
    if (is_user_logged_in() && isset($_POST['lang'])) {
        $lang = sanitize_text_field($_POST['lang']);
        if (in_array($lang, array('en', 'es'))) {
            update_user_meta(get_current_user_id(), 'preferred_language', $lang);
            wp_send_json_success();
        }
    }
    wp_send_json_error();
}
add_action('wp_ajax_save_user_language', 'makerbud_ajax_save_user_language');

/**
 * Handle Handshake Redirect to App
 */
function makerbud_handle_handoff_redirect() {
    if (isset($_GET['makerbud_handoff']) && is_user_logged_in()) {
        $user_id = get_current_user_id();
        if (function_exists('random_bytes')) {
            $token = bin2hex(random_bytes(16));
        } else {
            $token = wp_generate_password(32, false);
        }
        
        // Store token in transient for 30 seconds
        set_transient('makerbud_handoff_' . $token, $user_id, 30);
        
        $app_url = 'https://app.makerbud.net';
        $redirect_url = add_query_arg(array('handoff' => $token, 'lang' => makerbud_determine_language()), $app_url);
        
        wp_redirect($redirect_url);
        exit;
    }
}
add_action('init', 'makerbud_handle_handoff_redirect');

/**
 * Custom Password Reset URL
 */
function makerbud_lostpassword_url($url = '') {
    return makerbud_preserve_lang_in_url(home_url('/lost-password/'));
}
add_filter('lostpassword_url', 'makerbud_lostpassword_url', 10, 1);

/**
 * Handle Lost Password Step Interception
 * Redirects wp-login.php?action=lostpassword and rp to our custom page
 */
function makerbud_redirect_to_custom_lostpassword() {
    global $pagenow;
    // Don't redirect if we're already on the custom lost password page
    if (is_page_template('page-lost-password.php') || is_page('lost-password')) {
        return;
    }
    
    if ($pagenow === 'wp-login.php' && isset($_GET['action'])) {
        if (in_array($_GET['action'], array('lostpassword', 'rp'))) {
            $url = makerbud_preserve_lang_in_url(home_url('/lost-password/'));
            if ($_GET['action'] === 'rp') {
                $key = isset($_GET['key']) ? $_GET['key'] : (isset($_GET['rp_key']) ? $_GET['rp_key'] : '');
                $login = isset($_GET['login']) ? $_GET['login'] : (isset($_GET['rp_login']) ? $_GET['rp_login'] : '');
                $url = add_query_arg(array(
                    'mb_action' => 'rp', // Use custom action to bypass TML
                    'key'       => $key,
                    'login'     => $login,
                ), $url);
            } else {
                $url = add_query_arg('mb_action', 'lostpassword', $url);
            }
            wp_redirect($url);
            exit;
        }
    }
}
add_action('init', 'makerbud_redirect_to_custom_lostpassword');

/**
 * Handle App Redirect
 * Redirects /app/ to https://app.makerbud.net
 */
function makerbud_handle_app_redirect() {
    if (is_page('app') || strpos($_SERVER['REQUEST_URI'], '/app/') !== false || strpos($_SERVER['REQUEST_URI'], '/app') !== false) {
        // Don't redirect if we're on an actual page called 'app' that exists
        if (get_page_by_path('app')) {
            return;
        }
        wp_redirect('https://app.makerbud.net', 301);
        exit;
    }
}
add_action('template_redirect', 'makerbud_handle_app_redirect');

/**
 * Handle Spanish Pricing Redirect
 * Redirects /precios/ to pricing page with Spanish language
 */
function makerbud_handle_precios_redirect() {
    if (is_page('precios') || strpos($_SERVER['REQUEST_URI'], '/precios/') !== false || strpos($_SERVER['REQUEST_URI'], '/precios') !== false) {
        // Don't redirect if a page called 'precios' actually exists
        if (get_page_by_path('precios')) {
            return;
        }
        $url = add_query_arg('lang', 'es', home_url('/pricing/'));
        wp_redirect($url, 301);
        exit;
    }
}
add_action('template_redirect', 'makerbud_handle_precios_redirect');

/**
 * Disable canonical redirect on lost password page to prevent parameter stripping
 */
function makerbud_disable_canonical_on_lostpassword($redirect_url) {
    if (is_page('lost-password') || is_page_template('page-lost-password.php')) {
        return false;
    }
    return $redirect_url;
}
add_filter('redirect_canonical', 'makerbud_disable_canonical_on_lostpassword');

/**
 * WordPress Login Page Branding
 */
function makerbud_login_enqueue_styles() {
    // Don't deregister core styles - just override them
    // Enqueue custom styles with high priority to override WP defaults
    $version = '2.2.0.' . time(); // Cache-busting with timestamp
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0', 'all');
    wp_enqueue_style('makerbud-login', get_template_directory_uri() . '/assets/css/login.css', array(), $version, 'all');
}
add_action('login_enqueue_scripts', 'makerbud_login_enqueue_styles', 10);

function makerbud_login_head_logo() {
    $logo_url = get_template_directory_uri() . '/assets/images/LogoWebsite7.png';
    $home_url = home_url('/');
    
    // Add comprehensive inline CSS to ensure styles load
    echo '<style>
        /* Override WordPress default login styles */
        html body.login {
            background: linear-gradient(135deg, #5f74e7 0%, #7748a2 52%, #3f367f 100%) !important;
            font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif !important;
            min-height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 20px !important;
            position: relative !important;
        }
        
        /* Add decorative background elements like the site */
        html body.login::before {
            content: "";
            position: fixed;
            width: 420px;
            height: 420px;
            top: -120px;
            left: -120px;
            background: rgba(195, 210, 255, 0.18);
            border-radius: 50%;
            filter: blur(50px);
            pointer-events: none;
            z-index: 0;
        }
        
        html body.login::after {
            content: "";
            position: fixed;
            width: 380px;
            height: 380px;
            bottom: -120px;
            right: -100px;
            background: rgba(209, 185, 246, 0.18);
            border-radius: 50%;
            filter: blur(50px);
            pointer-events: none;
            z-index: 0;
        }
        
        html body.login #login {
            background: #ffffff !important;
            border-radius: 24px !important;
            box-shadow: 0 28px 70px rgba(25, 15, 80, 0.32) !important;
            padding: 44px 42px 36px !important;
            max-width: 420px !important;
            width: 100% !important;
            margin: auto !important;
            float: none !important;
            position: relative !important;
            z-index: 1;
        }
        
        html body.login #login h1 {
            margin: 0 0 28px !important;
            text-align: center !important;
        }
        
        html body.login #login h1 a {
            background-image: url("' . esc_url($logo_url) . '") !important;
            background-size: contain !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            width: 130px !important;
            height: 36px !important;
            display: block !important;
            margin: 0 auto !important;
            text-indent: -9999px !important;
            overflow: hidden !important;
            box-shadow: none !important;
        }
        
        html body.login form {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        
        html body.login form p {
            margin: 0 0 18px !important;
        }
        
        html body.login form label {
            font-weight: 600 !important;
            color: #2f396f !important;
            font-size: 0.88rem !important;
            display: block !important;
            margin-bottom: 7px !important;
        }
        
        html body.login input[type="text"],
        html body.login input[type="password"],
        html body.login input[type="email"] {
            width: 100% !important;
            padding: 13px 15px !important;
            border: 1.5px solid #cfd8fd !important;
            border-radius: 12px !important;
            font-size: 0.97rem !important;
            font-family: "Segoe UI", "Inter", system-ui, sans-serif !important;
            color: #1d2340 !important;
            background: #f8f9ff !important;
            box-shadow: none !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
            margin-top: 0 !important;
            -webkit-appearance: none !important;
            appearance: none !important;
        }
        
        html body.login input[type="text"]:focus,
        html body.login input[type="password"]:focus,
        html body.login input[type="email"]:focus {
            border-color: #667eea !important;
            background: #ffffff !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.18) !important;
        }
        
        html body.login input[type="submit"],
        html body.login .button-primary {
            width: 100% !important;
            background: linear-gradient(135deg, #667eea, #764ba2) !important;
            color: #fff !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 14px 20px !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
            font-family: "Segoe UI", "Inter", system-ui, sans-serif !important;
            cursor: pointer !important;
            box-shadow: 0 6px 18px rgba(102, 126, 234, 0.38) !important;
            transition: transform 0.18s ease, box-shadow 0.18s ease !important;
            text-shadow: none !important;
            height: auto !important;
            letter-spacing: 0.02em !important;
            -webkit-appearance: none !important;
            appearance: none !important;
        }
        
        html body.login input[type="submit"]:hover,
        html body.login .button-primary:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 10px 28px rgba(102, 126, 234, 0.46) !important;
        }
        
        html body.login .forgetmenot label {
            display: flex !important;
            align-items: center !important;
            gap: 7px !important;
            color: #667085 !important;
            font-size: 0.88rem !important;
            font-weight: 400 !important;
            cursor: pointer !important;
            margin: 0 !important;
        }
        
        html body.login #nav,
        html body.login #backtoblog {
            text-align: center !important;
            margin-top: 16px !important;
            padding: 0 !important;
        }
        
        html body.login #nav a,
        html body.login #backtoblog a {
            color: #667eea !important;
            font-size: 0.88rem !important;
            font-weight: 500 !important;
            text-decoration: none !important;
        }
        
        html body.login #nav a:hover,
        html body.login #backtoblog a:hover {
            color: #764ba2 !important;
            text-decoration: underline !important;
        }
        
        /* Hide the default "Back to" link and add custom one */
        html body.login #backtoblog {
            display: none !important;
        }
    </style>';
    
    // Add custom "Back to Home" link after the login form
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            var loginContainer = document.getElementById("login");
            if (loginContainer) {
                var backLink = document.createElement("p");
                backLink.style.textAlign = "center";
                backLink.style.marginTop = "20px";
                backLink.style.paddingTop = "20px";
                backLink.style.borderTop = "1px solid #e5e7eb";
                backLink.innerHTML = \'<a href="' . esc_js($home_url) . '" style="color: #667eea; font-size: 0.88rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-arrow-left"></i> Back to Home</a>\';
                loginContainer.appendChild(backLink);
            }
        });
    </script>';
}
add_action('login_head', 'makerbud_login_head_logo');

function makerbud_login_header_url() {
    return home_url();
}
add_filter('login_headerurl', 'makerbud_login_header_url');

/**
 * AJAX handler for saving user language preference
 */
function makerbud_save_user_language() {
    check_ajax_referer('makerbud_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'User not logged in'));
    }
    
    $lang = sanitize_text_field($_POST['lang']);
    if (in_array($lang, array('en', 'es'))) {
        update_user_meta(get_current_user_id(), 'preferred_language', $lang);
        wp_send_json_success(array('message' => 'Language saved'));
    }
    
    wp_send_json_error(array('message' => 'Invalid language'));
}
add_action('wp_ajax_save_user_language', 'makerbud_save_user_language');

/**
 * Custom excerpt length
 */
function makerbud_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'makerbud_excerpt_length');

/**
 * Custom excerpt more
 */
function makerbud_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'makerbud_excerpt_more');

/**
 * Add body classes
 */
function makerbud_body_classes($classes) {
    $lang = makerbud_determine_language();
    $classes[] = 'lang-' . $lang;
    
    if (is_front_page()) {
        $classes[] = 'front-page';
    }
    
    return $classes;
}
add_filter('body_class', 'makerbud_body_classes');

/**
 * Remove WordPress version
 */
remove_action('wp_head', 'wp_generator');

/**
 * Add custom logo support
 */
function makerbud_custom_logo_setup() {
    $defaults = array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    );
    add_theme_support('custom-logo', $defaults);
}
add_action('after_setup_theme', 'makerbud_custom_logo_setup');

/**
 * Register page templates
 */
function makerbud_page_templates($templates) {
    $templates['page-features.php']    = __('Features Page', 'makerbud');
    $templates['page-contact.php']     = __('Contact Page', 'makerbud');
    $templates['page-help-videos.php'] = __('Help Videos Page', 'makerbud');
    $templates['page-terms.php']       = __('Terms & Conditions', 'makerbud');
    $templates['page-privacy.php']     = __('Privacy Policy', 'makerbud');
    $templates['page-dashboard.php']   = __('Dashboard Info Page', 'makerbud');
    $templates['page-login.php']       = __('Login Page', 'makerbud');
    return $templates;
}
add_filter('theme_page_templates', 'makerbud_page_templates');

/**
 * Load correct page template — first checks WP Admin assignment,
 * then falls back to slug-based auto-routing.
 */
function makerbud_load_page_template($template) {
    if (is_page()) {
        // Respect manually-assigned template from WP Admin
        $page_template = get_post_meta(get_the_ID(), '_wp_page_template', true);
        if ($page_template && 'default' !== $page_template) {
            $tpl = get_template_directory() . '/' . $page_template;
            if (file_exists($tpl)) {
                return $tpl;
            }
        }
        // Auto-route by page slug (fixes pages where template was never assigned in WP Admin)
        $slug_map = array(
            'contact'              => 'page-contact.php',
            'contact-us'           => 'page-contact.php',
            'contacto'             => 'page-contact.php',
            'features'             => 'page-features.php',
            'caracteristicas'      => 'page-features.php',
            'help-videos'          => 'page-help-videos.php',
            'videos-de-ayuda'      => 'page-help-videos.php',
            'ayuda'                => 'page-help-videos.php',
            'terms-and-conditions' => 'page-terms.php',
            'terms'                => 'page-terms.php',
            'terminos'             => 'page-terms.php',
            'terminos-y-condiciones' => 'page-terms.php',
            'privacy-policy'       => 'page-privacy.php',
            'privacy'              => 'page-privacy.php',
            'privacidad'           => 'page-privacy.php',
            'politica-de-privacidad' => 'page-privacy.php',
            'log-in'               => 'page-login.php',
            'login'                => 'page-login.php',
        );
        $slug = get_post_field('post_name', get_the_ID());
        if (!empty($slug) && isset($slug_map[$slug])) {
            $tpl = get_template_directory() . '/' . $slug_map[$slug];
            if (file_exists($tpl)) {
                return $tpl;
            }
        }
    }
    return $template;
}
add_filter('template_include', 'makerbud_load_page_template');

/**
 * Register sidebars
 */
function makerbud_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Widget 1', 'makerbud'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here to appear in footer.', 'makerbud'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'makerbud_widgets_init');

/**
 * Replace theme-my-login shortcode with pmpro_login shortcode
 */
function makerbud_replace_theme_my_login_shortcode($content) {
    // Replace theme-my-login shortcode with our pmpro_login shortcode
    $content = str_replace('[theme-my-login]', '[pmpro_login]', $content);
    return $content;
}
add_filter('the_content', 'makerbud_replace_theme_my_login_shortcode', 10);

/**
 * Disable Elementor on login page to ensure custom template is used
 */
function makerbud_disable_elementor_on_login_page() {
    if (is_page('log-in') || is_page('login')) {
        add_filter('elementor/location/detect', '__return_false');
        add_filter('elementor/can_use_post_type', '__return_false');
    }
}
add_action('template_redirect', 'makerbud_disable_elementor_on_login_page', 1);

/**
 * Redirect non-admins to dashboard after login
 */
function makerbud_login_redirect($redirect_to, $request, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (in_array('administrator', $user->roles)) {
            return admin_url();
        } else {
            return home_url('/dashboard/');
        }
    }
    return $redirect_to;
}
add_filter('login_redirect', 'makerbud_login_redirect', 10, 3);

/**
 * Force Theme My Login to respect the login_redirect filter
 */
add_filter('tml_login_redirect', 'makerbud_login_redirect', 10, 3);

/**
 * Redirect failed logins to custom login page
 */
function makerbud_redirect_failed_login($username) {
    $referrer = $_SERVER['HTTP_REFERER'];
    // Check if the request came from our custom login page
    if (!empty($referrer) && !strstr($referrer, 'wp-login') && !strstr($referrer, 'wp-admin')) {
        $login_url = makerbud_preserve_lang_in_url(home_url('/log-in/'));
        wp_redirect(add_query_arg('login', 'failed', $login_url));
        exit;
    }
}
add_action('wp_login_failed', 'makerbud_redirect_failed_login');

/**
 * ============================================
 * PHASE 1 SEO FIXES
 * ============================================
 */

/**
 * Fix Canonical Tag on English Homepage
 * Ensures English homepage points to correct canonical URL
 */
function makerbud_fix_canonical($canonical) {
    if (is_front_page()) {
        $lang = makerbud_determine_language();
        if ($lang === 'es') {
            return home_url('/?lang=es');
        }
        return home_url('/');
    }
    return $canonical;
}
add_filter('wpseo_canonical', 'makerbud_fix_canonical', 10, 1);

/**
 * Remove Duplicate Open Graph Tags
 * Prevents duplicate og:title, og:description, og:url, og:image
 */
function makerbud_remove_duplicate_og_tags() {
    // Remove Yoast's default OG tags since we add custom ones in seo.php
    remove_action('wp_head', 'wpseo_opengraph', 10);
}
add_action('init', 'makerbud_remove_duplicate_og_tags');

/**
 * Fix Spanish Homepage Title
 * Ensures Spanish homepage has translated title
 */
function makerbud_translate_page_title($title) {
    if (is_front_page()) {
        $lang = makerbud_determine_language();
        if ($lang === 'es') {
            return 'Inicio - MakerBud';
        }
    }
    return $title;
}
add_filter('wpseo_title', 'makerbud_translate_page_title', 10, 1);

/**
 * Improve Page Titles for SEO
 * Creates descriptive, keyword-rich titles for key pages
 */
function makerbud_improve_page_titles($title) {
    $lang = makerbud_determine_language();

    if (is_page('features')) {
        if ($lang === 'es') {
            return 'Características Completas de MakerBud - Software de Gestión para Creadores';
        }
        return 'Complete MakerBud Features - Management Software for Makers';
    }

    if (is_page('contact-us')) {
        if ($lang === 'es') {
            return 'Contáctanos - Soporte de MakerBud';
        }
        return 'Contact Us - MakerBud Support';
    }

    if (is_page('help-videos')) {
        if ($lang === 'es') {
            return 'Tutoriales y Guías de Ayuda - MakerBud';
        }
        return 'Tutorials and Help Guides - MakerBud';
    }

    if (is_page('membership-levels') || is_page(array('membership-account/membership-levels'))) {
        if ($lang === 'es') {
            return 'Planes y Precios de MakerBud - Elige Tu Plan';
        }
        return 'MakerBud Plans and Pricing - Choose Your Plan';
    }

    if (is_page('terms-and-conditions')) {
        if ($lang === 'es') {
            return 'Términos y Condiciones de Servicio - MakerBud';
        }
        return 'Terms and Conditions of Service - MakerBud';
    }

    if (is_page('privacy-policy')) {
        if ($lang === 'es') {
            return 'Política de Privacidad - MakerBud';
        }
        return 'Privacy Policy - MakerBud';
    }

    return $title;
}
add_filter('wpseo_title', 'makerbud_improve_page_titles', 10, 1);

/**
 * Add Noindex to Login Page
 * Prevents search engines from indexing login page
 */
function makerbud_noindex_login() {
    if (is_page('log-in') || is_page('login')) {
        echo '<meta name="robots" content="noindex, nofollow">' . "\n";
    }
}
add_action('wp_head', 'makerbud_noindex_login', 1);

/**
 * Add Noindex to Dashboard Page
 * Prevents search engines from indexing dashboard
 */
function makerbud_noindex_dashboard() {
    if (is_page('dashboard')) {
        echo '<meta name="robots" content="noindex, nofollow">' . "\n";
    }
}
add_action('wp_head', 'makerbud_noindex_dashboard', 1);

/**
 * Add Noindex to Membership Account Pages
 * Prevents search engines from indexing PMPro account pages
 */
function makerbud_noindex_pmpro_pages() {
    $pmpro_pages = array('membership-account', 'membership-invoice', 'membership-billing', 'membership-cancel', 'your-profile', 'membership-checkout');
    foreach ($pmpro_pages as $page) {
        if (is_page($page)) {
            echo '<meta name="robots" content="noindex, nofollow">' . "\n";
            break;
        }
    }
}
add_action('wp_head', 'makerbud_noindex_pmpro_pages', 1);

/**
 * Remove Fake Review Data from Schema
 * Removes aggregateRating with fake data from Product schema
 */
function makerbud_remove_fake_reviews($schema) {
    // This will be handled in seo.php by modifying the AI meta tags function
    return $schema;
}
