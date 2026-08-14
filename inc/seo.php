<?php
/**
 * SEO Optimization Functions
 * 
 * @package MakerBud
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add meta tags for SEO
 */
function makerbud_seo_meta_tags() {
    global $post;
    
    $lang = makerbud_determine_language();
    
    // Default meta description
    $description = __('MakerBud - The ultimate project administration software for makers. Generate accurate quotes, track projects, and manage your business effortlessly.', 'makerbud');
    
    // Page-specific descriptions
    if (is_front_page()) {
        $description = $lang === 'es'
            ? 'Calculá costos reales, generá cotizaciones PDF profesionales, manejá clientes y controlá ganancias para impresión 3D, CNC, corte láser y negocios maker.'
            : 'Calculate real project costs, generate professional PDF quotes, manage clients, and track profit for 3D printing, CNC, laser cutting, and custom maker businesses.';
    } elseif (is_page('features')) {
        $description = $lang === 'es'
            ? 'Descubre todas las características de MakerBud: gestión de clientes, seguimiento de proyectos, administración de máquinas, inventario de materiales y finanzas - todo en una plataforma.'
            : 'Discover all MakerBud features: client management, project tracking, machine administration, material inventory, and finance - all in one platform.';
    } elseif (is_page('contact-us')) {
        $description = $lang === 'es'
            ? 'Contáctanos para obtener soporte, hacer preguntas o aprender más sobre MakerBud. Nuestro equipo está aquí para ayudarte a hacer crecer tu negocio de creador.'
            : 'Contact us for support, questions, or to learn more about MakerBud. Our team is here to help you grow your maker business.';
    } elseif (is_page('help-videos')) {
        $description = $lang === 'es'
            ? 'Aprende a usar MakerBud con nuestros tutoriales en video y guías paso a paso. Domina todas las características y maximiza tu productividad.'
            : 'Learn how to use MakerBud with our video tutorials and step-by-step guides. Master all features and maximize your productivity.';
    } elseif (is_page('membership-levels') || is_page(array('membership-account/membership-levels'))) {
        $description = $lang === 'es'
            ? 'Elige el plan perfecto para tu negocio de creador. Desde gratis hasta premium, tenemos opciones para cada etapa de crecimiento con prueba gratuita.'
            : 'Choose the perfect plan for your maker business. From free to premium, we have options for every growth stage with free trial.';
    } elseif (is_page('terms-and-conditions')) {
        $description = $lang === 'es'
            ? 'Términos y condiciones de servicio de MakerBud. Lee nuestros términos de uso, políticas de cuenta, cancelación y más.'
            : 'MakerBud terms and conditions of service. Read our terms of use, account policies, cancellation, and more.';
    } elseif (is_page('privacy-policy')) {
        $description = $lang === 'es'
            ? 'Política de privacidad de MakerBud. Aprende cómo protegemos tu información personal y tus derechos de datos.'
            : 'MakerBud privacy policy. Learn how we protect your personal information and your data rights.';
    }
    
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";

    // Keywords focused on pricing queries
    $keywords = $lang === 'es'
        ? 'makerbud, software de cotización, impresión 3D, CNC, corte láser, calculadora de costos, cotizaciones PDF, gestión de proyectos, negocios maker'
        : 'makerbud, quote software, 3D printing, CNC, laser cutting, cost calculator, PDF quotes, project management, maker business';
    echo '<meta name="keywords" content="' . esc_attr($keywords) . '">' . "\n";

    // Open Graph and Twitter Card tags are handled by Yoast SEO.
    // The theme previously output duplicate OG/Twitter tags which conflicted with Yoast.
    // If Yoast is ever deactivated, re-enable the OG/Twitter output below.

    // Canonical URL - fix for language-specific canonicals
    if (is_front_page()) {
        $canonical_url = $lang === 'es' ? home_url('/?lang=es') : home_url('/');
        echo '<link rel="canonical" href="' . esc_url($canonical_url) . '">' . "\n";
    } else {
        echo '<link rel="canonical" href="' . esc_url(get_permalink()) . '">' . "\n";
    }
    
    // Language alternate links
    $current_url = home_url($_SERVER['REQUEST_URI']);
    echo '<link rel="alternate" hreflang="en" href="' . esc_url(add_query_arg('lang', 'en', $current_url)) . '">' . "\n";
    echo '<link rel="alternate" hreflang="es" href="' . esc_url(add_query_arg('lang', 'es', $current_url)) . '">' . "\n";
    echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(add_query_arg('lang', 'en', $current_url)) . '">' . "\n";
}
add_action('wp_head', 'makerbud_seo_meta_tags');

