<form method="post" id="finalForm" action="<?php echo URLROOT; ?>/pmt_paystack/<?php echo $_POST['payment_option']; ?>"
      autocomplete="off"
      enctype="multipart/form-data">
    <input type="hidden" class="form-control" id="payment_option_id" name="payment_option_id"
           value="<?php echo $data['payment_option_id']; ?>">
    <input type="hidden" name="order_currency" value="<?php echo getOption('default_currency'); ?>"/>
    <input type="hidden" class="form-control" id="subscription_cost" name="subscription_cost"
           value="<?php echo $data['subscription_cost']; ?>">
    <button class="btn btn-primary float-end buy_now"
            type="submit"><?php echo getOption($_POST['payment_option'] . '_label'); ?></button>
