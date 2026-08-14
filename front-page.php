<?php
/**
 * Front Page Template — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
get_header();
$lang    = makerbud_determine_language();
$img     = get_template_directory_uri() . '/assets/images/screenshots/' . $lang;
$levels_url = function_exists('pmpro_url') ? pmpro_url('levels') : home_url('/membership-levels/');
$app_url = 'https://app.makerbud.net';
?>
<main id="main-content">

<!-- ===== HERO ===== -->
<section class="hero" aria-label="Hero">
    <div class="container">
        <div class="hero__grid">
            <div class="anim-fade-up">
                <div class="hero__eyebrow"><i class="fas fa-star"></i> <?php echo __t('hero_eyebrow'); ?></div>
                <h1 class="hero__title" data-translate="hero_title"><?php echo __t('hero_title'); ?></h1>
                <p class="hero__subtitle" data-translate="hero_subtitle"><?php echo __t('hero_subtitle'); ?></p>
                <p class="hero__description" data-translate="hero_description"><?php echo __t('hero_description'); ?></p>
                <p class="hero__audience" style="margin-top:12px;font-size:0.95rem;color:#fff;opacity:0.95;"><i class="fas fa-tools"></i> <?php echo __t('hero_audience'); ?></p>
                <div class="hero__ctas" style="margin-top:24px;">
                    <a href="#pricing" class="btn btn-white btn-lg" data-translate="cta_button">
                        <i class="fas fa-rocket"></i> <?php echo __t('cta_button'); ?>
                    </a>
                    <a href="#how-it-works" class="btn btn-outline-white btn-lg" data-translate="cta_secondary">
                        <?php echo __t('cta_secondary'); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="hero__kpis">
                    <div class="hero__kpi">
                        <span class="hero__kpi-value"><i class="fas fa-calculator"></i></span>
                        <span class="hero__kpi-label" data-translate="hero_kpi_quotes"><?php echo __t('hero_kpi_quotes'); ?></span>
                    </div>
                    <div class="hero__kpi">
                        <span class="hero__kpi-value"><i class="fas fa-file-pdf"></i></span>
                        <span class="hero__kpi-label" data-translate="hero_kpi_uptime"><?php echo __t('hero_kpi_uptime'); ?></span>
                    </div>
                    <div class="hero__kpi">
                        <span class="hero__kpi-value"><i class="fas fa-rocket"></i></span>
                        <span class="hero__kpi-label" data-translate="hero_kpi_plans"><?php echo __t('hero_kpi_plans'); ?></span>
                    </div>
                </div>
            </div>
            <div class="hero__visual anim-fade-up anim-fade-up--delay-2">
                <div class="hero__badge hero__badge--tl">
                    <div class="hero__badge-icon hero__badge-icon--green"><i class="fas fa-check"></i></div>
                    <div>
                        <p class="hero__badge-title" data-translate="badge_clients"><?php echo __t('badge_clients'); ?></p>
                        <p class="hero__badge-sub" data-translate="badge_clients_sub"><?php echo __t('badge_clients_sub'); ?></p>
                    </div>
                </div>
                <img src="<?php echo esc_url($img . '/dashboard.png'); ?>"
                     alt="MakerBud Dashboard — <?php echo $lang === 'es' ? 'Panel de control para fabricantes' : 'Business management dashboard for makers'; ?>"
                     class="hero__screenshot" width="580" height="400" loading="eager">
                <div class="hero__badge hero__badge--br">
                    <div class="hero__badge-icon hero__badge-icon--purple"><i class="fas fa-dollar-sign"></i></div>
                    <div>
                        <p class="hero__badge-title" data-translate="badge_revenue"><?php echo __t('badge_revenue'); ?></p>
                        <p class="hero__badge-sub" data-translate="badge_revenue_sub"><?php echo __t('badge_revenue_sub'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TRUST BAR ===== -->
<div class="trust-bar" role="complementary" aria-label="Trust indicators">
    <div class="container">
        <div class="trust-bar__inner">
            <div class="trust-bar__item"><i class="fas fa-cloud"></i> <span data-translate="trust_cloud"><?php echo __t('trust_cloud'); ?></span></div>
            <div class="trust-bar__item"><i class="fas fa-globe"></i> <span data-translate="trust_bilingual"><?php echo __t('trust_bilingual'); ?></span></div>
            <div class="trust-bar__item"><i class="fas fa-lock"></i> <span data-translate="trust_secure"><?php echo __t('trust_secure'); ?></span></div>
            <div class="trust-bar__item"><i class="fas fa-mobile-alt"></i> <span data-translate="trust_mobile"><?php echo __t('trust_mobile'); ?></span></div>
            <div class="trust-bar__item"><i class="fas fa-file-pdf"></i> <span data-translate="trust_pdf"><?php echo __t('trust_pdf'); ?></span></div>
        </div>
    </div>
</div>

<!-- ===== FEATURE OVERVIEW GRID ===== -->
<section id="features" class="section" aria-labelledby="features-heading">
    <div class="container">
        <div class="text-center" style="margin-bottom:52px;">
            <span class="section-label"><i class="fas fa-cubes"></i> <?php echo __t('features_label'); ?></span>
            <h2 class="section-title" id="features-heading" data-translate="why_makerbud"><?php echo __t('why_makerbud'); ?></h2>
            <p class="section-desc" style="margin:0 auto;" data-translate="why_makerbud_desc"><?php echo __t('why_makerbud_desc'); ?></p>
        </div>
        <div class="features-grid">
            <article class="feature-card anim-fade-up">
                <div class="feature-card__icon"><i class="fas fa-tachometer-alt"></i></div>
                <h3 class="feature-card__title" data-translate="feat_dashboard_title"><?php echo __t('feat_dashboard_title'); ?></h3>
                <p class="feature-card__desc" data-translate="feat_dashboard_desc"><?php echo __t('feat_dashboard_desc'); ?></p>
            </article>
            <article class="feature-card anim-fade-up anim-fade-up--delay-1">
                <div class="feature-card__icon"><i class="fas fa-users"></i></div>
                <h3 class="feature-card__title" data-translate="feat_clients_title"><?php echo __t('feat_clients_title'); ?></h3>
                <p class="feature-card__desc" data-translate="feat_clients_desc"><?php echo __t('feat_clients_desc'); ?></p>
            </article>
            <article class="feature-card anim-fade-up anim-fade-up--delay-2">
                <div class="feature-card__icon"><i class="fas fa-cogs"></i></div>
                <h3 class="feature-card__title" data-translate="feat_machines_title"><?php echo __t('feat_machines_title'); ?></h3>
                <p class="feature-card__desc" data-translate="feat_machines_desc"><?php echo __t('feat_machines_desc'); ?></p>
            </article>
            <article class="feature-card anim-fade-up">
                <div class="feature-card__icon"><i class="fas fa-boxes"></i></div>
                <h3 class="feature-card__title" data-translate="feat_materials_title"><?php echo __t('feat_materials_title'); ?></h3>
                <p class="feature-card__desc" data-translate="feat_materials_desc"><?php echo __t('feat_materials_desc'); ?></p>
            </article>
            <article class="feature-card anim-fade-up anim-fade-up--delay-1">
                <div class="feature-card__icon"><i class="fas fa-project-diagram"></i></div>
                <h3 class="feature-card__title" data-translate="feat_projects_title"><?php echo __t('feat_projects_title'); ?></h3>
                <p class="feature-card__desc" data-translate="feat_projects_desc"><?php echo __t('feat_projects_desc'); ?></p>
            </article>
            <article class="feature-card anim-fade-up anim-fade-up--delay-2">
                <div class="feature-card__icon"><i class="fas fa-chart-line"></i></div>
                <h3 class="feature-card__title" data-translate="feat_finance_title"><?php echo __t('feat_finance_title'); ?></h3>
                <p class="feature-card__desc" data-translate="feat_finance_desc"><?php echo __t('feat_finance_desc'); ?></p>
            </article>
        </div>
    </div>
</section>

<!-- ===== FEATURE SHOWCASE: CLIENTS ===== -->
<section class="section section--alt" aria-labelledby="showcase-clients">
    <div class="container">
        <div class="feature-showcase">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/clients.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Gestión de clientes en MakerBud' : 'Client management in MakerBud'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-user-check"></i> <span data-translate="showcase_clients_badge"><?php echo __t('showcase_clients_badge'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-users"></i> <?php echo __t('feat_clients_title'); ?></span>
                <h2 class="feature-showcase__title" id="showcase-clients" data-translate="showcase_clients_title"><?php echo __t('showcase_clients_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="showcase_clients_desc"><?php echo __t('showcase_clients_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_clients_b1"><?php echo __t('showcase_clients_b1'); ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_clients_b2"><?php echo __t('showcase_clients_b2'); ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_clients_b3"><?php echo __t('showcase_clients_b3'); ?></span></li>
                </ul>
                <a href="<?php echo esc_url(home_url('/features/?lang=' . $lang)); ?>" class="btn btn-primary" data-translate="learn_more_btn"><?php echo __t('learn_more_btn'); ?> <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURE SHOWCASE: PROJECTS ===== -->
<section class="section" aria-labelledby="showcase-projects">
    <div class="container">
        <div class="feature-showcase feature-showcase--reverse">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/projects.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Gestión de proyectos de fabricación' : 'Manufacturing project management'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-check-double"></i> <span data-translate="showcase_projects_badge"><?php echo __t('showcase_projects_badge'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-project-diagram"></i> <?php echo __t('feat_projects_title'); ?></span>
                <h2 class="feature-showcase__title" id="showcase-projects" data-translate="showcase_projects_title"><?php echo __t('showcase_projects_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="showcase_projects_desc"><?php echo __t('showcase_projects_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_projects_b1"><?php echo __t('showcase_projects_b1'); ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_projects_b2"><?php echo __t('showcase_projects_b2'); ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_projects_b3"><?php echo __t('showcase_projects_b3'); ?></span></li>
                </ul>
                <a href="<?php echo esc_url(home_url('/features/?lang=' . $lang)); ?>" class="btn btn-primary" data-translate="learn_more_btn"><?php echo __t('learn_more_btn'); ?> <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURE SHOWCASE: FINANCE ===== -->
<section class="section section--alt" aria-labelledby="showcase-finance">
    <div class="container">
        <div class="feature-showcase">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/finance.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Finanzas y contabilidad para fabricantes' : 'Finance and accounting for makers'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-dollar-sign"></i> <span data-translate="showcase_finance_badge"><?php echo __t('showcase_finance_badge'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-chart-pie"></i> <?php echo __t('feat_finance_title'); ?></span>
                <h2 class="feature-showcase__title" id="showcase-finance" data-translate="showcase_finance_title"><?php echo __t('showcase_finance_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="showcase_finance_desc"><?php echo __t('showcase_finance_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_finance_b1"><?php echo __t('showcase_finance_b1'); ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_finance_b2"><?php echo __t('showcase_finance_b2'); ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span data-translate="showcase_finance_b3"><?php echo __t('showcase_finance_b3'); ?></span></li>
                </ul>
                <a href="<?php echo esc_url(home_url('/features/?lang=' . $lang)); ?>" class="btn btn-primary" data-translate="learn_more_btn"><?php echo __t('learn_more_btn'); ?> <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="section" aria-labelledby="how-it-works">
    <div class="container">
        <div class="text-center" style="margin-bottom:52px;">
            <span class="section-label"><i class="fas fa-route"></i> <?php echo __t('workflow_label'); ?></span>
            <h2 class="section-title" id="how-it-works" data-translate="workflow_title"><?php echo __t('workflow_title'); ?></h2>
            <p class="section-desc" style="margin:0 auto;" data-translate="workflow_desc"><?php echo __t('workflow_desc'); ?></p>
        </div>
        <div class="workflow-steps">
            <div class="workflow-step">
                <div class="workflow-step__num">1</div>
                <h3 class="workflow-step__title" data-translate="step1_title"><?php echo __t('step1_title'); ?></h3>
                <p class="workflow-step__desc" data-translate="step1_desc"><?php echo __t('step1_desc'); ?></p>
            </div>
            <div class="workflow-step">
                <div class="workflow-step__num">2</div>
                <h3 class="workflow-step__title" data-translate="step2_title"><?php echo __t('step2_title'); ?></h3>
                <p class="workflow-step__desc" data-translate="step2_desc"><?php echo __t('step2_desc'); ?></p>
            </div>
            <div class="workflow-step">
                <div class="workflow-step__num">3</div>
                <h3 class="workflow-step__title" data-translate="step3_title"><?php echo __t('step3_title'); ?></h3>
                <p class="workflow-step__desc" data-translate="step3_desc"><?php echo __t('step3_desc'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- ===== BEFORE/AFTER PAIN SECTION ===== -->
<section class="section section--alt" aria-labelledby="pain-section">
    <div class="container">
        <div class="text-center" style="margin-bottom:52px;">
            <span class="section-label"><i class="fas fa-exclamation-triangle"></i> <?php echo __t('pain_section_label'); ?></span>
            <h2 class="section-title" id="pain-section" data-translate="pain_section_title"><?php echo __t('pain_section_title'); ?></h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:32px;">
            <div class="feature-card" style="border-left:4px solid #e74c3c;">
                <h3 style="color:#e74c3c;margin-bottom:20px;"><i class="fas fa-times-circle"></i> <?php echo __t('pain_before_title'); ?></h3>
                <ul style="list-style:none;padding:0;">
                    <li style="margin-bottom:12px;"><i class="fas fa-times" style="color:#e74c3c;margin-right:8px;"></i> <?php echo __t('pain_before_1'); ?></li>
                    <li style="margin-bottom:12px;"><i class="fas fa-times" style="color:#e74c3c;margin-right:8px;"></i> <?php echo __t('pain_before_2'); ?></li>
                    <li style="margin-bottom:12px;"><i class="fas fa-times" style="color:#e74c3c;margin-right:8px;"></i> <?php echo __t('pain_before_3'); ?></li>
                    <li style="margin-bottom:12px;"><i class="fas fa-times" style="color:#e74c3c;margin-right:8px;"></i> <?php echo __t('pain_before_4'); ?></li>
                    <li><i class="fas fa-times" style="color:#e74c3c;margin-right:8px;"></i> <?php echo __t('pain_before_5'); ?></li>
                </ul>
            </div>
            <div class="feature-card" style="border-left:4px solid #27ae60;">
                <h3 style="color:#27ae60;margin-bottom:20px;"><i class="fas fa-check-circle"></i> <?php echo __t('pain_after_title'); ?></h3>
                <ul style="list-style:none;padding:0;">
                    <li style="margin-bottom:12px;"><i class="fas fa-check" style="color:#27ae60;margin-right:8px;"></i> <?php echo __t('pain_after_1'); ?></li>
                    <li style="margin-bottom:12px;"><i class="fas fa-check" style="color:#27ae60;margin-right:8px;"></i> <?php echo __t('pain_after_2'); ?></li>
                    <li style="margin-bottom:12px;"><i class="fas fa-check" style="color:#27ae60;margin-right:8px;"></i> <?php echo __t('pain_after_3'); ?></li>
                    <li style="margin-bottom:12px;"><i class="fas fa-check" style="color:#27ae60;margin-right:8px;"></i> <?php echo __t('pain_after_4'); ?></li>
                    <li><i class="fas fa-check" style="color:#27ae60;margin-right:8px;"></i> <?php echo __t('pain_after_5'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===== PDF QUOTE SECTION ===== -->
<section class="section" aria-labelledby="pdf-section">
    <div class="container">
        <div class="text-center" style="margin-bottom:52px;">
            <span class="section-label"><i class="fas fa-file-pdf"></i> <?php echo __t('pdf_section_label'); ?></span>
            <h2 class="section-title" id="pdf-section" data-translate="pdf_section_title"><?php echo __t('pdf_section_title'); ?></h2>
            <p class="section-desc" style="margin:0 auto;max-width:700px;" data-translate="pdf_section_desc"><?php echo __t('pdf_section_desc'); ?></p>
        </div>
        <div class="text-center" style="margin-top:32px;">
            <a href="#pricing" class="btn btn-primary btn-lg" data-translate="pdf_section_cta"><?php echo __t('pdf_section_cta'); ?> <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ===== PRICING ===== -->
<section id="pricing" class="section section--alt" aria-labelledby="pricing-heading">
    <div class="container">
        <div class="text-center" style="margin-bottom:52px;">
            <span class="section-label"><i class="fas fa-tag"></i> <?php echo __t('pricing_label'); ?></span>
            <h2 class="section-title" id="pricing-heading" data-translate="pricing_title"><?php echo __t('pricing_title'); ?></h2>
            <p class="section-desc" style="margin:0 auto;" data-translate="pricing_subtitle"><?php echo __t('pricing_subtitle'); ?></p>
        </div>
        <?php echo do_shortcode('[makerbud_pricing]'); ?>
        <p class="text-center" style="margin-top:24px;font-size:.9rem;color:var(--clr-muted);" data-translate="pricing_note"><?php echo __t('pricing_note'); ?></p>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<!-- Testimonials section removed until we have real reviews -->

<!-- ===== TRUST/FOUNDER SECTION ===== -->
<section class="section" aria-labelledby="trust-founder">
    <div class="container">
        <div class="text-center" style="margin-bottom:44px;">
            <span class="section-label"><i class="fas fa-heart"></i> <?php echo __t('trust_founder_label'); ?></span>
            <h2 class="section-title" id="trust-founder" data-translate="trust_founder_title"><?php echo __t('trust_founder_title'); ?></h2>
            <p class="section-desc" style="margin:0 auto;max-width:700px;" data-translate="trust_founder_desc"><?php echo __t('trust_founder_desc'); ?></p>
        </div>
        <div class="text-center" style="margin-top:32px;">
            <a href="#pricing" class="btn btn-primary btn-lg" data-translate="trust_founder_cta"><?php echo __t('trust_founder_cta'); ?> <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ===== FAQ ===== -->
<section class="section section--alt" aria-labelledby="faq-heading">
    <div class="container--narrow">
        <div class="text-center" style="margin-bottom:44px;">
            <span class="section-label"><i class="fas fa-question-circle"></i> <?php echo __t('faq_label'); ?></span>
            <h2 class="section-title" id="faq-heading" data-translate="faq_title"><?php echo __t('faq_title'); ?></h2>
        </div>
        <div class="faq-list">
            <?php
            $faqs = array(
                array('faq1_q','faq1_a'), array('faq2_q','faq2_a'),
                array('faq3_q','faq3_a'), array('faq4_q','faq4_a'),
                array('faq5_q','faq5_a'),
            );
            foreach ($faqs as $faq) : ?>
            <div class="faq-item">
                <button class="faq-item__q" aria-expanded="false" data-translate="<?php echo $faq[0]; ?>">
                    <?php echo __t($faq[0]); ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-item__a" role="region">
                    <div class="faq-item__a-inner" data-translate="<?php echo $faq[1]; ?>"><?php echo __t($faq[1]); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== CTA BANNER ===== -->
<section class="cta-banner" aria-labelledby="cta-heading">
    <div class="container">
        <div class="cta-banner__inner">
            <h2 class="cta-banner__title" id="cta-heading" data-translate="cta_title"><?php echo __t('cta_title'); ?></h2>
            <p class="cta-banner__desc" data-translate="cta_desc"><?php echo __t('cta_desc'); ?></p>
            <div class="cta-banner__btns">
                <a href="#pricing" class="btn btn-white btn-lg" data-translate="cta_button">
                    <i class="fas fa-rocket"></i> <?php echo __t('cta_button'); ?>
                </a>
                <a href="<?php echo esc_url(home_url('/contact-us/?lang=' . $lang)); ?>" class="btn btn-outline-white btn-lg" data-translate="contact_us">
                    <?php echo __t('contact_us'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

</main>
<?php get_footer(); ?>
