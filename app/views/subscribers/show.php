<?php $page = 'details_of_subscriber'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require APPROOT . '/views/subscribers/subscriber_nav.php'; ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('overview'); ?></div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('email'); ?></th>
                        <td><?php echo $data['subscriber']->subscriber_email; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('date_added'); ?></th>
                        <td><?php echo dateTimeFormat($data['subscriber']->subscriber_date_added); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>