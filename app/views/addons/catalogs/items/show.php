<?php $page = 'details_of_item'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'citem_navigation.php'; ?>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('overview'); ?></div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('name'); ?></th>
                        <td><?php echo $data['citem']->citem_name; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('quantity'); ?></th>
                        <td><?php echo $data['citem']->citem_quantity; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('cost'); ?></th>
                        <td><?php echo user(user_id())->default_currency.number_format($data['citem']->citem_cost, 2); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('collection'); ?></th>
                        <td><?php echo !empty($data['citem']->collection_id) ? collection($data['citem']->collection_id)->collection_name :  null; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('added_by'); ?></th>
                        <td><?php echo user($data['citem']->citem_added_by)->username; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('date_added'); ?></th>
                        <td><?php echo dateTimeFormat($data['citem']->citem_date_added); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('image'); ?></div>
            <div class="card-body">
                <?php echo load_image(URLROOT . '/app' . MEDIA_FOLDER . $data['citem']->citem_image, '100'); ?>
                <form action="<?php echo URLROOT; ?>/catalogs/update_image/<?php echo $data['citem']->citem_id; ?>"
                      method="POST" autocomplete="off" enctype="multipart/form-data">
                    <div class="mb-3 mt-3">
                        <input type="file" name="citem_image" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary float-end" type="submit">
                            <?php echo label('update_image'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('description'); ?></div>
            <div class="card-body">
                <?php echo $data['citem']->citem_description; ?>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>