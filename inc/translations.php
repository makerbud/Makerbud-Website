<?php
/**
 * Translation System
 * 
 * @package MakerBud
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Determine user's language
 */
function makerbud_determine_language() {
    // Prevent early calls before WordPress is ready
    if (!did_action('plugins_loaded')) {
        return 'en';
    }

    // Check if user is logged in and has preference (highest priority)
    if (function_exists('is_user_logged_in') && is_user_logged_in()) {
        $user_lang = get_user_meta(get_current_user_id(), 'preferred_language', true);
        if ($user_lang && in_array($user_lang, array('en', 'es'))) {
            return $user_lang;
        }
    }

    // Check persistent cookie (second priority)
    if (isset($_COOKIE['makerbud_lang'])) {
        $lang = sanitize_text_field($_COOKIE['makerbud_lang']);
        if (in_array($lang, array('en', 'es'))) {
            return $lang;
        }
    }

    // Check URL parameter (third priority - used for language switcher)
    if (isset($_GET['lang'])) {
        $lang = sanitize_text_field($_GET['lang']);
        if (in_array($lang, array('en', 'es'))) {
            return $lang;
        }
    }

    // Check browser locale (fallback)
    $browser_lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? 'en', 0, 2);
    return in_array($browser_lang, array('en', 'es')) ? $browser_lang : 'en';
}

/**
 * Get translations for current language
 */
