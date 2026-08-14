<?php
/**
 * PMPro Membership Levels Page Override — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
$lang = makerbud_determine_language();
$levels = pmpro_getAllLevels(false, true);
?>
<div class="pmpro-page pmpro-levels">

    <div class="text-center" style="margin-bottom:48px;">
        <span class="section-label"><i class="fas fa-tag"></i> <?php echo $lang==='es' ? 'Precios Simples' : 'Simple Pricing'; ?></span>
        <h1 class="section-title" style="margin-top:8px;" data-translate="membership_levels_title"><?php echo __t('membership_levels_title'); ?></h1>
        <p class="section-desc" style="margin:0 auto;" data-translate="pricing_subtitle"><?php echo __t('pricing_subtitle'); ?></p>
    </div>

    <?php echo do_shortcode('[makerbud_pricing]'); ?>

    <?php if (is_user_logged_in()) : ?>
    <div style="text-align:center;margin-top:20px;">
        <a href="<?php echo esc_url(makerbud_pmpro_url('account')); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i>
            <?php echo makerbud_determine_language()==='es' ? 'Volver a Mi Cuenta' : 'Back to My Account'; ?>
        </a>
    </div>
    <?php endif; ?>

    <p class="text-center" style="margin-top:24px;font-size:.88rem;color:var(--clr-muted);" data-translate="pricing_note">
        <?php echo __t('pricing_note'); ?>
    </p>

</div>
