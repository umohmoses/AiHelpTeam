<?php $page = 'catalog_orders'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['corders'])) { ?>
    <?php $rows = start_paging($data['corders']); ?>
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th><?php echo label('order'); ?></th>
            <th><?php echo label('client'); ?></th>
            <th><?php echo label('user'); ?></th>
            <th><?php echo label('cost'); ?></th>
            <th><?php echo label('status'); ?></th>
            <th><?php echo label('date_added'); ?></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $order) { ?>
            <tr>
                <td><?php echo n_link('catalogs', 'order', $order->corder_id, $order->corder_no); ?></td>
                <td><?php echo $order->firstname.' '.$order->lastname; ?></td>
                <td><?php echo user($order->corder_added_by)->username; ?></td>
                <td><?php echo user($order->corder_added_by)->default_currency.number_format($order->corder_cost, 2); ?></td>
                <td><?php echo status_label(corder_status($order->corder_status_id)->corder_status_colour, corder_status($order->corder_status_id)->corder_status_name); ?></td>
                <td><?php echo dateTimeFormat($order->corder_date_added); ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <?php echo close_paging($data['corders']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
