<?php
/**
 * Main Index Template
 * Fallback template when no specific template is found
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

    <!-- Blog banner -->
    <div class="page-banner">
        <div class="container">
            <div class="page-banner__inner">
                <div class="page-banner__breadcrumb">
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/'))); ?>"><?php echo __t('nav_home'); ?></a>
                    <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                    <span><?php echo is_category() ? single_cat_title('', false) : __('Blog', 'makerbud'); ?></span>
                </div>
                <h1 class="page-banner__title">
                    <?php
                    if (is_category()) { single_cat_title(); }
                    elseif (is_tag()) { single_tag_title(); }
                    elseif (is_archive()) { the_archive_title(); }
                    elseif (is_search()) { printf(esc_html__('Search: "%s"', 'makerbud'), get_search_query()); }
                    else { esc_html_e('Latest Posts', 'makerbud'); }
                    ?>
                </h1>
            </div>
        </div>
    </div>

    <!-- Blog body -->
    <div class="page-body">
        <div class="container">
            <?php if (have_posts()) : ?>
                <div class="post-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-card__thumb">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </div>
                            <?php endif; ?>

                            <div class="post-meta" style="font-size:.82rem;margin-bottom:8px;">
                                <span><i class="fas fa-calendar"></i> <?php echo get_the_date(); ?></span>
                                <span><i class="fas fa-user"></i> <?php the_author(); ?></span>
                            </div>

                            <h2 style="margin:0 0 8px;font-size:1.1rem;">
                                <a href="<?php the_permalink(); ?>" style="color:#1d2340;">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <div style="color:#667085;font-size:.93rem;margin-bottom:14px;">
                                <?php the_excerpt(); ?>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="btn-secondary" style="font-size:.88rem;padding:9px 16px;">
                                <?php echo __t('read_more'); ?> <i class="fas fa-arrow-right"></i>
                            </a>
                        </article>
                    <?php endwhile; ?>
                </div>

                <div style="margin-top:28px;">
                    <?php the_posts_pagination(); ?>
                </div>

            <?php else : ?>
                <div class="content-shell error-page">
                    <h2 class="error-page__title" data-translate="no_posts_found">
                        <?php echo __t('no_posts_found'); ?>
                    </h2>
                    <p class="error-page__desc" data-translate="no_posts_message">
                        <?php echo __t('no_posts_message'); ?>
                    </p>
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/'))); ?>" class="btn-primary">
                        <i class="fas fa-arrow-left"></i> <?php echo __t('back_home'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</main>

<?php get_footer(); ?>
