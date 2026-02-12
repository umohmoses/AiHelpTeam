<?php $page = 'cancel_order'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'order_navigation.php'; ?>
    <form action="<?php echo URLROOT; ?>/catalogs/cancel_order/<?php echo $data['order']->corder_id; ?>" method="post"
          autocomplete="off" enctype="multipart/form-data">
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><?php echo label('cancel_reason'); ?> <span
                                class="symbol required"></span></label>
                    <textarea class="form-control mceEditor"
                              name="corder_cancel_reason"><?php echo $data['order']->corder_cancel_reason; ?></textarea>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary btn-wide float-end" type="submit">
                        <?php echo label('cancel_order'); ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>