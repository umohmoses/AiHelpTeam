<?php $page = 'payment_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
                            <form action="<?php echo URLROOT; ?>/catalogs/user_settings"
                                          method="post"
                                          autocomplete="off"
                                          enctype="multipart/form-data">
    <div class="card mb-3">
        <div class="card-body">
            <ul class="nav nav-tabs nav-justified">
                <li class="nav-item"><a data-bs-toggle="tab" href="#panel_email_templates"
                                        class="active nav-link"><?php echo label('email_templates'); ?></a></li>
                    <li class="nav-item"><a data-bs-toggle="tab"
                                            href="#panel_payment_settings"
                                            class="nav-link text-nowrap"><?php echo label('payment_settings'); ?></a>
                    </li>
            </ul>
            <div class="tab-content">
                <div id="panel_email_templates" class="tab-pane active" role="tabpanel"
                     aria-labelledby="panel_email_templates_tab">
			                    <div class="row mt-3">
			                        <div class="col-md-8">
			                    	<?php foreach(cemail_templates() as $key=>$template){ ?>
                    <div class="card mb-3">
			                <div class="card-header"><?php echo $template->cemail_type; ?></div>
			                <div class="card-body">
			                            <div class="form-group mb-3">
			                                <label class="form-label"><?php echo label('email_subject'); ?> <span
			                                            class="symbol required"></span></label>
			                                <input type="text" value="<?php echo $template->cemail_subject; ?>"
			                                       class="form-control" id="cemail_subject" name="cemail_template[<?php echo $key; ?>][cemail_subject]" required>
			                                <input type="hidden" value="<?php echo $template->cemail_template_id; ?>"
			                                       class="form-control" id="cemail_template_id" name="cemail_template[<?php echo $key; ?>][cemail_template_id]">
			                            </div>
			                            <div class="form-group mb-3">
			                                <label class="form-label"><?php echo label('email_message'); ?> <span
			                                            class="symbol required"></span></label>
			                                <textarea class="form-control mceEditor" id="cemail_message" name="cemail_template[<?php echo $key; ?>][cemail_message]"
			                                          required><?php echo html_decode($template->cemail_message); ?></textarea>
			                            </div>
			                            </div>
			                            </div>
			                        <?php } ?>
			                            <div class="form-group mb-3">
			                                <button class="btn btn-primary btn-wide float-end" type="submit">
			                                    <?php echo label('update_email_template'); ?>
			                                </button>
			                            </div>
			                        </div>
			                        <div class="col-md-4">
			                            <div class="col-md-12">
			                                <p class="h4"><?php echo label('variables'); ?></p>
			                                <p class="fs-1">
			                                    <?php foreach (corder_email_template_variables() as $x_value) {
			                                        echo '<p class="pb-3"><span class="float-start fw-bold">' . label(str_replace('corder', 'order', $x_value)) . '</span> <span class="float-end text-danger">{' . $x_value . '} </span></p>';
			                                    }
			                                    ?>
			                                </p>
			                            </div>
			                        </div>
			                    </div>
			                </div>
			        </div>
                </div>
                <div id="panel_payment_settings" class="tab-pane fade">
                    <div class="card bg-transparent mt-3">
                        <div class="card-header">
                            <?php echo label('payment_settings'); ?>
                        </div>
                        <div class="card-body">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
							</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>