/**
 * Add structured data for pricing
 */
function makerbud_pricing_schema() {
    if (!is_front_page()) return;
    
    $lang = makerbud_determine_language();
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => 'MakerBud',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Web',
        'description' => $lang === 'es'
            ? 'Software de cotización y gestión para negocios de impresión 3D, CNC, corte láser y fabricación personalizada. Calculá costos reales, generá cotizaciones PDF y gestioná clientes y proyectos.'
            : 'Quoting and business management software for 3D printing, CNC, laser cutting, and custom fabrication businesses. Calculate real costs, generate PDF quotes, and manage clients and projects.',
        'offers' => array(
            array(
                '@type' => 'Offer',
                'name' => $lang === 'es' ? 'Prueba Premium Gratuita' : 'Free Premium Trial',
                'price' => '0',
                'priceCurrency' => 'USD',
                'description' => $lang === 'es'
                    ? 'Prueba todas las funciones Premium gratis durante 30 días. No se requiere tarjeta de crédito.'
                    : 'Try all Premium features free for 30 days. No credit card required.'
            ),
            array(
                '@type' => 'Offer',
                'name' => $lang === 'es' ? 'Plan Básico' : 'Basic Plan',
                'price' => '20',
                'priceCurrency' => 'USD',
                'billingDuration' => 'P1M',
                'description' => $lang === 'es'
                    ? 'Gestiona 1 máquina, clientes ilimitados, cotizaciones y costos. Prueba gratuita de 30 días.'
                    : 'Manage 1 machine, unlimited clients, quoting and cost tools. 30 day free trial.'
            ),
            array(
                '@type' => 'Offer',
                'name' => $lang === 'es' ? 'Plan Premium' : 'Premium Plan',
                'price' => '30',
                'priceCurrency' => 'USD',
                'billingDuration' => 'P1M',
                'description' => $lang === 'es'
                    ? 'Gestiona hasta 3 máquinas, clientes ilimitados, herramientas avanzadas. Prueba gratuita de 30 días.'
                    : 'Manage up to 3 machines, unlimited clients, advanced tools. 30 day free trial.'
            ),
            array(
                '@type' => 'Offer',
                'name' => $lang === 'es' ? 'Plan Profesional' : 'Professional Plan',
                'price' => '45',
                'priceCurrency' => 'USD',
                'billingDuration' => 'P1M',
                'description' => $lang === 'es'
                    ? 'Máquinas ilimitadas, clientes ilimitados, proyectos complejos, soporte prioritario.'
                    : 'Unlimited machines, unlimited clients, complex projects, priority support.'
            )
        ),
        'featureList' => array(
            $lang === 'es' ? 'Cotización con costos reales de máquinas, materiales y mano de obra' : 'Quoting with real machine, material, and labor costs',
            $lang === 'es' ? 'Generación de cotizaciones PDF profesionales' : 'Professional PDF quote generation',
            $lang === 'es' ? 'Gestión de clientes y proyectos' : 'Client and project management',
            $lang === 'es' ? 'Seguimiento de costos, pagos y ganancias' : 'Cost, payment, and profit tracking',
            $lang === 'es' ? 'Inventario de materiales y gestión de máquinas' : 'Material inventory and machine management',
            $lang === 'es' ? 'Disponible en inglés y español' : 'Available in English and Spanish'
        )
    );
    
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'makerbud_pricing_schema');

/**
 * Add FAQ schema for pricing questions
 */
