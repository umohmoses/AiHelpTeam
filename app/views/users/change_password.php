<?php $page = 'change_password'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/users/change_password" method="post" autocomplete="off"
                      enctype="multipart/form-data">

                    <div class="form-group mb-3">
                        <label class="form-label"><?php echo label('old_password'); ?> <span
                                    class="symbol required"></span></label>
                        <input type="password" id="password" name="old_password" class="form-control" required/>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label"><?php echo label('new_password'); ?> <span
                                    class="symbol required"></span></label>
                        <input type="password" id="password" name="new_password" class="form-control" required/>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label"><?php echo label('confirm_password'); ?> <span
                                    class="symbol required"></span></label>
                        <input type="password" id="password" name="confirm_password" class="form-control" required/>
                    </div>
                    <div class="form-group mb-3">
                        <button class="btn btn-primary btn-wide float-end" type="submit">
                            <?php echo label('change_password'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>