<form action="<?php echo URLROOT; ?>/packages/edit_feature/<?php echo $data['package_feature']->package_feature_id; ?>"
      method="post" autocomplete="off" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group mb-3">
                <label><?php echo label('package_feature'); ?></label>
                <input type="text" id="package_feature_description" name="package_feature_description"
                       value="<?php echo $data['package_feature']->package_feature_description; ?>" class="form-control"
                       required/>
            </div>
            <div class="form-group mb-3">
                <button class="btn btn-primary btn-wide float-end" type="submit">
                    <?php echo label('update_package_feature'); ?>
                </button>
            </div>
        </div>
    </div>
</form>
