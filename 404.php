<?php
/**
 * 404 Template
 * 
 * @package MakerBud
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="site-main has-banner">

    <div class="page-banner">
        <div class="container">
            <div class="page-banner__inner">
                <div class="page-banner__breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo __t('nav_home'); ?></a>
                    <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                    <span>404</span>
                </div>
                <h1 class="page-banner__title"><?php echo __t('page_not_found'); ?></h1>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container">
            <div class="content-shell error-page">
                <span class="error-page__code">404</span>
                <h2 class="error-page__title" data-translate="page_not_found">
                    <?php echo __t('page_not_found'); ?>
                </h2>
                <p class="error-page__desc" data-translate="page_not_found_message">
                    <?php echo __t('page_not_found_message'); ?>
                </p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary" data-translate="back_home">
                    <i class="fas fa-arrow-left"></i>
                    <?php echo __t('back_home'); ?>
                </a>
            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>
