<?php $page = 'details_of_department'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'department_navigation.php'; ?>
    <div class="col-sm-12">
    <div class="card mb-3">
        <div class="card-header"><?php echo label('overview'); ?></div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <tr>
                    <th><?php echo label('name'); ?></th>
                    <td><?php echo $data['department']->cdepartment_name; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('email'); ?></th>
                    <td><?php echo $data['department']->cdepartment_email; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('phone'); ?></th>
                    <td><?php echo $data['department']->cdepartment_phone; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('description'); ?></th>
                    <td><?php echo $data['department']->cdepartment_description; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('date_added'); ?></th>
                    <td><?php echo dateTimeFormat($data['department']->cdepartment_date_added); ?></td>
                </tr>
            </table>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>