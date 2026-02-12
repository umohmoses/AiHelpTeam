<?php $page = 'details_of_collection'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'collection_navigation.php'; ?>
    <div class="col-sm-12">
    <div class="card mb-3">
        <div class="card-header"><?php echo label('overview'); ?></div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <tr>
                    <th><?php echo label('name'); ?></th>
                    <td><?php echo $data['collection']->collection_name; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('slug'); ?></th>
                    <td><?php echo $data['collection']->collection_slug; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('added_by'); ?></th>
                    <td><?php echo user($data['collection']->collection_added_by)->username; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('date_added'); ?></th>
                    <td><?php echo dateTimeFormat($data['collection']->collection_date_added); ?></td>
                </tr>
            </table>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>