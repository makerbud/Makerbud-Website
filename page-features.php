<?php
/**
 * Template Name: Features Page
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
get_header();
$lang    = makerbud_determine_language();
$img     = get_template_directory_uri() . '/assets/images/screenshots/' . $lang;
$levels_url = function_exists('pmpro_url') ? pmpro_url('levels') : home_url('/membership-levels/');
?>
<main id="main-content">

<div class="page-banner">
    <div class="container">
        <div class="page-banner__inner">
            <div class="page-banner__breadcrumb">
                <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/'))); ?>" data-translate="nav_home"><?php echo __t('nav_home'); ?></a>
                <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                <span data-translate="nav_features"><?php echo __t('nav_features'); ?></span>
            </div>
            <h1 class="page-banner__title" data-translate="features_page_title"><?php echo __t('features_page_title'); ?></h1>
            <p class="page-banner__subtitle" data-translate="features_page_subtitle"><?php echo __t('features_page_subtitle'); ?></p>
        </div>
    </div>
</div>

<!-- Dashboard Module -->
<section class="section" aria-labelledby="feat-dashboard">
    <div class="container">
        <div class="feature-showcase">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/dashboard.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Panel de control MakerBud' : 'MakerBud Business Dashboard'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-tachometer-alt"></i> <span data-translate="feat_dashboard_title"><?php echo __t('feat_dashboard_title'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-tachometer-alt"></i> <?php echo __t('feat_dashboard_title'); ?></span>
                <h2 class="feature-showcase__title" id="feat-dashboard" data-translate="feat_dashboard_title"><?php echo __t('feat_dashboard_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="feat_dashboard_desc"><?php echo __t('feat_dashboard_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'KPIs en tiempo real: clientes, proyectos, cotizaciones e ingresos' : 'Real-time KPIs: clients, projects, quotes, and revenue'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Gráfico de ingresos semanal, mensual, trimestral y anual' : 'Revenue chart: weekly, monthly, quarterly, and yearly'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Feed de actividad reciente y acciones rápidas' : 'Recent activity feed and quick action shortcuts'; ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Clients Module -->
<section class="section section--alt" aria-labelledby="feat-clients">
    <div class="container">
        <div class="feature-showcase feature-showcase--reverse">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/clients.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Gestión de clientes' : 'Client management'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-users"></i> <span data-translate="feat_clients_title"><?php echo __t('feat_clients_title'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-users"></i> <?php echo __t('feat_clients_title'); ?></span>
                <h2 class="feature-showcase__title" id="feat-clients" data-translate="feat_clients_title"><?php echo __t('feat_clients_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="feat_clients_desc"><?php echo __t('feat_clients_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Agrega, edita y desactiva clientes con un clic' : 'Add, edit, and deactivate clients with one click'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Almacena nombre, email, teléfono, dirección y notas' : 'Store name, email, phone, address, and notes'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Busca y filtra por estado activo/inactivo' : 'Search and filter by active/inactive status'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Detecta emails duplicados automáticamente' : 'Automatic duplicate email detection'; ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Machines Module -->
<section class="section" aria-labelledby="feat-machines">
    <div class="container">
        <div class="feature-showcase">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/machines.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Gestión de máquinas' : 'Machine management'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-cogs"></i> <span data-translate="feat_machines_title"><?php echo __t('feat_machines_title'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-cogs"></i> <?php echo __t('feat_machines_title'); ?></span>
                <h2 class="feature-showcase__title" id="feat-machines" data-translate="feat_machines_title"><?php echo __t('feat_machines_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="feat_machines_desc"><?php echo __t('feat_machines_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Registra tipo, marca, modelo y tarifa por hora' : 'Register type, brand, model, and hourly rate'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Rastrea horas de uso acumuladas' : 'Track accumulated usage hours'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Alertas de mantenimiento próximo' : 'Upcoming maintenance alerts'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Úsalo para cálculo automático en cotizaciones' : 'Used in automatic project quote calculations'; ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Materials Module -->
<section class="section section--alt" aria-labelledby="feat-materials">
    <div class="container">
        <div class="feature-showcase feature-showcase--reverse">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/materials.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Inventario de materiales' : 'Materials inventory'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-boxes"></i> <span data-translate="feat_materials_title"><?php echo __t('feat_materials_title'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-boxes"></i> <?php echo __t('feat_materials_title'); ?></span>
                <h2 class="feature-showcase__title" id="feat-materials" data-translate="feat_materials_title"><?php echo __t('feat_materials_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="feat_materials_desc"><?php echo __t('feat_materials_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Rastrea cantidad en stock y precio por unidad' : 'Track stock quantity and price per unit'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Alertas de stock bajo configurables' : 'Configurable low-stock alerts'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Asigna materiales a máquinas específicas' : 'Assign materials to specific machines'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Valor total del inventario calculado automáticamente' : 'Total inventory value calculated automatically'; ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Projects Module -->
<section class="section" aria-labelledby="feat-projects">
    <div class="container">
        <div class="feature-showcase">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/projects.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Gestión de proyectos' : 'Project management'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-project-diagram"></i> <span data-translate="feat_projects_title"><?php echo __t('feat_projects_title'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-project-diagram"></i> <?php echo __t('feat_projects_title'); ?></span>
                <h2 class="feature-showcase__title" id="feat-projects" data-translate="feat_projects_title"><?php echo __t('feat_projects_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="feat_projects_desc"><?php echo __t('feat_projects_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? '5 etapas: Cotizado → Generado → En Progreso → Enviado → Entregado' : '5 stages: Quoted → Generated → In Progress → Sent → Delivered'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Monto pagado y saldo pendiente en tiempo real' : 'Real-time amount paid vs. remaining balance'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Generación de cotizaciones PDF con logo de empresa' : 'PDF quote generation with company logo'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Plantillas de proyectos para trabajo repetitivo' : 'Project templates for repeatable work'; ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Finance Module -->
<section class="section section--alt" aria-labelledby="feat-finance">
    <div class="container">
        <div class="feature-showcase feature-showcase--reverse">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/finance.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Finanzas y contabilidad' : 'Finance and accounting'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-chart-line"></i> <span data-translate="feat_finance_title"><?php echo __t('feat_finance_title'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-chart-pie"></i> <?php echo __t('feat_finance_title'); ?></span>
                <h2 class="feature-showcase__title" id="feat-finance" data-translate="feat_finance_title"><?php echo __t('feat_finance_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="feat_finance_desc"><?php echo __t('feat_finance_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Costos por pagar y cuentas por cobrar con distribución proporcional' : 'Costs to pay and accounts receivable with proportional distribution'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Ingresos, gastos y beneficio total' : 'Income, expenses, and total profit'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Beneficio proyectado y resumen de ganancias' : 'Projected profit and earnings summary'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Gráficos de resumen de ingresos y desglose de gastos' : 'Revenue overview and expense breakdown charts'; ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Calendar Module -->
<section class="section" aria-labelledby="feat-calendar">
    <div class="container">
        <div class="feature-showcase">
            <div class="feature-showcase__media">
                <img src="<?php echo esc_url($img . '/calendar.png'); ?>"
                     alt="<?php echo $lang==='es' ? 'Calendario y programación' : 'Calendar and scheduling'; ?>"
                     class="feature-showcase__screenshot" width="560" height="380" loading="lazy">
                <div class="feature-showcase__badge"><i class="fas fa-calendar-alt"></i> <span data-translate="feat_calendar_title"><?php echo __t('feat_calendar_title'); ?></span></div>
            </div>
            <div class="feature-showcase__content">
                <span class="feature-showcase__tag"><i class="fas fa-calendar-alt"></i> <?php echo __t('feat_calendar_title'); ?></span>
                <h2 class="feature-showcase__title" id="feat-calendar" data-translate="feat_calendar_title"><?php echo __t('feat_calendar_title'); ?></h2>
                <p class="feature-showcase__desc" data-translate="feat_calendar_desc"><?php echo __t('feat_calendar_desc'); ?></p>
                <ul class="feature-showcase__bullets">
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Vista mensual de entregas y eventos de proyectos' : 'Monthly view of project deliveries and events'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Sincronización con Google Calendar / Gmail' : 'Sync with Google Calendar / Gmail'; ?></span></li>
                    <li class="feature-showcase__bullet"><i class="fas fa-check-circle"></i><span><?php echo $lang==='es' ? 'Programa fechas de entrega directamente desde proyectos' : 'Schedule delivery dates directly from projects'; ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-banner">
    <div class="container">
        <div class="cta-banner__inner">
            <h2 class="cta-banner__title" data-translate="cta_title"><?php echo __t('cta_title'); ?></h2>
            <p class="cta-banner__desc" data-translate="cta_desc"><?php echo __t('cta_desc'); ?></p>
            <div class="cta-banner__btns">
                <a href="<?php echo esc_url($levels_url); ?>" class="btn btn-white btn-lg" data-translate="cta_button">
                    <i class="fas fa-rocket"></i> <?php echo __t('cta_button'); ?>
                </a>
                <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/contact-us/'))); ?>" class="btn btn-outline-white btn-lg" data-translate="contact_us">
                    <?php echo __t('contact_us'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

</main>
<?php get_footer(); ?>
