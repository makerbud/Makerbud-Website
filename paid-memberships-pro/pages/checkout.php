<?php
/**
 * PMPro Checkout Page Override — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
$lang = makerbud_determine_language();
?>
<div class="pmpro-page pmpro-checkout">

    <div class="pmpro-checkout__header">
        <div class="pmpro-checkout__icon"><i class="fas fa-lock"></i></div>
        <h1 data-translate="membership_checkout_title"><?php echo __t('membership_checkout_title'); ?></h1>
        <p style="color:var(--clr-muted);font-size:.9rem;">
            <?php echo $lang==='es' ? 'Proceso de pago seguro' : 'Secure checkout process'; ?>
            <i class="fas fa-shield-alt" style="color:#22c55e;margin-left:6px;"></i>
        </p>
    </div>

    <div class="pmpro-checkout__trust">
        <span><i class="fas fa-lock"></i> <?php echo $lang==='es' ? 'SSL Seguro' : 'SSL Secure'; ?></span>
        <span><i class="fas fa-undo"></i> <?php echo $lang==='es' ? 'Cancela cuando quieras' : 'Cancel anytime'; ?></span>
        <span><i class="fas fa-cloud"></i> <?php echo $lang==='es' ? 'Acceso inmediato' : 'Instant access'; ?></span>
    </div>

    <?php
    // Output PMPro's default checkout form if function exists
    if (function_exists('pmpro_getCheckoutForm')) {
        echo pmpro_getCheckoutForm();
    } else {
        // Fallback: include default PMPro checkout template
        $default_template = PMPRO_DIR . '/pages/checkout.php';
        if (file_exists($default_template)) {
            include $default_template;
        }
    }
    ?>

</div>
