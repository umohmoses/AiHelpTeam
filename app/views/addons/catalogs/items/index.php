<?php $page = 'catalog_items'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['citems'])) { ?>
    <?php $rows = start_paging($data['citems']); ?>
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th><?php echo label('item_name'); ?></th>
            <th><?php echo label('quantity'); ?></th>
            <th><?php echo label('cost'); ?></th>
            <th><?php echo label('collection'); ?></th>
            <th><?php echo label('added_by'); ?></th>
            <th><?php echo label('status'); ?></th>
            <th><?php echo label('date_added'); ?></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $item) { ?>
            <tr>
                <td><?php echo n_link('catalogs', 'item', $item->citem_id, $item->citem_name); ?></td>
                <td><?php echo $item->citem_quantity; ?></td>
                <td><?php echo user(user_id())->default_currency.number_format($item->citem_cost, 2); ?></td>
                <td><?php echo !empty($item->collection_id) ? n_link('catalogs', 'collection', $item->collection_id, collection($item->collection_id)->collection_name) : null; ?></td>
                <td><?php echo user($item->citem_added_by)->username; ?></td>
                <td><?php echo status_label(item_status($item->citem_status_id)->item_status_colour, item_status($item->citem_status_id)->item_status_name); ?></td>
                <td><?php echo dateTimeFormat($item->citem_date_added); ?></td>
                <td align="right">
                    <?php echo fa_link('catalogs', 'edit', $item->citem_id, 'pencil'); ?>
                    <?php echo fa_link('catalogs', 'delete', $item->citem_id, 'times'); ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <?php echo close_paging($data['citems']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>