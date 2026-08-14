<?php
/**
 * Single Post Template
 * Template for individual blog posts
 * 
 * @package MakerBud
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="site-main has-banner">

    <?php while (have_posts()) : the_post(); ?>

    <!-- Gradient banner with post title -->
    <div class="page-banner">
        <div class="container">
            <div class="page-banner__inner">
                <div class="page-banner__breadcrumb">
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/'))); ?>"><?php echo __t('nav_home'); ?></a>
                    <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                    <span><?php the_title(); ?></span>
                </div>
                <h1 class="page-banner__title"><?php the_title(); ?></h1>
                <div class="post-meta" style="margin-top:14px;">
                    <span><i class="fas fa-calendar"></i> <?php echo get_the_date(); ?></span>
                    <span><i class="fas fa-user"></i> <?php the_author(); ?></span>
                    <?php if (has_category()) : ?>
                        <span><i class="fas fa-folder"></i> <?php the_category(', '); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Post body -->
    <div class="page-body">
        <div class="container">
            <article id="post-<?php the_ID(); ?>" <?php post_class('content-shell'); ?>>

                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large', array('class' => 'post-featured-image')); ?>
                <?php endif; ?>

                <div class="page-content">
                    <?php the_content(); ?>
                </div>

                <?php wp_link_pages(array('before' => '<div class="page-links">' . __('Pages:', 'makerbud'), 'after' => '</div>')); ?>

                <?php if (has_tag()) : ?>
                    <div class="post-tags">
                        <?php the_tags('<span class="post-tag">', '</span><span class="post-tag">', '</span>'); ?>
                    </div>
                <?php endif; ?>

                <nav class="post-nav">
                    <div class="post-nav__prev">
                        <?php previous_post_link('%link', '<i class="fas fa-arrow-left"></i> %title'); ?>
                    </div>
                    <div class="post-nav__next">
                        <?php next_post_link('%link', '%title <i class="fas fa-arrow-right"></i>'); ?>
                    </div>
                </nav>
            </article>

            <?php if (comments_open() || get_comments_number()) : comments_template(); endif; ?>
        </div>
    </div>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
