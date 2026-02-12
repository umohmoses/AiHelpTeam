<?php $page = 'edit_collection'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'collection_navigation.php'; ?>
    <form action="<?php echo URLROOT; ?>/catalogs/edit_collection/<?php echo $data['collection']->collection_id; ?>"
          method="POST" autocomplete="off" enctype="multipart/form-data">
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><?php echo label('collection_name'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text" value="<?php echo $data['collection']->collection_name; ?>" class="form-control"
                           id="collection_name" name="collection_name">
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('status'); ?> </label>
                    <select data-show-subtext="true" data-live-search="true" class="form-control selectpicker"
                            id="collection_status_id" name="collection_status_id">
                        <option value=""></option>
                        <?php foreach (item_statuses() as $status) { ?>
                            <option value="<?php echo $status->item_status_id; ?>" <?php if ($status->item_status_id == $data['collection']->collection_status_id) {
                                echo 'selected';
                            } ?>><?php echo $status->item_status_name; ?> </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary btn-wide float-end" type="submit">
                        <?php echo label('update_collection'); ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>