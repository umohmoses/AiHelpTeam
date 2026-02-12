<?php $page = 'add_department'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/catalogs/add_department" method="post" autocomplete="off"
          enctype="multipart/form-data">
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><?php echo label('department_name'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text"
                           value="<?php echo !empty($data['department_name']) ? $data['department_name'] : ''; ?>"
                           class="form-control" id="department_name" name="cdepartment_name">
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('department_email'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text"
                           value="<?php echo !empty($data['department_email']) ? $data['department_email'] : ''; ?>"
                           class="form-control" id="department_email" name="cdepartment_email">
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('department_phone'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text"
                           value="<?php echo !empty($data['department_phone']) ? $data['department_phone'] : ''; ?>"
                           class="form-control" id="department_phone" name="cdepartment_phone">
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('department_description'); ?> <span
                                class="symbol required"></span></label>
                    <textarea class="form-control ckEditor" id="department_description" name="cdepartment_description"><?php echo !empty($data['department_description']) ? $data['department_description'] : ''; ?></textarea>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary btn-wide float-end" type="submit">
                        <?php echo label('add_department'); ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>