function makerbud_get_translations($lang = null) {
    $lang = $lang ?: makerbud_determine_language();
    
    $translations = array(
        'en' => array(
            // Hero Section - Pain-focused messaging
            'hero_eyebrow' => 'Quoting & Business Management for Makers',
            'hero_title' => 'Stop Guessing What to Charge for Custom Maker Projects',
            'hero_subtitle' => 'Calculate real costs, generate professional PDF quotes, manage clients, and track profit—all in one simple platform.',
            'hero_description' => 'MakerBud helps 3D printing services, CNC shops, laser cutters, and makers calculate real project costs, generate professional PDF quotes, manage clients, and track profitability.',
            'hero_audience' => 'Built for 3D printing services, CNC shops, laser cutting businesses, woodworkers, jewelry makers, and custom fabricators.',
            'cta_button' => 'Try MakerBud Free',
            'cta_secondary' => 'See How It Works',
            'lang_toggle' => 'ES',
            
            // Navigation
            'nav_home' => 'Home',
            'nav_features' => 'Features',
            'nav_pricing' => 'Pricing',
            'nav_help' => 'Help Videos',
            'nav_contact' => 'Contact Us',
            'nav_dashboard' => 'Dashboard',
            'nav_app' => 'Go to Makerbud',
            'nav_login' => 'Log In',
            'nav_signup' => 'Sign Up',
            'nav_logout' => 'Log Out',
            
            // Features
            'why_makerbud' => 'Why MakerBud?',
            'why_makerbud_desc' => 'MakerBud is built specifically for maker businesses — not generic CRMs or spreadsheets. Calculate quotes from your real machine rates, material costs, and labor, then track projects from quote to delivery.',
            
            'make_it_your_own' => 'Make it your Own!',
            'make_it_your_own_desc' => 'Customization is at the core of MakerBud, allowing you to tailor the software to fit your unique needs. From language, currency, labor rate and order number prefix, personalize MakerBud to align with your company\'s identity.',
            
            'quote_creations' => 'Quote your Creations',
            'quote_creations_desc' => 'With Makerbud, generating accurate quotes has never been easier. Simply input your project details, including materials, dimensions, times, and let our intelligent algorithm do the rest.',
            
            'track_accounts' => 'Track Costs to Pay and Accounts Receivable',
            'track_accounts_desc' => 'Take control of your financial management with Makerbud. Say goodbye to the stress of tracking costs to pay and accounts receivable, and say hello to effortless financial control.',
            
            'track_progress' => 'Track your project\'s progress',
            'track_progress_desc' => 'Take complete control of your projects with Makerbud\'s all-in-one platform. Track progress, costs, payments, and delivery dates effortlessly with real-time updates.',
            
            'cloud_based' => 'Cloud Based',
            'cloud_based_desc' => 'Access your information anytime, anywhere with Makerbud\'s cloud-based platform. All your project data is at your fingertips on any device.',
            
            // Pricing
            'pricing_title' => 'Choose Your Plan',
            'pricing_subtitle' => 'Choose the perfect plan for your business',
            'pricing_free' => 'Free',
            'pricing_starter' => 'Starter',
            'pricing_growth' => 'Growth',
            'pricing_premium' => 'Premium',
            'pricing_per_month' => '/mo',
            'pricing_free_forever' => '30 day free trial',
            'pricing_get_started' => 'Get Started Free',
            'pricing_order_now' => 'Order Now!',
            'pricing_most_popular' => 'Most Popular',

            'hero_kpi_quotes' => 'Real cost quoting',
            'hero_kpi_uptime' => 'PDF quote export',
            'hero_kpi_plans' => 'Free trial available',

            // Free Plan
            'free_plan_title' => 'Free Plan',
            'free_plan_price' => '$0.00',
            'free_plan_feature_1' => 'Manage up to 3 machines seamlessly',
            'free_plan_feature_2' => 'Enhanced features like Project Templates',
            'free_plan_feature_3' => 'Priority support and personalized assistance',
            'free_plan_feature_4' => 'No Credit Card Required!',
            
            // Starter Plan
            'starter_plan_title' => 'Starter Plan',
            'starter_plan_price' => '$20.0/mo',
            'starter_plan_feature_1' => 'Ideal for startups and small-scale operations',
            'starter_plan_feature_2' => 'Manage 1 machine efficiently',
            'starter_plan_feature_3' => 'Access to essential features for quoting',
            'starter_plan_feature_4' => '30 day free trial included!',
            
            // Growth Plan
            'growth_plan_title' => 'Growth Plan',
            'growth_plan_price' => '$30.0/mo',
            'growth_plan_feature_1' => 'Perfect for growing your business',
            'growth_plan_feature_2' => 'Manage up to 3 machines seamlessly',
            'growth_plan_feature_3' => 'Enhanced features and functionalities',
            'growth_plan_feature_4' => 'Access to MakerBud Web (Coming soon!)',
            'growth_plan_feature_5' => '30 day free trial included!',
            
            // Premium Plan
            'premium_plan_title' => 'Premium Plan',
            'premium_plan_price' => '$45.0/mo',
            'premium_plan_feature_1' => 'The ultimate plan for established businesses',
            'premium_plan_feature_2' => 'All the features from the Premium Plan',
            'premium_plan_feature_3' => 'Unlimited machine management',
            'premium_plan_feature_4' => 'Advanced features for precise quoting',
            'premium_plan_feature_5' => 'Manage employees (coming Soon!)',
            
            // Display Plan Labels
            'plan_free_name' => 'Free Premium Trial',
            'plan_basic_name' => 'Basic',
            'plan_premium_name' => 'Premium',
            'plan_professional_name' => 'Professional',

            'plan_free_desc_1' => 'Perfect if this is your first time trying MakerBud',
            'plan_free_desc_2' => 'Manage up to 3 machines seamlessly',
            'plan_free_desc_3' => 'No credit card required',

            'plan_basic_desc_1' => 'Ideal for startups and small-scale operations',
            'plan_basic_desc_2' => 'Manage 1 machine efficiently',
            'plan_basic_desc_3' => 'Essential quoting and cost tools',

            'plan_premium_desc_1' => 'Perfect for growing your business',
            'plan_premium_desc_2' => 'Manage up to 3 machines seamlessly',
            'plan_premium_desc_3' => 'Advanced templates and workflows',

            'plan_professional_desc_1' => 'The ultimate plan for established businesses',
            'plan_professional_desc_2' => 'Unlimited machine management',
            'plan_professional_desc_3' => 'Advanced quoting and finance control',

            // CTA Section
            'not_sure_title' => 'Not sure if MakerBud is for you?',
            'not_sure_desc' => 'Tell us a little about your projects, and we can let you know if and how MakerBud would be a good option for you!',
            'contact_us' => 'Contact Us',

            // Footer
            'footer_copyright' => '(c) 2025 MakerBud. All rights reserved.',
            'help_center' => 'Help Center',
            'privacy_policy' => 'Privacy Policy',
            'terms_of_service' => 'Terms of Service',

            // Generic Pages
            'page_default_subtitle' => 'Everything you need to run your maker business efficiently.',
            'read_more' => 'Read More',
            'no_posts_found' => 'No posts found',
            'no_posts_message' => 'Sorry, no posts matched your criteria.',
            'page_not_found' => 'Page Not Found',
            'page_not_found_message' => 'Sorry, the page you are looking for does not exist or has been moved.',
            'back_home' => 'Back to Home',
            
            // Navigation
            'nav_home' => 'Home',
            'nav_features' => 'Features',
            'nav_pricing' => 'Pricing',
            'nav_help' => 'Help Videos',
            'nav_contact' => 'Contact',
            'nav_login' => 'Login',
            'nav_signup' => 'Get Started',
            'nav_dashboard' => 'Go to App',
            'login_title' => 'MakerBud Login',
            'login_subtitle' => 'Access your quotes, projects, clients, machines, and finances.',
            // Hero v2
            'hero_eyebrow' => 'Quoting & Business Management for Makers',
            'cta_learn_more' => 'See All Features',
            'badge_clients' => 'New Clients',
            'badge_this_month' => 'this month',
            'badge_clients_sub' => 'Add in seconds',
            'badge_revenue' => 'Monthly Revenue',
            'badge_revenue_sub' => 'Track in real time',
            // Trust bar
            'trust_cloud' => 'Cloud-based, access anywhere',
            'trust_bilingual' => 'English & Spanish',
            'trust_secure' => 'Secure & reliable',
            'trust_mobile' => 'Mobile-friendly',
            'trust_pdf' => 'PDF quote generation',
            // Feature overview cards
            'features_label' => 'Platform Modules',
            'feat_dashboard_title' => 'Business Dashboard',
            'feat_dashboard_desc' => 'See your KPIs at a glance — total clients, active projects, quotes sent, monthly revenue, and a real-time activity feed.',
            'feat_clients_title' => 'Client Management',
            'feat_clients_desc' => 'Store all client information in one place. Track active vs. inactive clients and add new ones in seconds.',
            'feat_machines_title' => 'Machine Management',
            'feat_machines_desc' => 'Add your equipment, track usage hours, set hourly rates, and schedule maintenance to keep machines running.',
            'feat_materials_title' => 'Material Inventory',
            'feat_materials_desc' => 'Manage your material stock, get low-stock alerts, assign materials to machines, and track total inventory value.',
            'feat_projects_title' => 'Project Management',
            'feat_projects_desc' => 'Create quotes that become projects. Track stage from Quoted to In Progress to Delivered with full payment history.',
            'feat_finance_title' => 'Finance & Accounting',
            'feat_finance_desc' => 'Monitor costs to pay and accounts receivable, track total profit, projected profit, and visualize revenue with interactive charts.',
            'feat_calendar_title' => 'Calendar & Scheduling',
            'feat_calendar_desc' => 'Schedule project deliveries, track events, and sync with Gmail to keep your workflow organized.',
            'feat_profile_title' => 'Profile & Settings',
            'feat_profile_desc' => 'Set your currency, timezone, rates, markup, and tax. Add your company logo for branded PDF quotes.',
            // Feature showcases
            'showcase_clients_badge' => 'Active Client Tracking',
            'showcase_clients_title' => 'Know Your Customers Inside Out',
            'showcase_clients_desc' => 'MakerBud\'s Client Management module keeps all your contact information, project history, and status in one organized view.',
            'showcase_clients_b1' => 'Add, edit, and deactivate clients with one click',
            'showcase_clients_b2' => 'Search and filter by status (Active / Inactive)',
            'showcase_clients_b3' => 'Track new clients added each month',
            'showcase_projects_badge' => 'Full Project Lifecycle',
            'showcase_projects_title' => 'From Quote to Delivery — Tracked Every Step',
            'showcase_projects_desc' => 'Every project moves through a clear 5-stage pipeline. MakerBud automatically tracks payments, remaining balance, and stage transitions.',
            'showcase_projects_b1' => 'Stages: Quoted, Generated, In Progress, Sent, Delivered',
            'showcase_projects_b2' => 'Real-time amount paid vs. remaining balance',
            'showcase_projects_b3' => 'Auto-generated financial records at key stages',
            'showcase_finance_badge' => 'Real-Time Financials',
            'showcase_finance_title' => 'Full Financial Visibility for Your Business',
            'showcase_finance_desc' => 'The Finance module gives you a complete picture of your business health — from individual invoices to overall profitability.',
            'showcase_finance_b1' => 'Track costs to pay and accounts receivable',
            'showcase_finance_b2' => 'Revenue overview and expense breakdown charts',
            'showcase_finance_b3' => 'Projected profit calculated automatically',
            // Workflow steps - Improved How MakerBud Works
            'workflow_label' => 'How MakerBud Works',
            'workflow_title' => 'From Cost Calculation to Professional Quote',
            'workflow_desc' => 'Stop guessing and start quoting with confidence. Three steps to accurate project pricing.',
            'step1_title' => 'Set Your Real Costs',
            'step1_desc' => 'Add machines, hourly rates, materials, consumables, labor, and business settings so pricing is based on reality.',
            'step2_title' => 'Build Accurate Quotes',
            'step2_desc' => 'Calculate project costs with markup, shipping, discounts, and additional costs included correctly every time.',
            'step3_title' => 'Send and Track',
            'step3_desc' => 'Generate professional PDF quotes, manage clients and projects, and track income, expenses, and profit.',
            
            // Before/After Pain Section
            'pain_section_label' => 'Why Makers Struggle with Pricing',
            'pain_section_title' => 'Stop Losing Profit to Guesswork',
            'pain_before_title' => 'Before MakerBud',
            'pain_before_1' => 'Prices calculated manually in spreadsheets (or guessed)',
            'pain_before_2' => 'Machine time underestimated or forgotten',
            'pain_before_3' => 'Material waste and setup time ignored',
            'pain_before_4' => 'Quotes look informal (email/text)',
            'pain_before_5' => 'Profit per project is unclear',
            'pain_after_title' => 'With MakerBud',
            'pain_after_1' => 'Costs calculated consistently from your real rates',
            'pain_after_2' => 'Machine time, materials, labor, markup, shipping, and discounts included',
            'pain_after_3' => 'Professional PDF quotes your clients respect',
            'pain_after_4' => 'Clients and projects stay organized in one place',
            'pain_after_5' => 'You see if the job is actually profitable before quoting',
            
            // PDF Quote Section
            'pdf_section_label' => 'Professional Output',
            'pdf_section_title' => 'Send Quotes That Look Professional',
            'pdf_section_desc' => 'Turn real project costs into clean PDF quotes your customers can understand. Include your business details, project information, pricing summary, shipping, discounts, and final total without rebuilding everything manually.',
            'pdf_section_cta' => 'Create Your First Quote',
            
            // Trust/Founder Section
            'trust_founder_label' => 'Our Story',
            'trust_founder_title' => 'Built by a Maker, for Makers',
            'trust_founder_desc' => 'MakerBud is actively improved with feedback from real makers and small fabrication businesses. Early users help shape the quoting, project management, and financial tools that matter most.',
            'trust_founder_cta' => 'Join Early Users',
            // Pricing section
            'pricing_label' => 'Simple Pricing',
            'pricing_note' => 'No credit card required for the free Premium trial. Basic, Premium, and Professional plans include a 30-day free trial with a credit card.',
            // Testimonials
            'testimonials_label' => 'Loved by Makers',
            'testimonials_title' => 'What Our Users Say',
            'testimonial1_text' => 'MakerBud completely changed how I run my 3D printing business. I can quote jobs in minutes and track everything from one place.',
            'testimonial1_name' => 'Jorge R.',
            'testimonial1_role' => '3D Print Shop Owner',
            'testimonial2_text' => 'The finance module alone saved me hours every week. I always know exactly what I\'m owed and what I\'ve already been paid.',
            'testimonial2_name' => 'Maria C.',
            'testimonial2_role' => 'Laser Cutter Studio',
            'testimonial3_text' => 'Finally a tool built for makers, not enterprise companies. The bilingual support is a huge plus for my team.',
            'testimonial3_name' => 'Alejandro L.',
            'testimonial3_role' => 'CNC Workshop Owner',
            // FAQ
            'faq_label' => 'FAQ',
            'faq_title' => 'Frequently Asked Questions',
            'faq1_q' => 'What types of businesses is MakerBud designed for?',
            'faq1_a' => 'MakerBud is built for small to medium manufacturing businesses — 3D printing studios, laser cutting shops, CNC workshops, woodworking, jewelry making, and any maker or fabrication business that needs to manage clients, quote jobs, and track finances.',
            'faq2_q' => 'Can I use MakerBud in Spanish?',
            'faq2_a' => 'Yes. MakerBud is fully bilingual — you can switch between English and Spanish at any time, and all navigation, forms, and content are translated.',
            'faq3_q' => 'How does project quoting work?',
            'faq3_a' => 'You create a project and add your materials and machine hours. MakerBud automatically calculates the cost based on your set rates, markup, and tax settings, then generates a PDF quote you can send to clients.',
            'faq4_q' => 'What happens when I exceed my machine limit?',
            'faq4_a' => 'Free and Basic plans have machine limits. When you need more, upgrade to Premium (up to 3 machines) or Professional (unlimited) at any time from the membership page.',
            'faq5_q' => 'Is my data secure in the cloud?',
            'faq5_a' => 'Yes. All your business data is stored securely in the cloud. You can access it from any device, anywhere, and your data is protected with account-scoped access.',
            // CTA v2
            'cta_title' => 'Ready to Stop Guessing What to Charge?',
            'cta_desc' => 'Start your free trial today. Calculate real costs, send professional quotes, and track projects from quote to delivery — no credit card required for the trial.',
            'learn_more_btn' => 'Learn More',
            // Footer v2
            'footer_tagline' => 'Quoting and business management software built for makers — calculate real costs, send professional quotes, and track projects from quote to delivery.',
            'footer_col_product' => 'Product',
            'footer_col_support' => 'Support',
            'footer_col_legal' => 'Legal',
            'footer_my_account' => 'My Account',
            'footer_copyright_suffix' => 'All rights reserved.',
            // Contact page
            'contact_title' => 'Get in Touch',
            'contact_subtitle' => 'Have a question or want to know if MakerBud is right for you? We\'d love to hear from you.',
            'contact_name' => 'Your Name',
            'contact_email_field' => 'Email Address',
            'contact_subject' => 'Subject',
            'contact_message' => 'Message',
            'contact_send' => 'Send Message',
            'contact_info_title' => 'Contact Information',
            'contact_response_time' => 'Response Time',
            'contact_response_value' => 'Within 24 hours',
            // Help Videos page
            'help_title' => 'Help Videos',
            'help_subtitle' => 'Learn how to use every feature of MakerBud with our step-by-step video guides.',
            'help_getting_started' => 'Getting Started',
            'help_dashboard_video' => 'Dashboard Overview',
            'help_clients_video' => 'Managing Clients',
            'help_machines_video' => 'Setting Up Machines',
            'help_materials_video' => 'Managing Materials',
            'help_creating_projects_video' => 'Creating Projects',
            'help_templates_video' => 'Template Management',
            'help_managing_projects_video' => 'Managing Projects',
            'help_finance_video' => 'Finance & Accounting',
            'help_calendar_video' => 'Calendar & Scheduling',
            'help_profile_video' => 'Profile & Settings',
            'watch_video' => 'Watch Video',
            'video_coming_soon' => 'Video coming soon',
            'video_quality_label' => 'Quality:',
            // Features page
            'features_page_title' => 'All Features',
            'features_page_subtitle' => 'Everything you need to run a successful maker business, built into one platform.',
            // Membership pages
            'membership_account_title' => 'My Membership',
            'membership_billing_title' => 'Billing Information',
            'membership_cancel_title' => 'Cancel Membership',
            'membership_checkout_title' => 'Complete Your Order',
            'membership_confirmation_title' => 'Order Confirmed',
            'membership_invoice_title' => 'Invoice',
            'membership_levels_title' => 'Choose Your Plan',
            'profile_page_title' => 'Your Profile',
            'dashboard_page_title' => 'Go to Dashboard',
        ),
        'es' => array(
            // Hero Section - Pain-focused messaging
            'hero_eyebrow' => 'Cotizaciones y Gestión de Negocio para Makers',
            'hero_title' => 'Dejá de adivinar cuánto cobrar por tus proyectos personalizados',
            'hero_subtitle' => 'Calculá costos reales, creá cotizaciones PDF profesionales, manejá clientes y controlá tus ganancias—todo en una plataforma simple.',
            'hero_description' => 'MakerBud ayuda a negocios de impresión 3D, CNC, corte láser y makers a calcular costos reales, generar cotizaciones PDF profesionales, gestionar clientes y hacer seguimiento a sus ganancias.',
            'hero_audience' => 'Ideal para servicios de impresión 3D, talleres CNC, negocios de corte láser, carpinteros, joyeros y fabricantes de productos personalizados.',
            'cta_button' => 'Probar MakerBud Gratis',
            'cta_secondary' => 'Ver Cómo Funciona',
            'lang_toggle' => 'EN',

            // Navegación
            'nav_home' => 'Inicio',
            'nav_features' => 'Funciones',
            'nav_pricing' => 'Precios',
            'nav_help' => 'Videos de Ayuda',
            'nav_contact' => 'Contacto',
            'nav_dashboard' => 'Dashboard',
            'nav_app' => 'Ir a Makerbud',
            'nav_login' => 'Iniciar Sesión',
            'nav_signup' => 'Registrarse',
            'nav_logout' => 'Cerrar Sesión',
            
            // Features
            'why_makerbud' => '¿Por qué MakerBud?',
            'why_makerbud_desc' => 'MakerBud está diseñado específicamente para negocios maker — no es un CRM genérico ni una hoja de cálculo. Calculá cotizaciones basadas en tus tarifas reales de máquina, costos de materiales y mano de obra, y rastreá proyectos desde la cotización hasta la entrega.',
            
            'make_it_your_own' => '¡Hazlo tuyo!',
            'make_it_your_own_desc' => 'La personalización está en el núcleo de MakerBud, permitiéndote adaptar el software a tus necesidades únicas. Desde idioma, moneda, tarifa de mano de obra y prefijo de número de pedido, personaliza MakerBud para alinearlo con la identidad de tu empresa.',
            
            'quote_creations' => 'Cotiza tus Creaciones',
            'quote_creations_desc' => 'Con Makerbud, generar cotizaciones precisas nunca ha sido tan fácil. Simplemente ingresa los detalles de tu proyecto, incluyendo materiales, dimensiones, tiempos, y deja que nuestro algoritmo inteligente haga el resto.',
            
            'track_accounts' => 'Rastrea Costos por Pagar y Cuentas por Cobrar',
            'track_accounts_desc' => 'Toma el control de tu gestión financiera con Makerbud. Despídete del estrés de rastrear costos por pagar y cuentas por cobrar, y saluda al control financiero sin esfuerzo.',
            
            'track_progress' => 'Rastrea el progreso de tu proyecto',
            'track_progress_desc' => 'Toma el control total de tus proyectos con la plataforma todo en uno de Makerbud. Rastrea el progreso, costos, pagos y fechas de entrega sin esfuerzo con actualizaciones en tiempo real.',
            
            'cloud_based' => 'Basado en la Nube',
            'cloud_based_desc' => 'Accede a tu información en cualquier momento, desde cualquier lugar con la plataforma basada en la nube de Makerbud. Todos los datos de tu proyecto están al alcance de tu mano en cualquier dispositivo.',
            
            // Pricing
            'pricing_title' => 'Elige tu Plan',
            'pricing_subtitle' => 'Elige el plan perfecto para tu negocio',
            'pricing_free' => 'Gratis',
            'pricing_starter' => 'Inicial',
            'pricing_growth' => 'Crecimiento',
            'pricing_premium' => 'Premium',
            'pricing_per_month' => '/mes',
            'pricing_free_forever' => 'Prueba gratis por 30 días',
            'pricing_get_started' => 'Comenzar Gratis',
            'pricing_order_now' => '¡Ordenar Ahora!',
            'pricing_most_popular' => 'Más Popular',

            'hero_kpi_quotes' => 'Cotización con costos reales',
            'hero_kpi_uptime' => 'Exportación de cotizaciones PDF',
            'hero_kpi_plans' => 'Prueba gratuita disponible',

            // Free Plan
            'free_plan_title' => 'Plan Gratis',
            'free_plan_price' => '$0.00',
            'free_plan_feature_1' => 'Gestiona hasta 3 máquinas sin problemas',
            'free_plan_feature_2' => 'Funciones mejoradas como Plantillas de Proyectos',
            'free_plan_feature_3' => 'Soporte prioritario y asistencia personalizada',
            'free_plan_feature_4' => '¡No se requiere tarjeta de crédito!',
            
            // Starter Plan
            'starter_plan_title' => 'Plan Inicial',
            'starter_plan_price' => '$20.0/mes',
            'starter_plan_feature_1' => 'Ideal para startups y operaciones a pequeña escala',
            'starter_plan_feature_2' => 'Gestiona 1 máquina eficientemente',
            'starter_plan_feature_3' => 'Acceso a funciones esenciales para cotizar',
            'starter_plan_feature_4' => '¡Prueba gratuita de 30 días incluida!',
            
            // Growth Plan
            'growth_plan_title' => 'Plan de Crecimiento',
            'growth_plan_price' => '$30.0/mes',
            'growth_plan_feature_1' => 'Perfecto para hacer crecer tu negocio',
            'growth_plan_feature_2' => 'Gestiona hasta 3 máquinas sin problemas',
            'growth_plan_feature_3' => 'Funciones y funcionalidades mejoradas',
            'growth_plan_feature_4' => 'Acceso a MakerBud Web (¡Próximamente!)',
            'growth_plan_feature_5' => '¡Prueba gratuita de 30 días incluida!',
            
            // Premium Plan
            'premium_plan_title' => 'Plan Premium',
            'premium_plan_price' => '$45.0/mes',
            'premium_plan_feature_1' => 'El plan definitivo para empresas establecidas',
            'premium_plan_feature_2' => 'Todas las funciones del Plan Premium',
            'premium_plan_feature_3' => 'Gestión ilimitada de máquinas',
            'premium_plan_feature_4' => 'Funciones avanzadas para cotización precisa',
            'premium_plan_feature_5' => 'Gestiona empleados (¡Próximamente!)',

            // Display Plan Labels
            'plan_free_name' => 'Prueba Premium Gratis',
            'plan_basic_name' => 'Básico',
            'plan_premium_name' => 'Premium',
            'plan_professional_name' => 'Profesional',

            'plan_free_desc_1' => 'Perfecto si es tu primera vez probando MakerBud',
            'plan_free_desc_2' => 'Gestiona hasta 3 máquinas sin problemas',
            'plan_free_desc_3' => 'No se requiere tarjeta de crédito',

            'plan_basic_desc_1' => 'Ideal para startups y operaciones pequeñas',
            'plan_basic_desc_2' => 'Gestiona 1 máquina eficientemente',
            'plan_basic_desc_3' => 'Herramientas esenciales de cotización y costos',

            'plan_premium_desc_1' => 'Perfecto para hacer crecer tu negocio',
            'plan_premium_desc_2' => 'Gestiona hasta 3 máquinas sin problemas',
            'plan_premium_desc_3' => 'Plantillas y flujos de trabajo avanzados',

            'plan_professional_desc_1' => 'El plan definitivo para empresas establecidas',
            'plan_professional_desc_2' => 'Gestión ilimitada de máquinas',
            'plan_professional_desc_3' => 'Control avanzado de cotizaciones y finanzas',

            // CTA Section
            'not_sure_title' => '¿No estás seguro si MakerBud es para ti?',
            'not_sure_desc' => '¡Cuéntanos un poco sobre tus proyectos, y podemos decirte si y cómo MakerBud sería una buena opción para ti!',
            'contact_us' => 'Contáctanos',

            // Footer
            'footer_copyright' => '(c) 2025 MakerBud. Todos los derechos reservados.',
            'help_center' => 'Centro de Ayuda',
            'privacy_policy' => 'Política de Privacidad',
            'terms_of_service' => 'Términos del Servicio',

            // Generic Pages
            'page_default_subtitle' => 'Todo lo que necesitas para gestionar tu negocio maker de forma eficiente.',
            'read_more' => 'Leer más',
            'no_posts_found' => 'No se encontraron publicaciones',
            'no_posts_message' => 'Lo sentimos, ninguna publicación coincide con tus criterios.',
            'page_not_found' => 'Página no encontrada',
            'page_not_found_message' => 'Lo sentimos, la página que buscas no existe o fue movida.',
            'back_home' => 'Volver al inicio',
            
            // Navigation
            'nav_home' => 'Inicio',
            'nav_features' => 'Características',
            'nav_pricing' => 'Precios',
            'nav_help' => 'Videos de Ayuda',
            'nav_contact' => 'Contacto',
            'nav_login' => 'Iniciar Sesión',
            'nav_signup' => 'Comenzar',
            'nav_dashboard' => 'Ir a la App',
            'login_title' => 'Acceso a MakerBud',
            'login_subtitle' => 'Accedé a tus cotizaciones, proyectos, clientes, máquinas y finanzas.',
            // Hero v2
            'hero_eyebrow' => 'Cotización y Gestión para Makers',
            'cta_learn_more' => 'Ver Todas las Funciones',
            'badge_clients' => 'Nuevos Clientes',
            'badge_this_month' => 'este mes',
            'badge_clients_sub' => 'Agregá en segundos',
            'badge_revenue' => 'Ingresos Mensuales',
            'badge_revenue_sub' => 'Seguimiento en tiempo real',
            // Trust bar
            'trust_cloud' => 'En la nube, acceso desde cualquier lugar',
            'trust_bilingual' => 'Inglés y Español',
            'trust_secure' => 'Seguro y confiable',
            'trust_mobile' => 'Compatible con móviles',
            'trust_pdf' => 'Generación de cotizaciones PDF',
            // Feature overview cards
            'features_label' => 'Módulos de la Plataforma',
            'feat_dashboard_title' => 'Panel de Control',
            'feat_dashboard_desc' => 'Ve tus KPIs de un vistazo — total de clientes, proyectos activos, cotizaciones enviadas, ingresos mensuales y actividad en tiempo real.',
            'feat_clients_title' => 'Gestión de Clientes',
            'feat_clients_desc' => 'Guarda toda la información de clientes en un solo lugar. Rastrea activos vs. inactivos y agrega nuevos en segundos.',
            'feat_machines_title' => 'Gestión de Máquinas',
            'feat_machines_desc' => 'Agrega tu equipo, rastrea horas de uso, establece tarifas y programa mantenimientos para mantener las máquinas funcionando.',
            'feat_materials_title' => 'Inventario de Materiales',
            'feat_materials_desc' => 'Gestiona tu stock, recibe alertas de stock bajo, asigna materiales a máquinas y rastrea el valor total del inventario.',
            'feat_projects_title' => 'Gestión de Proyectos',
            'feat_projects_desc' => 'Crea cotizaciones que se convierten en proyectos. Rastrea etapas de Cotizado a Entregado con historial completo de pagos.',
            'feat_finance_title' => 'Finanzas y Contabilidad',
            'feat_finance_desc' => 'Monitorea costos por pagar y cuentas por cobrar, rastrea beneficio total, proyectado y visualiza ingresos con gráficos interactivos.',
            'feat_calendar_title' => 'Calendario y Programación',
            'feat_calendar_desc' => 'Programa entregas, rastrea eventos y sincroniza con Gmail para mantener tu flujo de trabajo organizado.',
            'feat_profile_title' => 'Perfil y Configuración',
            'feat_profile_desc' => 'Configura moneda, zona horaria, tarifas, margen e impuestos. Agrega tu logo para cotizaciones PDF con marca.',
            // Feature showcases
            'showcase_clients_badge' => 'Seguimiento de Clientes Activos',
            'showcase_clients_title' => 'Conoce a Tus Clientes a Fondo',
            'showcase_clients_desc' => 'El módulo de Gestión de Clientes mantiene toda tu información de contacto, historial de proyectos y estado en una vista organizada.',
            'showcase_clients_b1' => 'Agrega, edita y desactiva clientes con un clic',
            'showcase_clients_b2' => 'Busca y filtra por estado (Activo / Inactivo)',
            'showcase_clients_b3' => 'Rastrea los nuevos clientes añadidos cada mes',
            'showcase_projects_badge' => 'Ciclo Completo del Proyecto',
            'showcase_projects_title' => 'De la Cotización a la Entrega — Rastreado en Cada Paso',
            'showcase_projects_desc' => 'Cada proyecto avanza a través de un pipeline claro de 5 etapas. MakerBud rastrea automáticamente pagos, saldo pendiente y transiciones.',
            'showcase_projects_b1' => 'Etapas: Cotizado, Generado, En Progreso, Enviado, Entregado',
            'showcase_projects_b2' => 'Monto pagado vs. saldo pendiente en tiempo real',
            'showcase_projects_b3' => 'Registros financieros generados automáticamente',
            'showcase_finance_badge' => 'Financieros en Tiempo Real',
            'showcase_finance_title' => 'Visibilidad Financiera Total para Tu Negocio',
            'showcase_finance_desc' => 'El módulo de Finanzas te da un panorama completo de la salud de tu negocio — desde facturas individuales hasta la rentabilidad general.',
            'showcase_finance_b1' => 'Rastrea costos por pagar y cuentas por cobrar',
            'showcase_finance_b2' => 'Gráficos de resumen de ingresos y desglose de gastos',
            'showcase_finance_b3' => 'Beneficio proyectado calculado automáticamente',
            // Workflow steps
            'workflow_label' => 'Cómo Funciona',
            'workflow_title' => 'De los Costos Reales a la Cotización Profesional',
            'workflow_desc' => 'Dejá de adivinar y empezá a cotizar con confianza. Tres pasos para un precio de proyecto preciso.',
            'step1_title' => 'Configurá Tus Costos Reales',
            'step1_desc' => 'Agregá máquinas, tarifas horarias, materiales, consumibles, mano de obra y configuraciones de negocio para que los precios se basen en la realidad.',
            'step2_title' => 'Creá Cotizaciones Precisas',
            'step2_desc' => 'Calculá costos de proyecto con margen, envío, descuentos y costos adicionales incluidos correctamente cada vez.',
            'step3_title' => 'Enviá y Rastreá',
            'step3_desc' => 'Generá cotizaciones PDF profesionales, gestioná clientes y proyectos, y rastreá ingresos, gastos y ganancias.',
            'step4_title' => 'Rastrea, Factura y Crece',
            'step4_desc' => 'Monitorea finanzas, envía cotizaciones, rastrea pagos y crece tu negocio maker con visibilidad total.',
            // Pricing section
            'pricing_label' => 'Precios Simples',
            'pricing_note' => 'No se requiere tarjeta de crédito para la prueba Premium gratuita. Los planes Básico, Premium y Profesional incluyen una prueba gratuita de 30 días con tarjeta de crédito.',
            // Testimonials
            'testimonials_label' => 'Amado por Creadores',
            'testimonials_title' => 'Lo Que Dicen Nuestros Usuarios',
            'testimonial1_text' => 'MakerBud cambió completamente cómo gestiono mi negocio de impresión 3D. Puedo cotizar trabajos en minutos y rastrear todo desde un solo lugar.',
            'testimonial1_name' => 'Jorge R.',
            'testimonial1_role' => 'Dueño de Tienda 3D',
            'testimonial2_text' => 'El módulo de finanzas solo me ahorró horas cada semana. Siempre sé exactamente qué me deben y qué ya me pagaron.',
            'testimonial2_name' => 'María C.',
            'testimonial2_role' => 'Estudio de Corte Láser',
            'testimonial3_text' => 'Por fin una herramienta hecha para creadores, no para empresas grandes. El soporte bilingüe es un gran plus para mi equipo.',
            'testimonial3_name' => 'Alejandro L.',
            'testimonial3_role' => 'Taller CNC',
            // FAQ
            'faq_label' => 'Preguntas Frecuentes',
            'faq_title' => 'Preguntas Frecuentes',
            'faq1_q' => '¿Para qué tipos de negocios está diseñado MakerBud?',
            'faq1_a' => 'MakerBud está construido para pequeñas y medianas empresas de fabricación — impresión 3D, corte láser, talleres CNC, carpintería, joyería y cualquier negocio maker que necesite gestionar clientes, cotizar trabajos y rastrear finanzas.',
            'faq2_q' => '¿Puedo usar MakerBud en español?',
            'faq2_a' => 'Sí. MakerBud es completamente bilingüe — puedes cambiar entre inglés y español en cualquier momento, y toda la navegación, formularios y contenido están traducidos.',
            'faq3_q' => '¿Cómo funciona la cotización de proyectos?',
            'faq3_a' => 'Creas un proyecto y agregas materiales y horas de máquina. MakerBud calcula el costo automáticamente según tus tarifas, margen e impuestos, y genera una cotización PDF para enviar a clientes.',
            'faq4_q' => '¿Qué pasa cuando supero mi límite de máquinas?',
            'faq4_a' => 'Los planes Gratis y Básico tienen límites. Cuando necesites más, actualiza a Premium (hasta 3 máquinas) o Profesional (ilimitadas) desde la página de membresía.',
            'faq5_q' => '¿Están seguros mis datos en la nube?',
            'faq5_a' => 'Sí. Todos los datos de tu negocio se almacenan de forma segura en la nube. Podés acceder desde cualquier dispositivo, en cualquier lugar, y tus datos están protegidos con acceso por cuenta.',
            // CTA v2
            'cta_title' => '¿Listo para dejar de adivinar cuánto cobrar?',
            'cta_desc' => 'Comenzá tu prueba gratuita hoy. Calculá costos reales, enviá cotizaciones profesionales y rastreá proyectos desde la cotización hasta la entrega — sin tarjeta de crédito para la prueba.',
            'learn_more_btn' => 'Saber Más',
            // Footer v2
            'footer_tagline' => 'Software de cotización y gestión para makers — calculá costos reales, enviá cotizaciones profesionales y rastreá proyectos desde la cotización hasta la entrega.',
            'footer_col_product' => 'Producto',
            'footer_col_support' => 'Soporte',
            'footer_col_legal' => 'Legal',
            'footer_my_account' => 'Mi Cuenta',
            'footer_copyright_suffix' => 'Todos los derechos reservados.',
            // Contact page
            'contact_title' => 'Contáctanos',
            'contact_subtitle' => '¿Tienes alguna pregunta o quieres saber si MakerBud es adecuado para ti? Nos encantaría saber de ti.',
            'contact_name' => 'Tu Nombre',
            'contact_email_field' => 'Correo Electrónico',
            'contact_subject' => 'Asunto',
            'contact_message' => 'Mensaje',
            'contact_send' => 'Enviar Mensaje',
            'contact_info_title' => 'Información de Contacto',
            'contact_response_time' => 'Tiempo de Respuesta',
            'contact_response_value' => 'Dentro de 24 horas',
            // Help Videos page
            'help_title' => 'Videos de Ayuda',
            'help_subtitle' => 'Aprende a usar cada función de MakerBud con nuestras guías de video paso a paso.',
            'help_getting_started' => 'Primeros Pasos',
            'help_dashboard_video' => 'Descripción General del Panel',
            'help_clients_video' => 'Gestión de Clientes',
            'help_machines_video' => 'Configuración de Máquinas',
            'help_materials_video' => 'Gestión de Materiales',
            'help_templates_video' => 'Gestión de Plantillas',
            'help_creating_projects_video' => 'Creación de Proyectos',
            'help_managing_projects_video' => 'Gestión de Proyectos',
            'help_finance_video' => 'Finanzas y Contabilidad',
            'help_calendar_video' => 'Calendario y Programación',
            'help_profile_video' => 'Perfil y Configuración',
            'watch_video' => 'Ver video',
            'video_coming_soon' => 'Video próximamente',
            'video_quality_label' => 'Calidad:',
            // Features page
            'features_page_title' => 'Todas las Funciones',
            'features_page_subtitle' => 'Todo lo que necesitas para gestionar un negocio maker exitoso, integrado en una sola plataforma.',
            // Membership pages
            'membership_account_title' => 'Mi Membresía',
            'membership_billing_title' => 'Información de Facturación',
            'membership_cancel_title' => 'Cancelar Membresía',
            'membership_checkout_title' => 'Completa Tu Pedido',
            'membership_confirmation_title' => 'Pedido Confirmado',
            'membership_invoice_title' => 'Factura',
            'membership_levels_title' => 'Elige Tu Plan',
            'profile_page_title' => 'Tu Perfil',
            'dashboard_page_title' => 'Ir al Panel',
            
            // Before/After Pain Section
            'pain_section_label' => 'Por qué los makers luchan con los precios',
            'pain_section_title' => 'Dejá de perder ganancia por calcular "a ojo"',
            'pain_before_title' => 'Antes de MakerBud',
            'pain_before_1' => 'Los precios se calculan manualmente en hojas de cálculo (o se adivinan)',
            'pain_before_2' => 'El tiempo de máquina se subestima u olvida',
            'pain_before_3' => 'El desperdicio de material y tiempo de preparación se ignoran',
            'pain_before_4' => 'Las cotizaciones se ven informales (email/texto)',
            'pain_before_5' => 'La ganancia por proyecto no queda clara',
            'pain_after_title' => 'Con MakerBud',
            'pain_after_1' => 'Los costos se calculan consistentemente desde tus tarifas reales',
            'pain_after_2' => 'Se incluyen tiempo de máquina, materiales, mano de obra, margen, envío y descuentos',
            'pain_after_3' => 'Cotizaciones PDF profesionales que tus clientes respetan',
            'pain_after_4' => 'Clientes y proyectos se mantienen organizados en un solo lugar',
            'pain_after_5' => 'Podés ver si el trabajo realmente deja ganancia antes de cotizar',
            
            // PDF Quote Section
            'pdf_section_label' => 'Resultado profesional',
            'pdf_section_title' => 'Enviá cotizaciones que se vean profesionales',
            'pdf_section_desc' => 'Convertí los costos reales de tus proyectos en cotizaciones PDF claras para tus clientes. Incluí datos del negocio, información del proyecto, resumen de precios, envío, descuentos y total final sin reconstruir todo manualmente.',
            'pdf_section_cta' => 'Crear mi primera cotización',
            
            // Trust/Founder Section
            'trust_founder_label' => 'Nuestra historia',
            'trust_founder_title' => 'Creado por un maker, para makers',
            'trust_founder_desc' => 'MakerBud se mejora continuamente con retroalimentación de makers y pequeños negocios de fabricación. Los usuarios iniciales ayudan a definir las herramientas de cotización, gestión de proyectos y finanzas que más importan.',
            'trust_founder_cta' => 'Unite a usuarios iniciales',
        )
    );
    
    return $translations[$lang] ?? $translations['en'];
}

