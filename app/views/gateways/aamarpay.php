<form method="post" id="finalForm" action="<?php echo URLROOT; ?>/pmt_aamarpay/<?php echo $_POST['payment_option']; ?>"
      enctype="multipart/form-data">
    <input type="hidden" class="form-control" id="payment_option_id" name="payment_option_id"
           value="<?php echo $data['payment_option_id']; ?>">
    <input type="hidden" name="order_currency" value="<?php echo getOption('default_currency'); ?>"/>
    <input type="hidden" class="form-control" id="subscription_cost" name="subscription_cost"
           value="<?php echo $data['subscription_cost']; ?>">
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
