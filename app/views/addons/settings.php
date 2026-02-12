<?php $page = 'addon_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<form action="<?php echo URLROOT; ?>/addons/settings/<?php echo $data['addon']->addon_id; ?>" method="post" autocomplete="off"
      enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-header">
                    <?php echo label('instagram_settings'); ?>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><?php echo label('instagram_app_id'); ?></label>
                        <textarea class="form-control"
                                name="instagram_app_id"><?php echo getOption('instagram_app_id'); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo label('instagram_app_secret'); ?></label>
                        <textarea class="form-control"
                                name="instagram_app_secret"><?php echo getOption('instagram_app_secret'); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label><?php echo label('instagram_callback'); ?>
                            <a href="#" title="<?php echo label('description'); ?>"
                                data-bs-toggle="popover" data-bs-trigger="hover"
                                data-bs-content="<?php echo label('add_to_instagram_account'); ?>">
                                <i class="fa-solid fa-question"></i></a>
                        </label>
                        <div class="input-group">
                            <input type="url" id="instagram_callback" name="instagram_callback"
                                    value="<?php echo URLROOT.'/users/instagram_callback'; ?>" class="form-control"/>
                            <span class="input-group-text" onclick="clickToCopy()"><i class="fa-solid fa-copy"></i></span>
                        </div>
                    </div>
                </div>
            </div>

    <div class="card mb-3">
            <div class="card-body">
                <div class="form-group mb-3">
                    <label><?php echo label('instagram_webhook_listener'); ?>
                        <a href="#" title="<?php echo label('description'); ?>"
                           data-bs-toggle="popover" data-bs-trigger="hover"
                           data-bs-content="<?php echo label('add_to_instagram_account'); ?>">
                            <i class="fa-solid fa-question"></i></a>
                    </label>
                    <div class="input-group">
                        <input type="url" id="instagram_webhook_listener" name="instagram_webhook_listener"
                               value="<?php echo URLROOT.'/instagrams/instagram_webhook_listener/'.$data['user']->user_uid; ?>" class="form-control"/>
                        <span class="input-group-text" onclick="clickToCopy()"><i class="fa-solid fa-copy"></i></span>
                    </div>
                </div>

				<div class="form-group mb-3">
                        <label><?php echo label('instagram_webhook_verify_token'); ?></label>
                        <div class="input-group">
                        <input type="text" id="instagram_webhook_verify_token" name="instagram_webhook_verify_token" value="<?php echo $data['user']->instagram_webhook_verify_token; ?>" class="form-control" required/>
                        <span class="input-group-text" onclick="clickToCopyToken()"><i class="fa-solid fa-copy"></i></span>
                </div>
                </div>
                    <div class="form-group mb-3">
                        <label><?php echo label('instagram_api_version'); ?></label>
                        <select id="instagram_api_version" name="instagram_api_version" class="form-select" required>
							<option></option>
                        <?php for($v = 16; $v <= 22; $v++){ ?>
							<option value="<?php echo 'v'.$v.'.0'; ?>" <?php if('v'.$v.'.0'==$data['user']->instagram_api_version){ echo 'selected'; } ?>><?php echo 'v'.$v.'.0'; ?></option>
						<?php } ?>
                        </select>
                    </div>
                    </div>
                    </div>
        </div>

        <div class="col-md-12">
            <div class="form-group mb-3">
                <button class="btn btn-primary btn-wide float-end" type="submit">
                    <?php echo label('update_addon_settings'); ?>
                </button>
            </div>
        </div>
    </div>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>