<?php
/**
 * PMPro Invoice Page Override — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
$lang = makerbud_determine_language();
$user = wp_get_current_user();
?>
<div class="pmpro-page pmpro-invoice">

    <div class="pmpro-invoice__header">
        <div class="pmpro-invoice__header-inner">
            <div>
                <h1 class="pmpro-invoice__title">
                    <i class="fas fa-receipt" style="color:var(--clr-primary);margin-right:10px;"></i>
                    <?php echo $lang==='es' ? 'Historial de Pagos' : 'Payment History'; ?>
                </h1>
                <p class="pmpro-invoice__sub">
                    <?php echo $lang==='es'
                        ? 'Registro completo de pagos de tu membresía.'
                        : 'Complete payment record for your membership.'; ?>
                </p>
            </div>
            <div class="pmpro-invoice__header-actions">
                <a href="<?php echo esc_url(makerbud_pmpro_url('account')); ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i>
                    <?php echo $lang==='es' ? 'Mi Cuenta' : 'My Account'; ?>
                </a>
                <a href="<?php echo esc_url(makerbud_pmpro_url('billing')); ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-credit-card"></i>
                    <?php echo $lang==='es' ? 'Método de Pago' : 'Payment Method'; ?>
                </a>
            </div>
        </div>
    </div>

    <?php
    if (function_exists('pmpro_getMemberOrdersForUser')) {
        $orders = pmpro_getMemberOrdersForUser(get_current_user_id(), 'success', 20);
        if ($orders) : ?>
        <div class="pmpro-invoice__table-wrap">
            <table class="pmpro-invoice__table">
                <thead>
                    <tr>
                        <th><?php echo $lang==='es' ? 'Orden #' : 'Order #'; ?></th>
                        <th><?php echo $lang==='es' ? 'Plan' : 'Plan'; ?></th>
                        <th><?php echo $lang==='es' ? 'Fecha' : 'Date'; ?></th>
                        <th><?php echo $lang==='es' ? 'Monto' : 'Amount'; ?></th>
                        <th><?php echo $lang==='es' ? 'Estado' : 'Status'; ?></th>
                        <th><?php echo $lang==='es' ? 'Detalle' : 'Detail'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order) :
                        $status_class = $order->status === 'success' ? 'badge-success' : 'badge-pending';
                        $status_label = $order->status === 'success'
                            ? ($lang==='es' ? 'Completado' : 'Paid')
                            : ucfirst($order->status);
                        $level = pmpro_getLevel($order->membership_id);
                        $level_name = $level ? $level->name : ($lang==='es' ? 'Desconocido' : 'Unknown');
                    ?>
                    <tr>
                        <td><strong>#<?php echo esc_html($order->code); ?></strong></td>
                        <td><?php echo esc_html($level_name); ?></td>
                        <td><?php echo date_i18n(get_option('date_format'), strtotime($order->timestamp)); ?></td>
                        <td><strong>$<?php echo esc_html(number_format((float)$order->total, 2)); ?></strong></td>
                        <td><span class="pmpro-status-badge <?php echo esc_attr($status_class); ?>"><?php echo esc_html($status_label); ?></span></td>
                        <td>
                            <a href="<?php echo esc_url(add_query_arg(array('invoice' => $order->code, 'lang' => $lang), makerbud_pmpro_url('invoice'))); ?>" class="pmpro-invoice__link">
                                <?php echo $lang==='es' ? 'Ver' : 'View'; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else : ?>
        <div class="pmpro-invoice__empty">
            <i class="fas fa-file-invoice-dollar"></i>
            <p><?php echo $lang==='es' ? 'No tienes pagos registrados todavía.' : 'No payment records found yet.'; ?></p>
            <a href="<?php echo esc_url(makerbud_pmpro_url('levels')); ?>" class="btn btn-primary btn-sm">
                <?php echo $lang==='es' ? 'Ver Planes' : 'View Plans'; ?>
            </a>
        </div>
        <?php endif;
    } else {
        do_action('pmpro_invoice_boxes');
    }
    ?>

</div>
