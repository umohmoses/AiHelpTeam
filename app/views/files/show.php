<?php $page = 'details_of_file'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'file_navigation.php'; ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('file'); ?></th>
                        <td><?php echo $data['chat_file']->chat_file; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('file_id'); ?></th>
                        <td><?php echo $data['chat_file']->chat_file_output_id; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('status'); ?></th>
                        <td><?php echo $data['chat_file']->chat_file_output_status; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('size'); ?></th>
                        <td><?php echo customFileSize($data['chat_file']->chat_file_size); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>