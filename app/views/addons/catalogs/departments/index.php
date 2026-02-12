<?php $page = 'departments'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['departments'])) { ?>
    <?php $rows = start_paging($data['departments']); ?>
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th><?php echo label('department'); ?></th>
            <th><?php echo label('email'); ?></th>
            <th><?php echo label('phone'); ?></th>
            <th><?php echo label('description'); ?></th>
            <th><?php echo label('date_added'); ?></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $department) { ?>
            <tr>
                <td><?php echo n_link('catalogs', 'department', $department->cdepartment_id, $department->cdepartment_name); ?></td>
                <td><?php echo $department->cdepartment_email; ?></td>
                <td><?php echo $department->cdepartment_phone; ?></td>
                <td><?php echo $department->cdepartment_description; ?></td>
                <td><?php echo dateTimeFormat($department->cdepartment_date_added); ?></td>
                <td align="right">
                    <?php echo fa_link('catalogs', 'edit_department', $department->cdepartment_id, 'pencil'); ?>
                    <?php echo fa_link('catalogs', 'delete_department', $department->cdepartment_id, 'times'); ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <?php echo close_paging($data['departments']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>