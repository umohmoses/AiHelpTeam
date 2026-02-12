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
<form method="post" id="finalForm" action="<?php echo URLROOT; ?>/pmt_paypal_standard/index" autocomplete="off" enctype="multipart/form-data">
    <!-- Hidden fields for package and payment details -->
    <input type="hidden" name="package_id" value="<?php echo $data['package_id']; ?>">
    <input type="hidden" name="package_group" value="<?php echo $data['package_group']; ?>">
    <input type="hidden" name="subscription_cost" value="<?php echo $data['subscription_cost']; ?>">
    
    <!-- Include any other custom fields you need -->
    <input type="hidden" name="user_id" value="<?php echo user_id(); ?>">

    <!-- Return and cancel URLs for PayPal -->
    <input type="hidden" name="cancel_return" value="<?php echo URLROOT . '/packages/all'; ?>">
    <input type="hidden" name="return" value="<?php echo URLROOT . '/pmt_paypal_standard/paypal_standard_success'; ?>">

    <!-- Submit button for the form -->
    <input type="submit" class="btn btn-primary float-end buy_now" value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>">
</form>
