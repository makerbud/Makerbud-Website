<?php
/**
 * PMPro Cancel Page Override — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
$lang = makerbud_determine_language();
$membership = pmpro_getMembershipLevelForUser(get_current_user_id());
?>
<div class="pmpro-page pmpro-cancel">

    <div class="pmpro-cancel__header">
        <div class="pmpro-cancel__icon"><i class="fas fa-exclamation-triangle"></i></div>
        <h1 data-translate="membership_cancel_title"><?php echo __t('membership_cancel_title'); ?></h1>
        <p style="color:var(--clr-muted);max-width:500px;margin:0 auto;">
            <?php echo $lang==='es'
                ? '¿Seguro que quieres cancelar? Perderás el acceso a todas las funciones premium de MakerBud.'
                : 'Are you sure you want to cancel? You will lose access to all MakerBud premium features.'; ?>
        </p>
    </div>

    <?php if ($membership) : ?>
    <div style="max-width:480px;margin:24px auto;padding:20px 24px;background:var(--clr-card);border:1px solid var(--clr-border);border-radius:var(--radius-lg);">
        <p style="font-weight:700;margin-bottom:12px;"><?php echo $lang==='es' ? 'Lo que perderás:' : 'What you\'ll lose:'; ?></p>
        <ul style="list-style:none;padding:0;color:var(--clr-muted);font-size:.9rem;">
            <li style="padding:6px 0;border-bottom:1px solid var(--clr-border);"><i class="fas fa-times" style="color:#ef4444;margin-right:8px;"></i><?php echo $lang==='es' ? 'Acceso a gestión de máquinas y materiales' : 'Access to machine and material management'; ?></li>
            <li style="padding:6px 0;border-bottom:1px solid var(--clr-border);"><i class="fas fa-times" style="color:#ef4444;margin-right:8px;"></i><?php echo $lang==='es' ? 'Generación de cotizaciones y proyectos' : 'Quote and project generation'; ?></li>
            <li style="padding:6px 0;"><i class="fas fa-times" style="color:#ef4444;margin-right:8px;"></i><?php echo $lang==='es' ? 'Seguimiento financiero completo' : 'Full financial tracking'; ?></li>
        </ul>
    </div>
    <?php endif; ?>

    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:8px;">
        <a href="<?php echo esc_url(makerbud_pmpro_url('account')); ?>" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i>
            <?php echo $lang==='es' ? 'Mantener mi membresía' : 'Keep my membership'; ?>
        </a>
    </div>

    <div style="margin-top:20px;">
        <?php do_action('pmpro_cancel_boxes'); ?>
    </div>

</div>
