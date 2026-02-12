<form method="post" id="finalForm"
      action="<?php echo payment_option_settings('esewa')['settings']->esewa_url; ?>" autocomplete="off"
      enctype="multipart/form-data">
    <input value="<?php echo package($data['package_id'])->package_cost; ?>" name="tAmt" type="hidden"/>
    <input value="<?php echo package($data['package_id'])->package_cost; ?>" name="amt" type="hidden"/>
    <input value="0.00" name="txAmt" type="hidden"/>
    <input value="0.00" name="psc" type="hidden"/>
    <input value="0.00" name="pdc" type="hidden"/>
    <input value="<?php echo payment_option_settings('esewa')['settings']->esewa_merchant_code; ?>" name="scd"
           type="hidden"/>
    <input value="<?php echo uid(); ?>" name="pid" type="hidden">
    <input value="<?php echo URLROOT . '/pmt_esewa/esewa_success'; ?>?q=su" type="hidden" name="su"/>
    <input value="<?php echo URLROOT . '/pmt_esewa/esewa_failed'; ?>?q=fu" type="hidden" name="fu"/>
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
