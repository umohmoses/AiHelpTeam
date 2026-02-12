<?php $page = 'add_catalog_item'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/catalogs/add" method="post" autocomplete="off" enctype="multipart/form-data">
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><?php echo label('item_name'); ?>  (max 24 characters) <span
                                class="symbol required"></span> <span id="charCount">0 / 24</span> </label>
                    <input type="text" value="<?php echo $data['citem_name'] ?? ''; ?>"
                           class="form-control" id="citem_name" name="citem_name" required maxlength="24" oninput="updateCount()">
                </div>

                
                <div class="mb-3">
                    <label class="form-label"><?php echo label('item_quantity'); ?> <span
                                class="symbol required"></span></label>
                    <input type="number" value="<?php echo $data['citem_quantity'] ?? ''; ?>"
                           class="form-control" id="citem_quantity" name="citem_quantity">
                </div>
                <div class="mb-3">
                    <label><?php echo label('item_cost'); ?> <span
                                class="symbol required"></span></label>
                    <div class="input-group">
                        <span class="input-group-text"><?php echo useCurrency(); ?></span>
                        <input type="text" id="citem_cost" name="citem_cost" class="form-control" required/>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('collection'); ?></label>
                    <select data-show-subtext="true" data-live-search="true" class="form-control selectpicker"
                            id="collection_id" name="collection_id">
                        <option value=""></option>
                        <?php foreach (collections() as $collection) { ?>
                            <option value="<?php echo $collection->collection_id; ?>"><?php echo $collection->collection_name; ?> </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('image'); ?> <span
                                class="symbol required"></span></label>
                    <input type="file" name="citem_image" class="form-control" accept="image/*" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('item_description'); ?> <span
                                class="symbol required"></span></label>
                    <textarea class="form-control mceEditor"
                              name="citem_description"><?php echo $data['citem_description'] ?? ''; ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('status'); ?> </label>
                    <select data-show-subtext="true" data-live-search="true" class="form-control selectpicker"
                            id="citem_status_id" name="citem_status_id">
                        <option value=""></option>
                        <?php foreach (item_statuses() as $status) { ?>
                            <option value="<?php echo $status->item_status_id; ?>"><?php echo $status->item_status_name; ?> </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary btn-wide float-end" type="submit">
                        <?php echo label('add_item'); ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
  function updateCount() {
    const input = document.getElementById("citem_name");
    const count = document.getElementById("charCount");
    count.textContent = input.value.length + " / 24";
  }
</script>