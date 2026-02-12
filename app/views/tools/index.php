<?php $page = 'tools'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['tools'])) { ?>
    <?php $rows = start_paging($data['tools']); ?>
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th><?php echo label('name'); ?></th>
            <th><?php echo label('description'); ?></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $tool) { ?>
            <tr>
                <td><?php echo n_link('tools', 'show', $tool->tool_id, $tool->tool_name); ?></td>
                <td><?php echo $tool->tool_description; ?></td>
                <td class="text-end">
                    <?php echo fa_link('tools', 'edit', $tool->tool_id, 'pencil'); ?>
                    <?php echo fa_link('tools', 'delete', $tool->tool_id, 'times'); ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <?php echo close_paging($data['tools']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
