<form method="post" id="finalForm" action="<?php echo URLROOT; ?>/pmt_<?php echo $_POST['payment_option']; ?>"
      autocomplete="off" enctype="multipart/form-data">
    <input type="hidden" class="form-control" id="package_id" name="package_id"
           value="<?php echo $data['package_id']; ?>">
    <input type="hidden" class="form-control" id="package_group" name="package_group"
           value="<?php echo $data['package_group']; ?>">
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>