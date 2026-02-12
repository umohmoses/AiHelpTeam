<?php $page = 'catalog_payment_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<form action="<?php echo URLROOT; ?>/catalogs/settings"
                                          method="post"
                                          autocomplete="off"
                                          enctype="multipart/form-data">
	<div class="card mb-3">
		<div class="card-header"><?php echo label('paypal'); ?></div>
		<div class="card-body">
			<div class="mb-3">
				<label><?php echo label('paypal_pro_username'); ?></label>
				<input type="text" id="paypal_pro_username" name="paypal_pro[paypal_pro_username]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('paypal_pro', user_id())) ? json_decode(cpayment_settings('paypal_pro', user_id())->cpayment_settings_data)->paypal_pro_username : null; ?>"/>
			</div>
			<div class="mb-3">
				<label><?php echo label('paypal_pro_password'); ?></label>
				<input type="text" id="paypal_pro_password" name="paypal_pro[paypal_pro_password]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('paypal_pro', user_id())) ? json_decode(cpayment_settings('paypal_pro', user_id())->cpayment_settings_data)->paypal_pro_password : null; ?>"/>
			</div>
			<div class="mb-3">
				<label><?php echo label('paypal_pro_signature'); ?></label>
				<input type="text" id="paypal_pro_signature" name="paypal_pro[paypal_pro_signature]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('paypal_pro', user_id())) ? json_decode(cpayment_settings('paypal_pro', user_id())->cpayment_settings_data)->paypal_pro_signature : null; ?>"/>
			</div>
		</div>    
	</div>                                     
	<div class="card mb-3">
		<div class="card-header"><?php echo label('stripe'); ?></div>
		<div class="card-body">

			<div class="mb-3">
				<label><?php echo label('stripe_secret_key'); ?></label>
				<input type="text" id="stripe_secret_key" name="stripe[stripe_secret_key]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('stripe', user_id())) ? json_decode(cpayment_settings('stripe', user_id())->cpayment_settings_data)->stripe_secret_key : null; ?>"/>
			</div>
			<div class="mb-3">
				<label><?php echo label('stripe_publishable_key'); ?></label>
				<input type="text" id="stripe_publishable_key"
				name="stripe[stripe_publishable_key]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('stripe', user_id())) ? json_decode(cpayment_settings('stripe', user_id())->cpayment_settings_data)->stripe_publishable_key : null; ?>"/>
			</div>


		</div>    
	</div>                                     
	<div class="card mb-3">
		<div class="card-header"><?php echo label('flutterwave'); ?></div>
		<div class="card-body">

			<div class="mb-3">
				<label><?php echo label('flutterwave_public_key'); ?></label>
				<input type="text" id="flutterwave_public_key"
				name="flutterwave[flutterwave_public_key]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('flutterwave', user_id())) ? json_decode(cpayment_settings('flutterwave', user_id())->cpayment_settings_data)->flutterwave_public_key : null; ?>"/>
			</div>
			<div class="mb-3">
				<label><?php echo label('flutterwave_secret_key'); ?></label>
				<input type="text" id="flutterwave_secret_key"
				name="flutterwave[flutterwave_secret_key]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('flutterwave', user_id())) ? json_decode(cpayment_settings('flutterwave', user_id())->cpayment_settings_data)->flutterwave_secret_key : null; ?>"/>
			</div>
			<div class="mb-3">
				<label><?php echo label('flutterwave_encryption_key'); ?></label>
				<input type="text" id="flutterwave_encryption_key"
				name="flutterwave[flutterwave_encryption_key]" class="form-control"
				value="<?php echo !empty(cpayment_settings('flutterwave', user_id())) ? json_decode(cpayment_settings('flutterwave', user_id())->cpayment_settings_data)->flutterwave_encryption_key : null; ?>"/>
			</div>
                                            

		</div>    
	</div>                                     
	<div class="card mb-3">
		<div class="card-header"><?php echo label('paystack'); ?></div>
		<div class="card-body">

			<div class="mb-3">
				<label><?php echo label('paystack_secret_key'); ?></label>
				<input type="text" id="paystack_secret_key" name="paystack[paystack_secret_key]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('paystack', user_id())) ? json_decode(cpayment_settings('paystack', user_id())->cpayment_settings_data)->paystack_secret_key : null; ?>"/>
			</div>
			<div class="mb-3">
				<label><?php echo label('paystack_public_key'); ?></label>
				<input type="text" id="paystack_public_key" name="paystack[paystack_public_key]"
				class="form-control"
				value="<?php echo !empty(cpayment_settings('paystack', user_id())) ? json_decode(cpayment_settings('paystack', user_id())->cpayment_settings_data)->paystack_public_key: null; ?>"/>
			</div>
		</div>
	</div>

	<div class="mb-3">
		<button class="btn btn-primary btn-wide float-end" type="submit">
			<?php echo label('update_settings'); ?>
		</button>
	</div>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>