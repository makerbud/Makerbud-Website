<?php
/**
 * PMPro Account Page Override — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
$lang = makerbud_determine_language();
$membership = pmpro_getMembershipLevelForUser(get_current_user_id());
$app_url = 'https://app.makerbud.net';
?>
<div class="pmpro-page pmpro-account">

    <?php if ($membership) : ?>
    <div class="pmpro-account__hero">
        <div class="pmpro-account__hero-inner">
            <div class="pmpro-account__avatar">
                <?php echo get_avatar(get_current_user_id(), 72, '', '', array('class'=>'pmpro-account__avatar-img')); ?>
            </div>
            <div>
                <h1 class="pmpro-account__name"><?php echo esc_html(wp_get_current_user()->display_name); ?></h1>
                <p class="pmpro-account__plan">
                    <span class="pmpro-badge"><?php echo esc_html($membership->name); ?></span>
                </p>
            </div>
            <a href="<?php echo esc_url($app_url); ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener" style="margin-left:auto;">
                <i class="fas fa-external-link-alt"></i>
                <?php echo $lang==='es' ? 'Ir a la App' : 'Open App'; ?>
            </a>
        </div>
    </div>
    <?php endif; ?>

    <div class="pmpro-account__grid">

        <div class="pmpro-account__card">
            <div class="pmpro-account__card-head">
                <i class="fas fa-id-card"></i>
                <h2><?php echo $lang==='es' ? 'Mi Membresía' : 'My Membership'; ?></h2>
            </div>
            <div class="pmpro-account__card-body">
                <?php if ($membership) : ?>
                    <p><strong><?php echo $lang==='es' ? 'Plan:' : 'Plan:'; ?></strong> <?php echo esc_html($membership->name); ?></p>
                    <?php if ($membership->enddate && $membership->enddate != '0000-00-00 00:00:00') : ?>
                        <p><strong><?php echo $lang==='es' ? 'Vence:' : 'Expires:'; ?></strong> <?php echo date_i18n(get_option('date_format'), strtotime($membership->enddate)); ?></p>
                    <?php else : ?>
                        <p><strong><?php echo $lang==='es' ? 'Estado:' : 'Status:'; ?></strong> <span style="color:#22c55e;"><?php echo $lang==='es' ? 'Activo' : 'Active'; ?></span></p>
                    <?php endif; ?>
                    <a href="<?php echo esc_url(makerbud_pmpro_url('levels')); ?>" class="btn btn-secondary btn-sm" style="margin-top:12px;">
                        <?php echo $lang==='es' ? 'Cambiar Plan' : 'Change Plan'; ?>
                    </a>
                <?php else : ?>
                    <p><?php echo $lang==='es' ? 'No tienes una membresía activa.' : 'You don\'t have an active membership.'; ?></p>
                    <a href="<?php echo esc_url(makerbud_pmpro_url('levels')); ?>" class="btn btn-primary btn-sm" style="margin-top:12px;">
                        <?php echo $lang==='es' ? 'Ver Planes' : 'View Plans'; ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="pmpro-account__card">
            <div class="pmpro-account__card-head">
                <i class="fas fa-user"></i>
                <h2><?php echo $lang==='es' ? 'Mi Perfil' : 'My Profile'; ?></h2>
            </div>
            <div class="pmpro-account__card-body">
                <p><strong><?php echo $lang==='es' ? 'Correo:' : 'Email:'; ?></strong> <?php echo esc_html(wp_get_current_user()->user_email); ?></p>
                <div style="display:flex;flex-direction:column;gap:8px;margin-top:12px;">
                    <a href="<?php echo esc_url(get_edit_profile_url()); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-edit"></i> <?php echo $lang==='es' ? 'Editar Perfil' : 'Edit Profile'; ?>
                    </a>
                    <a href="<?php echo esc_url(wp_lostpassword_url()); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-key"></i> <?php echo $lang==='es' ? 'Cambiar Contraseña' : 'Change Password'; ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="pmpro-account__card">
            <div class="pmpro-account__card-head">
                <i class="fas fa-receipt"></i>
                <h2><?php echo $lang==='es' ? 'Facturas' : 'Invoices'; ?></h2>
            </div>
            <div class="pmpro-account__card-body">
                <a href="<?php echo esc_url(makerbud_pmpro_url('invoice')); ?>" class="btn btn-secondary btn-sm">
                    <?php echo $lang==='es' ? 'Ver Facturas' : 'View Invoices'; ?>
                </a>
                <a href="<?php echo esc_url(makerbud_pmpro_url('billing')); ?>" class="btn btn-secondary btn-sm" style="margin-top:8px;">
                    <?php echo $lang==='es' ? 'Info de Pago' : 'Billing Info'; ?>
                </a>
            </div>
        </div>

        <div class="pmpro-account__card">
            <div class="pmpro-account__card-head">
                <i class="fas fa-play-circle"></i>
                <h2><?php echo $lang==='es' ? 'Acceso Rápido' : 'Quick Access'; ?></h2>
            </div>
            <div class="pmpro-account__card-body">
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <a href="<?php echo esc_url($app_url); ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener">
                        <i class="fas fa-rocket"></i> <?php echo $lang==='es' ? 'Ir a la App' : 'Open App'; ?>
                    </a>
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/help-videos/'))); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-video"></i> <?php echo $lang==='es' ? 'Videos de Ayuda' : 'Help Videos'; ?>
                    </a>
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/contact-us/'))); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-envelope"></i> <?php echo $lang==='es' ? 'Soporte' : 'Support'; ?>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <?php if ($membership) : ?>
    <div style="text-align:center;margin-top:24px;">
        <a href="<?php echo esc_url(makerbud_pmpro_url('cancel')); ?>" class="pmpro-cancel-link">
            <?php echo $lang==='es' ? 'Cancelar Membresía' : 'Cancel Membership'; ?>
        </a>
    </div>
    <?php endif; ?>

</div>
