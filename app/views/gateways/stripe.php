<div id="stripe-payment-message" class="hidden"></div>

<form id="stripe-payment-form" class="hidden">
	<input type='hidden' id='publishable_key' value='<?php echo $data['stripe_settings']->stripe_publishable_key; ?>'>
		<input type="hidden" id="fullname" class="form-control" value="<?php echo user(user_id())->firstname; ?> <?php echo user(user_id())->lastname; ?>">
		<input type="hidden" id="email" class="form-control" value="<?php echo user(user_id())->email; ?>">
	<div id="stripe-payment-element" class="mb-3">
        <!--Stripe.js will inject the Payment Element here to get card details-->
	</div>
	
	<button id="submit-button" class="btn btn-primary float-end">
		<div class="spinner hidden" id="spinner"></div>
		<span id="submit-text"><?php echo getOption($_POST['payment_option'] . '_label'); ?></span>
	</button>
</form>

<!-- Display the payment processing -->
<div id="payment_processing" class="hidden"></div>

<script src="<?php echo URLROOT; ?>/template/vendor/stripe/js/stripe-checkout.js" defer></script>