<?php
/**
 * Page Template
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

    <!-- Gradient banner -->
    <div class="page-banner">
        <div class="container">
            <div class="page-banner__inner">
                <div class="page-banner__breadcrumb">
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/'))); ?>"><?php echo __t('nav_home'); ?></a>
                    <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                    <span><?php the_title(); ?></span>
                </div>
                <h1 class="page-banner__title"><?php the_title(); ?></h1>
            </div>
        </div>
    </div>

    <!-- Page content -->
    <div class="page-body">
        <div class="container">
            <?php while (have_posts()) : the_post(); ?>
                <div class="content-shell">
                    <div class="page-content">
                        <?php the_content(); ?>
                    </div>
                    <?php
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Pages:', 'makerbud'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
                
                <?php
                // If comments are open or we have at least one comment, load up the comment template.
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
                ?>
            <?php endwhile; ?>
        </div>
    </div>

</main>

<?php get_footer(); ?>
