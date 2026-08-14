<?php
/**
 * Template Name: Help Videos Page
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
get_header();
$lang = makerbud_determine_language();
$levels_url = function_exists('pmpro_url') ? pmpro_url('levels') : home_url('/membership-levels/');
$video_base_url = '/wp-content/uploads/helpVideos/';

$videos = array(
    array(
        'id'          => 'getting-started',
        'video_base'  => 'GettingStarted',
        'icon'        => 'fas fa-rocket',
        'title'       => $lang==='es' ? 'Primeros Pasos' : 'Getting Started',
        'desc'        => $lang==='es' ? 'Crea tu cuenta y configura tu perfil de negocio en 3 pasos.' : 'Create your account and set up your business profile in 3 steps.',
    ),
    array(
        'id'          => 'dashboard',
        'video_base'  => 'DashboardOverview',
        'icon'        => 'fas fa-tachometer-alt',
        'title'       => __t('help_dashboard_video'),
        'desc'        => $lang==='es' ? 'Aprende a leer tus KPIs y el gráfico de ingresos.' : 'Learn to read your KPIs and the revenue chart.',
    ),
    array(
        'id'          => 'clients',
        'video_base'  => 'ManagingClients',
        'icon'        => 'fas fa-users',
        'title'       => __t('help_clients_video'),
        'desc'        => $lang==='es' ? 'Cómo agregar, editar y gestionar tus clientes.' : 'How to add, edit, and manage your clients.',
    ),
    array(
        'id'          => 'machines',
        'video_base'  => 'SettingUpMachines',
        'icon'        => 'fas fa-cogs',
        'title'       => __t('help_machines_video'),
        'desc'        => $lang==='es' ? 'Configura tus máquinas con tarifas y mantenimiento.' : 'Set up your machines with rates and maintenance schedules.',
    ),
    array(
        'id'          => 'materials',
        'video_base'  => 'ManagingMaterials',
        'icon'        => 'fas fa-boxes',
        'title'       => __t('help_materials_video'),
        'desc'        => $lang==='es' ? 'Gestiona inventario y alertas de stock bajo.' : 'Manage inventory and low-stock alerts.',
    ),
    array(
        'id'          => 'creating-projects',
        'video_base'  => 'CreatingProjects',
        'icon'        => 'fas fa-plus-circle',
        'title'       => __t('help_creating_projects_video'),
        'desc'        => $lang==='es' ? 'Aprende a crear nuevos proyectos desde cero.' : 'Learn to create new projects from scratch.',
    ),
    array(
        'id'          => 'managing-templates',
        'video_base'  => 'ManagingTemplates',
        'icon'        => 'fas fa-copy',
        'title'       => __t('help_templates_video'),
        'desc'        => $lang==='es' ? 'Crea proyectos desde plantillas y gestiona tu biblioteca de plantillas.' : 'Create projects from templates and manage your template library.',
    ),
    array(
        'id'          => 'managing-projects',
        'video_base'  => 'ManagingProjects',
        'icon'        => 'fas fa-tasks',
        'title'       => __t('help_managing_projects_video'),
        'desc'        => $lang==='es' ? 'Gestiona etapas, rastrea pagos y actualiza estados.' : 'Manage stages, track payments, and update statuses.',
    ),
    array(
        'id'          => 'finance',
        'video_base'  => 'FinanceAndAccounting',
        'icon'        => 'fas fa-chart-pie',
        'title'       => __t('help_finance_video'),
        'desc'        => $lang==='es' ? 'Rastrea costos por pagar, cuentas por cobrar y beneficio total.' : 'Track costs to pay, accounts receivable, and total profit.',
    ),
    array(
        'id'          => 'calendar',
        'video_base'  => 'CalendarAndScheduling',
        'icon'        => 'fas fa-calendar-alt',
        'title'       => __t('help_calendar_video'),
        'desc'        => $lang==='es' ? 'Programa entregas y sincroniza con Gmail.' : 'Schedule deliveries and sync with Gmail.',
    ),
    array(
        'id'          => 'profile',
        'video_base'  => 'ProfileAndSettings',
        'icon'        => 'fas fa-user-cog',
        'title'       => __t('help_profile_video'),
        'desc'        => $lang==='es' ? 'Configura moneda, tasas, impuestos y logo de empresa.' : 'Set up currency, rates, tax, and company logo.',
    ),
);
?>
<main id="main-content">

<div class="page-banner">
    <div class="container">
        <div class="page-banner__inner">
            <div class="page-banner__breadcrumb">
                <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/'))); ?>" data-translate="nav_home"><?php echo __t('nav_home'); ?></a>
                <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                <span data-translate="nav_help"><?php echo __t('nav_help'); ?></span>
            </div>
<?php
$help_title = $lang === 'es' ? 'Videos de ayuda y guías rápidas' : 'Help Videos & Quick Guides';
$help_subtitle = $lang === 'es' ? 'Estamos agregando videos paso a paso. Mientras tanto, usá las guías rápidas de abajo para aprender el flujo principal de MakerBud.' : 'We are adding step-by-step videos. In the meantime, use the quick guides below to learn the core MakerBud workflow.';
?>
            <h1 class="page-banner__title"><?php echo esc_html($help_title); ?></h1>
            <p class="page-banner__subtitle"><?php echo esc_html($help_subtitle); ?></p>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container">

        <div class="video-grid" id="video-grid" data-video-base-url="<?php echo esc_attr($video_base_url); ?>" data-current-lang="<?php echo esc_attr($lang); ?>">
            <?php foreach ($videos as $v) :
                $video_filename = $v['video_base'] . '_' . strtoupper($lang) . '.mp4';
                $video_url = $video_base_url . $video_filename;
            ?>
            <article class="video-card"
                     id="<?php echo esc_attr($v['id']); ?>"
                     data-video-base="<?php echo esc_attr($v['video_base']); ?>">
                <div class="video-card__embed">
                    <!-- Video Available State -->
                    <button type="button"
                       class="video-card__play-btn video-card__play-link"
                       data-video-url="<?php echo esc_attr($video_url); ?>"
                       aria-label="<?php echo esc_attr($lang==='es' ? 'Ver video: ' . $v['title'] : 'Watch video: ' . $v['title']); ?>"
                       style="display:none;width:100%;height:100%;background:linear-gradient(135deg,#667eea22,#764ba222);align-items:center;justify-content:center;flex-direction:column;gap:10px;padding:24px;text-align:center;text-decoration:none;cursor:pointer;border:none;">
                        <div style="width:60px;height:60px;border-radius:50%;background:var(--clr-grad);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(102,126,234,.4);transition:transform .2s ease,box-shadow .2s ease;">
                            <i class="fas fa-play" style="color:#fff;font-size:1.2rem;margin-left:4px;"></i>
                        </div>
                        <span class="video-card__action-text" style="font-size:.85rem;color:var(--clr-primary);font-weight:600;" data-translate="watch_video">
                            <?php echo __t('watch_video'); ?>
                        </span>
                    </button>
                    <!-- Video Coming Soon State -->
                    <div class="video-card__coming-soon" style="width:100%;height:100%;background:linear-gradient(135deg,#667eea22,#764ba222);display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;padding:24px;text-align:center;opacity:.7;">
                        <div style="width:60px;height:60px;border-radius:50%;background:var(--clr-muted);display:flex;align-items:center;justify-content:center;opacity:.6;">
                            <i class="fas fa-play" style="color:#fff;font-size:1.2rem;margin-left:4px;opacity:.5;"></i>
                        </div>
                        <span class="video-card__action-text" style="font-size:.85rem;color:var(--clr-muted);font-weight:600;" data-translate="video_coming_soon">
                            <?php echo __t('video_coming_soon'); ?>
                        </span>
                    </div>
                </div>
                <div class="video-card__body">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                        <div style="width:28px;height:28px;border-radius:6px;background:rgba(102,126,234,.1);display:flex;align-items:center;justify-content:center;color:var(--clr-primary);font-size:.8rem;">
                            <i class="<?php echo esc_attr($v['icon']); ?>"></i>
                        </div>
                        <h3 class="video-card__title" style="margin:0;"><?php echo esc_html($v['title']); ?></h3>
                    </div>
                    <p class="video-card__desc"><?php echo esc_html($v['desc']); ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:48px;text-align:center;padding:48px 24px;background:var(--clr-card);border:1px solid var(--clr-border);border-radius:var(--radius-xl);">
            <h2 style="margin-bottom:12px;" data-translate="not_sure_title"><?php echo __t('not_sure_title'); ?></h2>
            <p style="margin-bottom:24px;max-width:520px;margin-inline:auto;" data-translate="not_sure_desc"><?php echo __t('not_sure_desc'); ?></p>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/contact-us/'))); ?>" class="btn btn-primary" data-translate="contact_us">
                    <i class="fas fa-envelope"></i> <?php echo __t('contact_us'); ?>
                </a>
                <a href="<?php echo esc_url($levels_url); ?>" class="btn btn-secondary" data-translate="cta_button">
                    <?php echo __t('cta_button'); ?>
                </a>
            </div>
        </div>

    </div>
</div>

<!-- Video Modal -->
<div id="video-modal" class="video-modal" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr($lang==='es' ? 'Reproductor de video' : 'Video player'); ?>">
    <div class="video-modal__overlay"></div>
    <div class="video-modal__content">
        <button class="video-modal__close" aria-label="<?php echo esc_attr($lang==='es' ? 'Cerrar video' : 'Close video'); ?>">
            <i class="fas fa-times"></i>
        </button>
        <div class="video-modal__player">
            <video id="modal-video" controls playsinline preload="metadata" style="width: 100%; height: 100%; max-height: 80vh;">
                <source src="" type="video/mp4">
                <p><?php echo $lang==='es' ? 'Tu navegador no soporta video HTML5.' : 'Your browser does not support HTML5 video.'; ?></p>
            </video>
        </div>
        <div class="video-modal__quality-selector">
            <label for="video-quality" data-translate="video_quality_label"><?php echo __t('video_quality_label'); ?></label>
            <select id="video-quality" class="video-quality-select">
                <option value="1080" selected>1080p</option>
                <option value="720">720p</option>
                <option value="480">480p</option>
                <option value="360">360p</option>
                <option value="240">240p</option>
            </select>
        </div>
    </div>
</div>

</main>
<?php get_footer(); ?>
