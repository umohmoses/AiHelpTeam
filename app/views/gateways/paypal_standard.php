<form method="post" action="<?php echo $data['paypal_standard_settings']->paypal_standard_url; ?>" id="paymentForm"
      autocomplete="off" enctype="multipart/form-data">
    <!-- Identify your business so that you can collect the payments. -->
    <input type="hidden" name="business"
           value="<?php echo $data['paypal_standard_settings']->paypal_standard_email; ?>">
    <!-- Specify a Buy Now button. -->
    <input type="hidden" name="cmd" value="_xclick-subscriptions">
    <!-- Specify details about the item that buyers will purchase. -->
    <input type="hidden" name="item_number" value="<?php echo $data['subscription_uid']; ?>">
    <input type="hidden" name="payer_email" value="<?php echo user(user_id())->email; ?>">
    <input type="hidden" name="currency_code" value="<?php echo getOption('default_currency'); ?>">
    
    <input type="hidden" name="a3" value="<?php echo minimum_payment_acceptable($data['subscription_cost']); ?>"> <!-- Subscription amount -->
    <input type="hidden" name="p3" value="1"> <!-- Billing cycle (1 for monthly, etc.) -->
    <input type="hidden" name="t3" value="M"> <!-- Billing cycle unit: M for months, D for days, Y for years -->
    <input type="hidden" name="src" value="1"> <!-- Recurrent billing (1 = enabled) -->
    <input type="hidden" name="sra" value="1"> <!-- Option to automatically rebill -->
    
    <input type="hidden" name="amount"
           value="<?php echo minimum_payment_acceptable($data['subscription_cost']); ?>">
    <textarea name="custom"
              hidden><?php echo user_id() . '|' . $data['package_id'] . '|' . $data['package_group']; ?></textarea>
    <input type="hidden" name="cancel_return" value="<?php echo URLROOT . '/packages/all'; ?>">
    <input type="hidden" name="return"
           value="<?php echo URLROOT . '/pmt_paypal_standard/paypal_standard_success'; ?>">
    <input type="hidden" name="notify_url" value="<?php echo URLROOT . '/listeners/paypal_ipn_listener'; ?>">
    <!-- Display the payment button. -->
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
</form>