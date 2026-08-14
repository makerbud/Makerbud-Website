<?php
/**
 * Template Name: Pricing Page
 *
 * @package MakerBud
 * @since 1.0.0
 */

get_header();

$lang = makerbud_determine_language();
?>

<main id="primary" class="site-main">
    <!-- ===== PRICING HERO ===== -->
    <section class="page-hero" style="padding:60px 0 40px;background:linear-gradient(135deg,var(--clr-primary) 0%,var(--clr-secondary) 100%);color:#fff;">
        <div class="container text-center">
            <span class="section-label" style="color:#fff;opacity:0.9;"><i class="fas fa-tag"></i> <?php echo $lang === 'es' ? 'Precios' : 'Pricing'; ?></span>
            <h1 class="page-title" style="color:#fff;margin-top:16px;">
                <?php echo $lang === 'es' ? 'Precios simples y transparentes para negocios maker' : 'Simple, Transparent Pricing for Maker Businesses'; ?>
            </h1>
            <p class="page-subtitle" style="color:#fff;opacity:0.95;max-width:600px;margin:16px auto 0;">
                <?php echo $lang === 'es' 
                    ? 'Empezá gratis y elegí el plan que mejor se adapte a tu taller. MakerBud te ayuda a manejar cotizaciones, proyectos, clientes, máquinas y finanzas conforme crece tu negocio.' 
                    : 'Start free and choose the plan that fits your shop. MakerBud helps you manage quotes, projects, clients, machines, and finances as your business grows.'; ?>
            </p>
        </div>
    </section>

    <!-- ===== PRICING PLANS ===== -->
    <section id="pricing" class="section section--alt" aria-labelledby="pricing-heading">
        <div class="container">
            <?php echo do_shortcode('[makerbud_pricing]'); ?>
            <p class="text-center" style="margin-top:24px;font-size:.9rem;color:var(--clr-muted);">
                <?php echo $lang === 'es' 
                    ? 'No se requiere tarjeta de crédito solo para la prueba premium gratuita. Los planes pagos tienen prueba gratuita de 30 días, pero se requiere tarjeta.' 
                    : 'Credit card is not required only for the free premium trial. Paid plans have a 30 day free trial, but card is required.'; ?>
            </p>
        </div>
    </section>

    <!-- ===== PRICING FAQ ===== -->
    <section class="section" aria-labelledby="pricing-faq">
        <div class="container--narrow">
            <div class="text-center" style="margin-bottom:44px;">
                <h2 class="section-title" id="pricing-faq">
                    <?php echo $lang === 'es' ? 'Preguntas frecuentes sobre precios' : 'Pricing FAQ'; ?>
                </h2>
            </div>
            <div class="faq-list">
                <?php
                $faqs = $lang === 'es' ? array(
                    array('¿Puedo probar MakerBud gratis?', 'Sí. Todos los planes incluyen una prueba gratuita de 30 días. Solo la prueba premium gratuita no requiere tarjeta de crédito.'),
                    array('¿Necesito tarjeta de crédito para la prueba gratuita?', 'No para la prueba premium gratuita. Para los planes pagos, se requiere tarjeta pero no se cobra hasta después de los 30 días.'),
                    array('¿Qué plan debería elegir?', 'Si tenés 1 máquina, elegí el plan Básico. Si tenés hasta 3 máquinas, elegí Premium. Para máquinas ilimitadas y funciones avanzadas, elegí Profesional.'),
                    array('¿Puedo cambiar de plan más tarde?', 'Sí, podés actualizar o cambiar de plan en cualquier momento desde tu cuenta.'),
                    array('¿Es MakerBud bueno para impresión 3D/CNC/láser?', 'Sí. MakerBud está diseñado específicamente para negocios de fabricación personalizada como impresión 3D, CNC, corte láser, carpintería y más.')
                ) : array(
                    array('Can I try MakerBud for free?', 'Yes. All plans include a 30-day free trial. Only the free premium trial does not require a credit card.'),
                    array('Do I need a credit card for the free trial?', 'Not for the free premium trial. For paid plans, a card is required but you will not be charged until after 30 days.'),
                    array('Which plan should I choose?', 'If you have 1 machine, choose the Basic plan. If you have up to 3 machines, choose Premium. For unlimited machines and advanced features, choose Professional.'),
                    array('Can I upgrade later?', 'Yes, you can upgrade or change plans at any time from your account.'),
                    array('Is MakerBud good for 3D printing/CNC/laser?', 'Yes. MakerBud is specifically designed for custom fabrication businesses like 3D printing, CNC, laser cutting, woodworking, and more.')
                );
                
                foreach ($faqs as $faq) : ?>
                <div class="faq-item">
                    <button class="faq-item__q" aria-expanded="false">
                        <?php echo esc_html($faq[0]); ?>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-item__a" role="region">
                        <div class="faq-item__a-inner"><?php echo esc_html($faq[1]); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== CTA BANNER ===== -->
    <section class="cta-banner" aria-labelledby="pricing-cta">
        <div class="container">
            <div class="cta-banner__inner">
                <h2 class="cta-banner__title" id="pricing-cta">
                    <?php echo $lang === 'es' ? '¿Listo para empezar?' : 'Ready to get started?'; ?>
                </h2>
                <p class="cta-banner__desc">
                    <?php echo $lang === 'es' 
                        ? 'Comenzá tu prueba gratuita hoy y descubrí por qué los makers eligen MakerBud.' 
                        : 'Start your free trial today and discover why makers choose MakerBud.'; ?>
                </p>
                <div class="cta-banner__btns">
                    <a href="<?php echo esc_url(home_url('/membership-account/membership-checkout/?level=4')); ?>" class="btn btn-white btn-lg">
                        <i class="fas fa-rocket"></i> 
                        <?php echo $lang === 'es' ? 'Probar MakerBud Gratis' : 'Try MakerBud Free'; ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== USE CASES ===== -->
    <section class="section section--alt" aria-labelledby="use-cases">
        <div class="container">
            <div class="text-center" style="margin-bottom:44px;">
                <h2 class="section-title" id="use-cases" style="font-size:1.5rem;">
                    <?php echo $lang === 'es' ? 'Casos de uso populares' : 'Popular Use Cases'; ?>
                </h2>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:24px;text-align:center;">
                <div class="feature-card" style="padding:24px;">
                    <i class="fas fa-cube" style="font-size:2rem;color:var(--clr-primary);margin-bottom:12px;"></i>
                    <h4 style="margin-bottom:8px;"><?php echo $lang === 'es' ? 'Impresión 3D' : '3D Printing'; ?></h4>
                    <a href="<?php echo esc_url(home_url('/3d-printing-quote-calculator/')); ?>" style="font-size:0.9rem;color:var(--clr-primary);">
                        <?php echo $lang === 'es' ? 'Calculadora de cotizaciones →' : 'Quote Calculator →'; ?>
                    </a>
                </div>
                <div class="feature-card" style="padding:24px;">
                    <i class="fas fa-fire" style="font-size:2rem;color:var(--clr-primary);margin-bottom:12px;"></i>
                    <h4 style="margin-bottom:8px;"><?php echo $lang === 'es' ? 'Corte Láser' : 'Laser Cutting'; ?></h4>
                    <a href="<?php echo esc_url(home_url('/laser-cutting-pricing-calculator/')); ?>" style="font-size:0.9rem;color:var(--clr-primary);">
                        <?php echo $lang === 'es' ? 'Calculadora de precios →' : 'Pricing Calculator →'; ?>
                    </a>
                </div>
                <div class="feature-card" style="padding:24px;">
                    <i class="fas fa-cogs" style="font-size:2rem;color:var(--clr-primary);margin-bottom:12px;"></i>
                    <h4 style="margin-bottom:8px;">CNC</h4>
                    <a href="<?php echo esc_url(home_url('/cnc-quote-software/')); ?>" style="font-size:0.9rem;color:var(--clr-primary);">
                        <?php echo $lang === 'es' ? 'Software de cotización →' : 'Quote Software →'; ?>
                    </a>
                </div>
                <div class="feature-card" style="padding:24px;">
                    <i class="fas fa-file-pdf" style="font-size:2rem;color:var(--clr-primary);margin-bottom:12px;"></i>
                    <h4 style="margin-bottom:8px;"><?php echo $lang === 'es' ? 'Cotizaciones PDF' : 'PDF Quotes'; ?></h4>
                    <a href="<?php echo esc_url(home_url('/pdf-quote-generator-for-makers/')); ?>" style="font-size:0.9rem;color:var(--clr-primary);">
                        <?php echo $lang === 'es' ? 'Generador de PDF →' : 'PDF Generator →'; ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