/**
 * Get all translations (nested array for JS)
 */
function makerbud_get_all_translations() {
    return array(
        'en' => array(
            // Hero Section - Pain-focused messaging
            'hero_eyebrow' => 'Quoting & Business Management for Makers',
            'hero_title' => 'Stop Guessing What to Charge for Custom Maker Projects',
            'hero_subtitle' => 'Calculate real costs, generate professional PDF quotes, manage clients, and track profit—all in one simple platform.',
            'hero_description' => 'MakerBud helps 3D printing services, CNC shops, laser cutters, and makers calculate real project costs, generate professional PDF quotes, manage clients, and track profitability.',
            'hero_audience' => 'Built for 3D printing services, CNC shops, laser cutting businesses, woodworkers, jewelry makers, and custom fabricators.',
            'cta_button' => 'Try MakerBud Free',
            'cta_secondary' => 'See How It Works',
            'lang_toggle' => 'ES',
            
            // Features
            'why_makerbud' => 'Why MakerBud?',
            'why_makerbud_desc' => 'MakerBud is built specifically for maker businesses — not generic CRMs or spreadsheets. Calculate quotes from your real machine rates, material costs, and labor, then track projects from quote to delivery.',
            
            'make_it_your_own' => 'Make it your Own!',
            'make_it_your_own_desc' => 'Customization is at the core of MakerBud, allowing you to tailor the software to fit your unique needs. From language, currency, labor rate and order number prefix, personalize MakerBud to align with your company\'s identity.',
            
            'quote_creations' => 'Quote your Creations',
            'quote_creations_desc' => 'With Makerbud, generating accurate quotes has never been easier. Simply input your project details, including materials, dimensions, times, and let our intelligent algorithm do the rest.',
            
            'project_management' => 'Project Management',
            'project_management_desc' => 'Keep your projects on track with Makerbud\'s intuitive project management tools. Track progress, manage tasks, and ensure timely delivery of your creations.',
            
            'financial_tracking' => 'Financial Tracking',
            'financial_tracking_desc' => 'Stay on top of your finances with Makerbud\'s comprehensive financial tracking. Monitor expenses, revenue, and profit margins to make informed business decisions.',
            
            'quote_tracking' => 'Quote Tracking',
            'quote_tracking_desc' => 'Track your quotes from creation to conversion. Monitor status, follow up with clients, and close deals faster with Makerbud\'s quote tracking system.',
            
            // Pricing
            'pricing_title' => 'Simple, Transparent Pricing',
            'pricing_subtitle' => 'Choose the plan that fits your business needs',
            
            'plan_basic_name' => 'Basic',
            'plan_basic_desc_1' => 'Up to 5 projects',
            'plan_basic_desc_2' => 'Basic reporting',
            'plan_basic_desc_3' => 'Email support',
            
            'plan_premium_name' => 'Premium',
            'plan_premium_desc_1' => 'Unlimited projects',
            'plan_premium_desc_2' => 'Advanced analytics',
            'plan_premium_desc_3' => 'Priority support',
            
            'plan_professional_name' => 'Professional',
            'plan_professional_desc_1' => 'Everything in Premium',
            'plan_professional_desc_2' => 'Custom integrations',
            'plan_professional_desc_3' => 'Dedicated account manager',
            
            'pricing_per_month' => 'per month',
            'pricing_free_forever' => '30 day free trial',
            'pricing_most_popular' => 'Most Popular',
            'pricing_order_now' => 'Order Now',
            'pricing_get_started' => 'Get Started',
            
            // Workflow Steps
            'workflow_title' => 'How It Works',
            'workflow_step1_title' => 'Create Your Account',
            'workflow_step1_desc' => 'Sign up and set up your profile in minutes',
            'workflow_step2_title' => 'Add Your Projects',
            'workflow_step2_desc' => 'Import or create your project details',
            'workflow_step3_title' => 'Generate Quotes',
            'workflow_step3_desc' => 'Create professional quotes automatically',
            'workflow_step4_title' => 'Track & Manage',
            'workflow_step4_desc' => 'Monitor progress and financials in real-time',
            
            // Testimonials
            'testimonials_title' => 'What Our Users Say',
            'testimonial1_text' => 'MakerBud has transformed how I manage my woodworking business. The quote generation alone saves me hours every week.',
            'testimonial1_name' => 'John Smith',
            'testimonial1_role' => 'Woodworking Business Owner',
            'testimonial2_text' => 'The financial tracking feature is a game-changer. I finally have clarity on my profit margins and can make better decisions.',
            'testimonial2_name' => 'Sarah Johnson',
            'testimonial2_role' => 'Metal Fabricator',
            'testimonial3_text' => 'Simple, powerful, and exactly what I needed. The project management tools help me deliver on time, every time.',
            'testimonial3_name' => 'Mike Davis',
            'testimonial3_role' => '3D Printing Studio',
            
            // FAQ
            'faq_title' => 'Frequently Asked Questions',
            'faq1_q' => 'What is MakerBud?',
            'faq1_a' => 'MakerBud is a comprehensive project administration software designed specifically for makers, helping them manage projects, generate quotes, track finances, and streamline business operations.',
            'faq2_q' => 'How do I get started?',
            'faq2_a' => 'Simply sign up for an account, complete your profile setup, and start adding your projects. Our intuitive interface makes it easy to get started in minutes.',
            'faq3_q' => 'Can I cancel my subscription?',
            'faq3_a' => 'Yes, you can cancel your subscription at any time. There are no long-term contracts or cancellation fees.',
            'faq4_q' => 'Is my data secure?',
            'faq4_a' => 'Absolutely. We use industry-standard encryption and security measures to protect your data. Your information is stored securely and backed up regularly.',
            
            // CTA
            'cta_title' => 'Ready to Transform Your Business?',
            'cta_subtitle' => 'Join thousands of makers who trust MakerBud to manage their business',
            'cta_button' => 'Get Started Free',
            
            // Footer
            'footer_tagline' => 'Empowering makers to build their business with confidence',
            'footer_col_product' => 'Product',
            'footer_col_support' => 'Support',
            'footer_col_legal' => 'Legal',
            'footer_copyright_suffix' => 'All rights reserved.',
            'footer_my_account' => 'My Account',
            'terms_of_service' => 'Terms of Service',
            'privacy_policy' => 'Privacy Policy',
            'help_center' => 'Help Center',
            
            // Navigation
            'nav_home' => 'Home',
            'nav_features' => 'Features',
            'nav_pricing' => 'Pricing',
            'nav_help' => 'Help Videos',
            'nav_contact' => 'Contact',
            'nav_login' => 'Log In',
            'nav_signup' => 'Sign Up',
            'nav_dashboard' => 'Dashboard',
            'login_title' => 'MakerBud Login',
            'login_subtitle' => 'Access your quotes, projects, clients, machines, and finances.',
            
            // Contact Page
            'contact_title' => 'Get In Touch',
            'contact_subtitle' => 'Have questions? We\'d love to hear from you.',
            'contact_email' => 'Email Us',
            'contact_phone' => 'Call Us',
            'contact_address' => 'Visit Us',
            'contact_form_name' => 'Your Name',
            'contact_form_email' => 'Your Email',
            'contact_form_message' => 'Your Message',
            'contact_form_submit' => 'Send Message',
            
            // Help Videos Page
            'help_videos_title' => 'Help Videos',
            'help_videos_subtitle' => 'Learn how to use MakerBud with our video tutorials',
            'watch_video' => 'Watch Video',
            'video_coming_soon' => 'Video coming soon',

            // Terms Page
            'terms_title' => 'Terms & Conditions',
            'terms_subtitle' => 'Please read our terms and conditions carefully',
            
            // Membership/Account Pages
            'membership_account_title' => 'My Account',
            'membership_checkout_title' => 'Secure Checkout',
            'membership_confirmation_title' => 'Order Confirmed',
            'membership_invoice_title' => 'Invoice',
            'membership_levels_title' => 'Choose Your Plan',
            'profile_page_title' => 'My Profile',
            'dashboard_page_title' => 'Go to Dashboard',
        ),
        'es' => array(
            // Hero Section - Pain-focused messaging
            'hero_eyebrow' => 'Cotizaciones y Gestión de Negocio para Makers',
            'hero_title' => 'Dejá de adivinar cuánto cobrar por tus proyectos personalizados',
            'hero_subtitle' => 'Calculá costos reales, creá cotizaciones PDF profesionales, manejá clientes y controlá tus ganancias—todo en una plataforma simple.',
            'hero_description' => 'MakerBud ayuda a negocios de impresión 3D, CNC, corte láser y makers a calcular costos reales, generar cotizaciones PDF profesionales, gestionar clientes y hacer seguimiento a sus ganancias.',
            'hero_audience' => 'Ideal para servicios de impresión 3D, talleres CNC, negocios de corte láser, carpinteros, joyeros y fabricantes de productos personalizados.',
            'cta_button' => 'Probar MakerBud Gratis',
            'cta_secondary' => 'Ver Cómo Funciona',
            'lang_toggle' => 'EN',
            
            // Features
            'why_makerbud' => '¿Por qué MakerBud?',
            'why_makerbud_desc' => 'MakerBud está diseñado específicamente para negocios maker — no es un CRM genérico ni una hoja de cálculo. Calculá cotizaciones basadas en tus tarifas reales de máquina, costos de materiales y mano de obra, y rastreá proyectos desde la cotización hasta la entrega.',
            
            'make_it_your_own' => '¡Hazlo tuyo!',
            'make_it_your_own_desc' => 'La personalización está en el núcleo de MakerBud, permitiéndote adaptar el software a tus necesidades únicas. Desde el idioma, moneda, tarifa laboral y prefijo de número de pedido, personaliza MakerBud para alinearlo con la identidad de tu empresa.',
            
            'quote_creations' => 'Cotiza tus Creaciones',
            'quote_creations_desc' => 'Con Makerbud, generar cotizaciones precisas nunca ha sido tan fácil. Simplemente ingresa los detalles de tu proyecto, incluyendo materiales, dimensiones, tiempos, y deja que nuestro algoritmo inteligente haga el resto.',
            
            'project_management' => 'Gestión de Proyectos',
            'project_management_desc' => 'Mantén tus proyectos encaminados con las herramientas de gestión de proyectos intuitivas de Makerbud. Rastrea el progreso, gestiona tareas y asegura la entrega puntual de tus creaciones.',
            
            'financial_tracking' => 'Seguimiento Financiero',
            'financial_tracking_desc' => 'Mantente al tanto de tus finanzas con el seguimiento financiero completo de Makerbud. Monitorea gastos, ingresos y márgenes de beneficio para tomar decisiones comerciales informadas.',
            
            'quote_tracking' => 'Seguimiento de Cotizaciones',
            'quote_tracking_desc' => 'Rastrea tus cotizaciones desde la creación hasta la conversión. Monitorea el estado, sigue con los clientes y cierra tratos más rápido con el sistema de seguimiento de cotizaciones de Makerbud.',
            
            // Pricing
            'pricing_title' => 'Precios Simples y Transparentes',
            'pricing_subtitle' => 'Elige el plan que se adapte a las necesidades de tu negocio',
            
            'plan_basic_name' => 'Básico',
            'plan_basic_desc_1' => 'Hasta 5 proyectos',
            'plan_basic_desc_2' => 'Reportes básicos',
            'plan_basic_desc_3' => 'Soporte por correo',
            
            'plan_premium_name' => 'Premium',
            'plan_premium_desc_1' => 'Proyectos ilimitados',
            'plan_premium_desc_2' => 'Análisis avanzados',
            'plan_premium_desc_3' => 'Soporte prioritario',
            
            'plan_professional_name' => 'Profesional',
            'plan_professional_desc_1' => 'Todo en Premium',
            'plan_professional_desc_2' => 'Integraciones personalizadas',
            'plan_professional_desc_3' => 'Gerente de cuenta dedicado',
            
            'pricing_per_month' => 'por mes',
            'pricing_free_forever' => 'Prueba gratis por 30 días',
            'pricing_most_popular' => 'Más Popular',
            'pricing_order_now' => 'Ordenar Ahora',
            'pricing_get_started' => 'Empezar Gratis',
            
            // Workflow Steps - Cómo funciona MakerBud
            'workflow_label' => 'Cómo funciona MakerBud',
            'workflow_title' => 'De calcular costos a cotización profesional',
            'workflow_desc' => 'Dejá de adivinar y empezá a cotizar con confianza. Tres pasos para precios de proyectos precisos.',
            'step1_title' => 'Configurá tus costos reales',
            'step1_desc' => 'Agregá máquinas, tarifas por hora, materiales, consumibles, mano de obra y configuración del negocio para que el precio se base en la realidad.',
            'step2_title' => 'Creá cotizaciones precisas',
            'step2_desc' => 'Calculá costos de proyecto con margen, envío, descuentos y costos adicionales correctamente incluidos cada vez.',
            'step3_title' => 'Enviá y controlá',
            'step3_desc' => 'Generá cotizaciones PDF profesionales, manejá clientes y proyectos, y controlá ingresos, gastos y ganancias.',
            
            // Before/After Pain Section
            'pain_section_label' => 'Por qué los makers luchan con los precios',
            'pain_section_title' => 'Dejá de perder ganancia por calcular "a ojo"',
            'pain_before_title' => 'Antes de MakerBud',
            'pain_before_1' => 'Los precios se calculan manualmente en hojas de cálculo (o se adivinan)',
            'pain_before_2' => 'El tiempo de máquina se subestima u olvida',
            'pain_before_3' => 'El desperdicio de material y tiempo de preparación se ignoran',
            'pain_before_4' => 'Las cotizaciones se ven informales (email/texto)',
            'pain_before_5' => 'La ganancia por proyecto no queda clara',
            'pain_after_title' => 'Con MakerBud',
            'pain_after_1' => 'Los costos se calculan consistentemente desde tus tarifas reales',
            'pain_after_2' => 'Se incluyen tiempo de máquina, materiales, mano de obra, margen, envío y descuentos',
            'pain_after_3' => 'Cotizaciones PDF profesionales que tus clientes respetan',
            'pain_after_4' => 'Clientes y proyectos se mantienen organizados en un solo lugar',
            'pain_after_5' => 'Podés ver si el trabajo realmente deja ganancia antes de cotizar',
            
            // PDF Quote Section
            'pdf_section_label' => 'Resultado profesional',
            'pdf_section_title' => 'Enviá cotizaciones que se vean profesionales',
            'pdf_section_desc' => 'Convertí los costos reales de tus proyectos en cotizaciones PDF claras para tus clientes. Incluí datos del negocio, información del proyecto, resumen de precios, envío, descuentos y total final sin reconstruir todo manualmente.',
            'pdf_section_cta' => 'Crear mi primera cotización',
            
            // Trust/Founder Section
            'trust_founder_label' => 'Nuestra historia',
            'trust_founder_title' => 'Creado por un maker, para makers',
            'trust_founder_desc' => 'MakerBud se mejora continuamente con retroalimentación de makers y pequeños negocios de fabricación. Los usuarios iniciales ayudan a definir las herramientas de cotización, gestión de proyectos y finanzas que más importan.',
            'trust_founder_cta' => 'Unite a usuarios iniciales',
            
            // Testimonials
            'testimonials_title' => 'Lo Que Dicen Nuestros Usuarios',
            'testimonial1_text' => 'MakerBud ha transformado cómo gestiono mi negocio de carpintería. La generación de cotizaciones por sí sola me ahorra horas cada semana.',
            'testimonial1_name' => 'Juan García',
            'testimonial1_role' => 'Dueño de Negocio de Carpintería',
            'testimonial2_text' => 'La función de seguimiento financiero es un cambio de juego. Finalmente tengo claridad sobre mis márgenes de beneficio y puedo tomar mejores decisiones.',
            'testimonial2_name' => 'María López',
            'testimonial2_role' => 'Fabricante de Metal',
            'testimonial3_text' => 'Simple, poderoso y exactamente lo que necesitaba. Las herramientas de gestión de proyectos me ayudan a entregar a tiempo, siempre.',
            'testimonial3_name' => 'Carlos Rodríguez',
            'testimonial3_role' => 'Estudio de Impresión 3D',
            
            // FAQ
            'faq_title' => 'Preguntas Frecuentes',
            'faq1_q' => '¿Qué es MakerBud?',
            'faq1_a' => 'MakerBud es un software de administración de proyectos integral diseñado específicamente para creadores, ayudándoles a gestionar proyectos, generar cotizaciones, rastrear finanzas y simplificar las operaciones comerciales.',
            'faq2_q' => '¿Cómo empiezo?',
            'faq2_a' => 'Simplemente regístrate para obtener una cuenta, completa la configuración de tu perfil y comienza a añadir tus proyectos. Nuestra interfaz intuitiva hace que sea fácil comenzar en minutos.',
            'faq3_q' => '¿Puedo cancelar mi suscripción?',
            'faq3_a' => 'Sí, puedes cancelar tu suscripción en cualquier momento. No hay contratos a largo plazo ni tarifas de cancelación.',
            'faq4_q' => '¿Están seguros mis datos?',
            'faq4_a' => 'Absolutamente. Utilizamos cifrado y medidas de seguridad estándar de la industria para proteger tus datos. Tu información se almacena de forma segura y se respalda regularmente.',
            
            // CTA
            'cta_title' => '¿Listo para Transformar Tu Negocio?',
            'cta_subtitle' => 'Únete a miles de creadores que confían en MakerBud para gestionar su negocio',
            'cta_button' => 'Empezar Gratis',
            
            // Footer
            'footer_tagline' => 'Empoderando a los creadores para construir su negocio con confianza',
            'footer_col_product' => 'Producto',
            'footer_col_support' => 'Soporte',
            'footer_col_legal' => 'Legal',
            'footer_copyright_suffix' => 'Todos los derechos reservados.',
            'footer_my_account' => 'Mi Cuenta',
            'terms_of_service' => 'Términos de Servicio',
            'privacy_policy' => 'Política de Privacidad',
            'help_center' => 'Centro de Ayuda',
            
            // Navigation
            'nav_home' => 'Inicio',
            'nav_features' => 'Características',
            'nav_pricing' => 'Precios',
            'nav_help' => 'Videos de Ayuda',
            'nav_contact' => 'Contacto',
            'nav_login' => 'Iniciar Sesión',
            'nav_signup' => 'Registrarse',
            'nav_dashboard' => 'Panel',
            'login_title' => 'Acceso a MakerBud',
            'login_subtitle' => 'Accedé a tus cotizaciones, proyectos, clientes, máquinas y finanzas.',
            
            // Contact Page
            'contact_title' => 'Contáctanos',
            'contact_subtitle' => '¿Tienes preguntas? Nos encantaría saber de ti.',
            'contact_email' => 'Envíanos un correo',
            'contact_phone' => 'Llámanos',
            'contact_address' => 'Visítanos',
            'contact_form_name' => 'Tu Nombre',
            'contact_form_email' => 'Tu Correo',
            'contact_form_message' => 'Tu Mensaje',
            'contact_form_submit' => 'Enviar Mensaje',
            
            // Help Videos Page
            'help_videos_title' => 'Videos de Ayuda',
            'help_videos_subtitle' => 'Aprende a usar MakerBud con nuestros tutoriales en video',
            'watch_video' => 'Ver video',
            'video_coming_soon' => 'Video próximamente',

            // Terms Page
            'terms_title' => 'Términos y Condiciones',
            'terms_subtitle' => 'Por favor lee nuestros términos y condiciones cuidadosamente',
            
            // Membership/Account Pages
            'membership_account_title' => 'Mi Cuenta',
            'membership_checkout_title' => 'Pago Seguro',
            'membership_confirmation_title' => 'Pedido Confirmado',
            'membership_invoice_title' => 'Factura',
            'membership_levels_title' => 'Elige Tu Plan',
            'profile_page_title' => 'Tu Perfil',
            'dashboard_page_title' => 'Ir al Panel',
        )
    );

    return $translations[$lang] ?? $translations['en'];
}

