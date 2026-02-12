<?php $page = 'details_of_link'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'link_navigation.php'; ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('link'); ?></th>
                        <td><?php echo $data['chat_link']->chat_link; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('status'); ?></th>
                        <td><?php echo $data['chat_link']->chat_file_output_status; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('size'); ?></th>
                        <td><?php echo customFileSize($data['chat_link']->chat_file_size); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>