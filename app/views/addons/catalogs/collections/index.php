<?php $page = 'collections'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['collections'])) { ?>
    <?php $rows = start_paging($data['collections']); ?>
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th><?php echo label('collection'); ?></th>
            <th><?php echo label('added_by'); ?></th>
            <th><?php echo label('status'); ?></th>
            <th><?php echo label('date_added'); ?></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $collection) { ?>
            <tr>
                <td><?php echo n_link('catalogs', 'collection', $collection->collection_id, $collection->collection_name); ?></td>
                <td><?php echo user($collection->collection_added_by)->username; ?></td>
                <td><?php echo status_label(item_status($collection->collection_status_id)->item_status_colour, item_status($collection->collection_status_id)->item_status_name); ?></td>
                <td><?php echo dateTimeFormat($collection->collection_date_added); ?></td>
                <td align="right">
                    <?php echo fa_link('catalogs', 'edit_collection', $collection->collection_id, 'pencil'); ?>
                    <?php echo fa_link('catalogs', 'delete_collection', $collection->collection_id, 'times'); ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <?php echo close_paging($data['collections']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>