/**
 * Get translations specifically for the login page
 */
function makerbud_get_login_page_translations($lang = 'en') {
    $translations = array(
        'en' => array(
            'title'    => 'MakerBud Login',
            'subtitle' => 'Manage your maker business from anywhere.',
            'email'    => 'Username or Email',
            'pass'     => 'Password',
            'remember' => 'Remember Me',
            'login'    => 'Log In',
            'lost'     => 'Forgot Password?',
            'signup'   => "Don't have an account?",
            'cta'      => 'Sign up →',
        ),
        'es' => array(
            'title'    => 'Iniciar Sesión',
            'subtitle' => 'Gestiona tu negocio maker desde cualquier lugar.',
            'email'    => 'Usuario o Correo',
            'pass'     => 'Contraseña',
            'remember' => 'Recordarme',
            'login'    => 'Iniciar Sesión',
            'lost'     => '¿Olvidaste tu contraseña?',
            'signup'   => '¿No tienes cuenta?',
            'cta'      => 'Regístrate →',
        )
    );

    return $translations[$lang] ?? $translations['en'];
}

/**
 * Translation helper function
 */
function __t($key) {
    $translations = makerbud_get_translations();
    return $translations[$key] ?? $key;
}

/**
 * Language switcher shortcode
 */
function makerbud_language_switcher() {
    $current_lang = makerbud_determine_language();
    $current_url = home_url($_SERVER['REQUEST_URI']);
    
    ob_start();
    ?>
    <div class="language-switcher">
        <a href="<?php echo esc_url(add_query_arg('lang', 'en', $current_url)); ?>" 
           class="<?php echo $current_lang === 'en' ? 'active' : ''; ?>">
           EN
        </a>
        <span>|</span>
        <a href="<?php echo esc_url(add_query_arg('lang', 'es', $current_url)); ?>" 
           class="<?php echo $current_lang === 'es' ? 'active' : ''; ?>">
           ES
        </a>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('language_switcher', 'makerbud_language_switcher');
