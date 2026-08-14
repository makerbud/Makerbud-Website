<?php
/**
 * PMPro Confirmation Page Override — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
$lang = makerbud_determine_language();
$app_url = 'https://app.makerbud.net';
$membership = pmpro_getMembershipLevelForUser(get_current_user_id());
?>
<div class="pmpro-page pmpro-confirmation">

    <div class="pmpro-confirmation__icon">
        <i class="fas fa-check-circle"></i>
    </div>
    <h1 class="pmpro-confirmation__title" data-translate="membership_confirmation_title">
        <?php echo __t('membership_confirmation_title'); ?>
    </h1>
    <?php if ($membership) : ?>
    <p class="pmpro-confirmation__plan">
        <?php echo $lang==='es' ? 'Tu plan' : 'Your plan'; ?>:
        <strong><?php echo esc_html($membership->name); ?></strong>
        <?php echo $lang==='es' ? 'está activo.' : 'is now active.'; ?>
    </p>
    <?php endif; ?>
    <p class="pmpro-confirmation__desc" style="color:var(--clr-muted);max-width:480px;margin:0 auto 28px;">
        <?php echo $lang==='es'
            ? 'Tu membresía está activa. Ya puedes acceder a la aplicación MakerBud y comenzar a gestionar tu negocio.'
            : 'Your membership is active. You can now access the MakerBud app and start managing your business.'; ?>
    </p>

    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="<?php echo esc_url($app_url); ?>" class="btn btn-primary btn-lg" target="_blank" rel="noopener">
            <i class="fas fa-rocket"></i>
            <?php echo $lang==='es' ? 'Ir a la App' : 'Open App'; ?>
        </a>
        <a href="<?php echo esc_url(makerbud_pmpro_url('account')); ?>" class="btn btn-secondary btn-lg">
            <i class="fas fa-id-card"></i>
            <?php echo $lang==='es' ? 'Mi Cuenta' : 'My Account'; ?>
        </a>
    </div>

    <div style="margin-top:32px;padding:20px 24px;background:var(--clr-card);border:1px solid var(--clr-border);border-radius:var(--radius-lg);max-width:500px;margin-inline:auto;text-align:left;">
        <p style="font-weight:700;margin-bottom:12px;">
            <?php echo $lang==='es' ? '¿Primeros pasos recomendados:' : 'Recommended first steps:'; ?>
        </p>
        <ol style="padding-left:18px;color:var(--clr-muted);font-size:.9rem;line-height:1.8;">
            <li><?php echo $lang==='es' ? 'Configura tu perfil de negocio (nombre, logo, moneda)' : 'Set up your business profile (name, logo, currency)'; ?></li>
            <li><?php echo $lang==='es' ? 'Agrega tus máquinas y materiales' : 'Add your machines and materials'; ?></li>
            <li><?php echo $lang==='es' ? 'Agrega tu primer cliente' : 'Add your first client'; ?></li>
            <li><?php echo $lang==='es' ? 'Crea tu primera cotización de proyecto' : 'Create your first project quote'; ?></li>
        </ol>
    </div>

</div>