function makerbud_faq_schema() {
    if (!is_front_page()) return;
    
    $lang = makerbud_determine_language();
    
    $faq_schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array()
    );
    
    $questions_en = array(
        array(
            'name' => 'How do I price my 3D printing services?',
            'answer' => 'MakerBud helps you price 3D printing services by calculating material costs, machine time, labor rates, and overhead. Simply input your project details and our algorithm generates accurate quotes.'
        ),
        array(
            'name' => 'How do I price CNC cutting services?',
            'answer' => 'With MakerBud, you can price CNC cutting services by factoring in material costs, cutting time, tool wear, and your desired markup. Our intelligent quoting system handles all calculations automatically.'
        ),
        array(
            'name' => 'How do I price laser cutting services?',
            'answer' => 'MakerBud simplifies laser cutting pricing by considering material type, thickness, cutting speed, power consumption, and your labor rate. Get accurate quotes in seconds.'
        ),
        array(
            'name' => 'How to price a service for my maker business?',
            'answer' => 'MakerBud provides comprehensive service pricing tools that consider materials, time, labor, overhead, and profit margins. Our software helps makers price their services accurately and competitively.'
        ),
        array(
            'name' => 'How to price a product for my maker business?',
            'answer' => 'Use MakerBud\'s product pricing calculator to factor in material costs, production time, machine depreciation, labor, and desired profit margin. Get professional pricing recommendations instantly.'
        )
    );
    
    $questions_es = array(
        array(
            'name' => '¿Cómo poner precio a mis servicios de impresión 3D?',
            'answer' => 'MakerBud te ayuda a poner precio a servicios de impresión 3D calculando costos de materiales, tiempo de máquina, tarifas de mano de obra y gastos generales. Simplemente ingresá los detalles de tu proyecto y el sistema genera cotizaciones precisas.'
        ),
        array(
            'name' => '¿Cómo poner precio a mis servicios de corte CNC?',
            'answer' => 'Con MakerBud, podés poner precio a servicios de corte CNC considerando costos de materiales, tiempo de corte, desgaste de herramientas y tu margen deseado. El sistema de cotización maneja todos los cálculos automáticamente.'
        ),
        array(
            'name' => '¿Cómo poner precio a mis servicios de corte láser?',
            'answer' => 'MakerBud simplifica la fijación de precios de corte láser considerando tipo de material, grosor, velocidad de corte, consumo de energía y tu tarifa de mano de obra. Obtené cotizaciones precisas en segundos.'
        ),
        array(
            'name' => '¿Cómo poner precio a un servicio para mi negocio maker?',
            'answer' => 'MakerBud proporciona herramientas completas de fijación de precios que consideran materiales, tiempo, mano de obra, gastos generales y márgenes de beneficio. El software ayuda a los makers a poner precio a sus servicios con precisión y competitividad.'
        ),
        array(
            'name' => '¿Cómo poner precio a un producto para mi negocio maker?',
            'answer' => 'Usá la calculadora de precios de productos de MakerBud para considerar costos de materiales, tiempo de producción, depreciación de máquina, mano de obra y margen de beneficio deseado. Obtené recomendaciones de precios profesionales al instante.'
        )
    );
    
    $questions = $lang === 'es' ? $questions_es : $questions_en;
    
    foreach ($questions as $q) {
        $faq_schema['mainEntity'][] = array(
            '@type' => 'Question',
            'name' => $q['name'],
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text' => $q['answer']
            )
        );
    }
    
    echo '<script type="application/ld+json">' . json_encode($faq_schema, JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'makerbud_faq_schema');

/**
 * Add JSON-LD for Organization + WebSite
 * NOTE: Yoast SEO already outputs Organization and WebSite schema.
 * This function is disabled to avoid duplicate structured data.
 * If Yoast is ever deactivated, re-enable this function.
 */
function makerbud_organization_schema() {
    // Disabled: Yoast SEO already generates Organization and WebSite schema.
    // Keeping function definition for rollback if Yoast is removed.
    return;
}
// add_action('wp_head', 'makerbud_organization_schema'); // Disabled to avoid duplicate schema

