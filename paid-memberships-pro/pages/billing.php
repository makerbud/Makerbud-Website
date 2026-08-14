<?php
/**
 * PMPro Billing Page Override — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
$lang = makerbud_determine_language();
?>
<div class="pmpro-page pmpro-billing">

    <div class="pmpro-billing__header">
        <div class="pmpro-billing__icon"><i class="fas fa-credit-card"></i></div>
        <h1 data-translate="membership_billing_title"><?php echo __t('membership_billing_title'); ?></h1>
        <p style="color:var(--clr-muted);font-size:.9rem;">
            <?php echo $lang==='es'
                ? 'Actualiza tu método de pago de forma segura.'
                : 'Securely update your payment method.'; ?>
        </p>
    </div>

    <div class="pmpro-billing__trust">
        <span><i class="fas fa-lock"></i> <?php echo $lang==='es' ? 'Datos cifrados' : 'Encrypted data'; ?></span>
        <span><i class="fas fa-shield-alt"></i> <?php echo $lang==='es' ? 'Pago seguro' : 'Secure payment'; ?></span>
    </div>

    <?php do_action('pmpro_billing_boxes'); ?>

</div>
