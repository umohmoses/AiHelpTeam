<form method="post" id="finalForm" action="<?php echo URLROOT; ?>/pmt_toyyibpay" autocomplete="off"
      enctype="multipart/form-data">
    <input value="<?php echo $data['subscription_cost']; ?>" name="billAmount" type="hidden"/>
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