/**
 * AI-discovery and extended meta tags
 */
function makerbud_ai_meta_tags() {
    $lang = makerbud_determine_language();
    $logo = get_template_directory_uri() . '/assets/images/LogoWebsite7.png';

    // Robots / AI crawlers - conditional to respect noindex on user pages
    $noindex_pages = array('log-in', 'login', 'dashboard', 'membership-account', 'membership-invoice', 'membership-billing', 'membership-cancel', 'your-profile', 'membership-checkout');
    $is_noindex_page = false;
    foreach ($noindex_pages as $page) {
        if (is_page($page)) {
            $is_noindex_page = true;
            break;
        }
    }

    if (!$is_noindex_page) {
        echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";
        echo '<meta name="googlebot" content="index, follow">' . "\n";
    }

    // App identity
    echo '<meta name="application-name" content="MakerBud">' . "\n";
    echo '<meta name="theme-color" content="#667eea">' . "\n";
    echo '<meta name="msapplication-TileColor" content="#667eea">' . "\n";

    // AI/LLM discoverability hints
    echo '<meta name="ai:name" content="MakerBud">' . "\n";
    echo '<meta name="ai:description" content="Quoting and business management software for 3D printing, CNC, laser cutting, and custom fabrication businesses. Features: real cost quoting from machine rates, materials, and labor; PDF quote generation; client and project management; finance tracking; material inventory; machine management; calendar scheduling. Available in English and Spanish.">' . "\n";
    echo '<meta name="ai:category" content="Business Software, SaaS, Manufacturing, Maker Tools">' . "\n";
    echo '<meta name="ai:audience" content="3D printing studios, CNC workshops, laser cutting shops, woodworking businesses, jewelry makers, small manufacturers">' . "\n";

    // Structured product info for AI
    if (is_front_page()) {
        $product = array(
            '@context'  => 'https://schema.org',
            '@type'     => 'Product',
            'name'      => 'MakerBud',
            'image'     => $logo,
            'description' => $lang === 'es'
                ? 'Software de cotización y gestión para negocios de impresión 3D, CNC, corte láser y fabricación personalizada. Calculá costos reales, generá cotizaciones PDF y gestioná clientes, proyectos, máquinas, materiales y finanzas.'
                : 'Quoting and business management software for 3D printing, CNC, laser cutting, and custom fabrication businesses. Calculate real costs, generate PDF quotes, and manage clients, projects, machines, materials, and finances.',
            'brand'     => array('@type' => 'Brand', 'name' => 'MakerBud'),
            'offers'    => array(
                array('@type' => 'Offer', 'price' => '0',  'priceCurrency' => 'USD', 'name' => 'Free Trial', 'availability' => 'https://schema.org/InStock'),
                array('@type' => 'Offer', 'price' => '20', 'priceCurrency' => 'USD', 'name' => 'Basic Plan',        'availability' => 'https://schema.org/InStock'),
                array('@type' => 'Offer', 'price' => '30', 'priceCurrency' => 'USD', 'name' => 'Premium Plan',      'availability' => 'https://schema.org/InStock'),
                array('@type' => 'Offer', 'price' => '45', 'priceCurrency' => 'USD', 'name' => 'Professional Plan', 'availability' => 'https://schema.org/InStock'),
            ),
            // aggregateRating removed - reviews not yet available
            // Will be added when real reviews are collected
        );
        echo '<script type="application/ld+json">' . json_encode($product, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }

    // BreadcrumbList for inner pages
    if (!is_front_page() && !is_home()) {
        $items = array(
            array('@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url('/'))
        );
        if (is_singular()) {
            global $post;
            $items[] = array('@type' => 'ListItem', 'position' => 2, 'name' => get_the_title($post->ID), 'item' => get_permalink($post->ID));
        }
        $breadcrumb = array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items);
        echo '<script type="application/ld+json">' . json_encode($breadcrumb, JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
}
add_action('wp_head', 'makerbud_ai_meta_tags');
