<?php $page = 'details_of_tool'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'tool_navigation.php'; ?>
<div class="col-md-6">
    <div class="main-card mb-3 card">
        <div class="card-header"><?php echo label('overview'); ?></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('name'); ?></th>
                        <td><?php echo $data['tool']->tool_name; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('description'); ?></th>
                        <td><?php echo html_decode($data['tool']->tool_description); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('added_by'); ?></th>
                        <td><?php echo user($data['tool']->tool_added_by)->username; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('date_added'); ?></th>
                        <td><?php echo dateTimeFormat($data['tool']->tool_date_added); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="main-card mb-3 card">
        <div class="card-header"><?php echo label('endpoint'); ?></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('url'); ?></th>
                        <td><?php echo $data['tool']->tool_endpoint_url; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('authorization'); ?></th>
                        <td><?php echo html_decode($data['tool']->tool_endpoint_authorization); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('content_type'); ?></th>
                        <td><?php echo $data['tool']->tool_endpoint_content_type; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('method'); ?></th>
                        <td><?php echo $data['tool']->tool_endpoint_method; ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="col-md-12">
    <div class="main-card mb-3 card">
        <div class="card-header"> <?php echo label('fields'); ?></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('label'); ?></th>
                        <th><?php echo label('name'); ?> / <?php echo label('id'); ?></th>
                        <th><?php echo label('input_type'); ?></th>
                        <th><?php echo label('placeholder'); ?></th>
                        <th><?php echo label('required'); ?></th>
                        <th><?php echo label('options'); ?></th>
                        <th></th>
                    </tr>
                    <?php foreach (tool_fields($data['tool']->tool_id) as $field) { ?>
                        <tr>
                            <td><?php echo $field->tool_field_label; ?></td>
                            <td><?php echo $field->tool_field_name; ?></td>
                            <td><?php echo $field->tool_field_type; ?></td>
                            <td><?php echo $field->tool_field_placeholder; ?></td>
                            <td><?php echo yes_no_label($field->tool_field_required); ?></td>
                            <td><?php echo $field->tool_field_options; ?></td>
                            <td><a href="<?php echo URLROOT.'/tools/delete_field/'.$field->tool_field_id; ?>"><i class="fa-solid fa-trash text-danger"></i></a></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>