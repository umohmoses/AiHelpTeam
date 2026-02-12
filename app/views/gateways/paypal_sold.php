<?php
// Determine the subscription interval unit (t3) and length (p3)
switch ($data['package_group']) {
    case 'monthly':
        $interval_unit = 'M';  // Month
        $interval_length = 1;  // 1 month
        break;
    case 'yearly':
        $interval_unit = 'M';  // Year
        $interval_length = 12; // 1 year (12 months)
        break;
    case 'lifetime':
        $interval_unit = 'M';  // 
        $interval_length = 9999; // 
        break;
    default:
        $interval_unit = 'M';  // Default to monthly if no match
        $interval_length = 1;  // Default to 1 month
}
?>
<form method="post" action="<?php echo $data['paypal_standard_settings']->paypal_standard_url; ?>" id="paymentForm"
      autocomplete="off" enctype="multipart/form-data">
    <!-- Identify your business so that you can collect the payments. -->
    <input type="hidden" name="business"
           value="<?php echo $data['paypal_standard_settings']->paypal_standard_email; ?>">
    <!-- Specify subscription (recurring payments). -->
    <input type="hidden" name="cmd" value="_xclick-subscriptions">
    <!-- Specify details about the subscription. -->
    <input type="hidden" name="item_name" value="Monthly Subscription">
    <input type="hidden" name="item_number" value="<?php echo $data['subscription_uid']; ?>">
    <input type="hidden" name="payer_email" value="<?php echo user(user_id())->email; ?>">
    <input type="hidden" name="currency_code" value="<?php echo getOption('default_currency'); ?>">
    <input type="hidden" name="a3" value="<?php echo ($data['subscription_cost']); ?>"> <!-- Subscription price -->
    <input type="hidden" name="p3" value="<?php echo $interval_length; ?>"> <!-- Subscription interval length -->
    <input type="hidden" name="t3" value="<?php echo $interval_unit; ?>">   <!-- Subscription interval unit (Y = Year, M = Month) -->
    <input type="hidden" name="src" value="1"> <!-- Recurring payments enabled -->
    <input type="hidden" name="sra" value="1"> <!-- Reattempt on payment failure -->

    <!-- Custom data -->
    <textarea name="custom_id" hidden><?php echo user_id() .'|'.$data['package_id'] . '|' . $data['package_group']; ?></textarea>
    <textarea name="custom" hidden><?php echo user_id() .'|'.$data['package_id'] . '|' . $data['package_group']; ?></textarea>

    <!-- Return and cancel URLs -->
    <input type="hidden" name="cancel_return" value="<?php echo URLROOT . '/packages/all'; ?>">
    <input type="hidden" name="return"
           value="<?php echo URLROOT . '/pmt_paypal_standard/paypal_standard_success'; ?>">
    <input type="hidden" name="notify_url" value="<?php echo URLROOT . '/listeners/paypal_ipn_listener'; ?>">
    
    <!-- Display the payment button. -->
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
</form>
