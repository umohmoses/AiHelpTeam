<?php require APPROOT . '/views/inc/head.php'; ?>
<?php $user = user(citem_by_no($data['ccart']['items'][0]['item_no'])->citem_added_by); ?>



<style>
        body {
      background-color: #f2f5f7;
      font-family: 'Poppins', sans-serif;
    }
    .checkout-container {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      padding: 30px;
    }
    .section-title {
      font-weight: 700;
      margin-bottom: 20px;
      font-size: 22px;
    }
    .header-banner {
      background: linear-gradient(135deg, #198754, #157347);
      padding: 30px 20px;
      text-align: center;
      border-radius: 15px 15px 0 0;
      color: white;
    }
    .logo {
      max-width: 150px;
      margin-bottom: 10px;
    }
    .secure-badge {
      background: rgba(255, 255, 255, 0.2);
      display: inline-block;
      padding: 5px 15px;
      border-radius: 30px;
      font-size: 14px;
      margin-top: 10px;
    }
    .payment-option {
      border: 2px solid #eee;
      padding: 15px;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s;
      margin-bottom: 15px;
      text-align: center;
    }
    .payment-option:hover, .payment-option.active {
      border-color: #198754;
      background: #e6f4ea;
    }
    .btn-pay {
      background: #198754;
      color: white;
      font-weight: 600;
    }
    .btn-pay:hover {
      background: #157347;
    }
    .order-summary {
      background: #f9f9f9;
      padding: 20px;
      border-radius: 10px;
      height: 100%;
    }
    .order-item {
      border-bottom: 1px solid #ddd;
      padding: 10px 0;
    }
    .order-item:last-child {
      border-bottom: none;
    }
    .item-name {
      font-weight: 600;
    }
    .item-price {
      float: right;
      font-weight: 600;
    }
    .card-details {
      display: none;
      margin-top: 20px;
    }
    </style>
    
    <body>

<div class="container py-5">

  <div class="row justify-content-center">
    <div class="col-lg-11">
      <div class="checkout-container">

        <!-- Header -->
        <div class="header-banner">
          <img src="<?php echo systemPath(company(1)->company_website_logo); ?>" alt="<?php echo URLROOT; ?>" class="logo">
          <div class="secure-badge">🔒 Secure Checkout</div>
        </div>

        <!-- Content -->
        <div class="row mt-4">

          <!-- Customer Info -->
          <div class="col-lg-4 mb-4">
            <div class="section-title">Billing Information</div>
            <form>
            
			<?php $array = $data['ccart']['cart']; ?>
 
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">First Name</label>
                  <input type="text" id="firstname" name="firstname" class="form-control" placeholder="John" value="<?php echo $array->firstname; ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Last Name</label>
                  <input type="text" id="lastname" name="lastname" class="form-control" placeholder="Doe" value="<?php echo $array->lastname; ?>">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="+1234567890" value="<?php echo $array->phone; ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" id="o_email" name="o_email" class="form-control" placeholder="john.doe@example.com" value="<?php echo $array->email; ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" id="address" name="address" class="form-control" placeholder="123 Main Street" value="<?php echo $array->address; ?>">
              </div>

            </form>
          </div>

          <!-- Items List -->
          <div class="col-lg-4 mb-4">
            <div class="section-title">Order Summary</div>
            <div class="order-summary" id="cart-list">
            
                <?php
    if (count($data['ccart']['items']) > 0) {
        foreach ($data['ccart']['items'] as $item) { ?>
          <div class="order-item d-flex justify-content-between">
            <div>
                <div class="order-name"><?php echo $item['item']; ?></div>
                <small class="text-muted">x<?php echo $item['quantity']; ?></small>
            </div>
            <div class="order-price"><?php echo $user->default_currency.$item['total_cost']; ?></div>
        </div>
                <?php } ?>
                <?php } ?>


              <div class="order-item mt-3">
                <div class="item-name text-primary">Total</div>
                <div class="item-price text-primary"><?php echo $user->default_currency.number_format($data['ccart']['cart_total'], 2); ?></div>
              </div>

            </div>
          </div>

          <!-- Payment Info -->
          <div class="col-lg-4">
            <div class="section-title">Payment Method</div>
            
            
            <form name="payment_method" id="payment_method"
			                      action="<?php echo URLROOT; ?>/catalogs/choosen"
			                      method="post"
			                      autocomplete="off"
			                      enctype="multipart/form-data">
			                    <div class="card-body">
			                        <?php foreach (cpayment_options() as $key => $payment_option) {
			                        	switch($payment_option->cpayment_option){
											case ('paypal_pro'):
												$img = 'paypal.png';
												break;
											case ('stripe'):
												$img = 'stripe.png';
												break;
											case ('paystack'):
												$img = 'paystack.png';
												break;
											case ('flutterwave'):
												$img = 'flutterwave.png';
												break;
											
											default:
												$img = 'Credit_card_font_awesome.svg';
												break;
										}
			                        	
			                        	?>
									    <!--<div class="form-check mb-3">
									        <input class="form-check-input package_gateway"
									               id="<?php echo $payment_option->cpayment_option; ?>"
									               name="payment_option"
									               value="<?php echo $payment_option->cpayment_option; ?>" 
									               type="radio" onclick="loadPackageGatewayButton()" required>
									        <label for="<?php echo $payment_option->cpayment_option; ?>"><?php echo $payment_option->cpayment_option_name; ?></label>
									    </div>-->
									    <?php if(cpayment_option($payment_option->cpayment_option)->cpayment_option_status_id){ ?>
									    <div class="payment-option package_gateway <?php echo (!$key) ? 'active' : null; ?>" onclick="loadPackageGatewayButton(this, '<?php echo $payment_option->cpayment_option; ?>')" id="<?php echo $payment_option->cpayment_option; ?>">
              <img src="<?php echo URLROOT.DEFAULT_IMAGES_FOLDER.$img; ?>" alt="<?php echo $payment_option->cpayment_option_name; ?>" height="40">
              <div class="mt-2"><?php echo $payment_option->cpayment_option_name; ?></div>
            </div>
									<?php } ?>
									<?php } ?>

			                        <input type="hidden" class="form-control" id="package_id" name="package_id"
			                               value="<?php //echo $data['package_id']; ?>">
			                    </div>
			                    
			                    
			                </form>
<!--
            <div class="payment-option active" onclick="selectPayment(this, 'paypal')">
              <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal" height="40">
              <div class="mt-2">Pay with PayPal</div>
            </div>

            <div class="payment-option" onclick="selectPayment(this, 'stripe')">
              <img src="https://upload.wikimedia.org/wikipedia/commons/4/41/Stripe_Logo%2C_revised_2016.svg" alt="Stripe" height="30">
              <div class="mt-2">Pay with Stripe</div>
            </div>

            <div class="payment-option" onclick="selectPayment(this, 'card')">
              <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Credit_card_font_awesome.svg" alt="Credit Card" height="40">
              <div class="mt-2">Credit/Debit Card</div>
            </div>
-->
            <!-- Card Details Form -->
            <div class="card-details" id="card-details-form">
              <div class="mb-3">
                <label class="form-label">Card Number</label>
                <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Expiry Date</label>
                  <input type="text" class="form-control" placeholder="MM/YY">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">CVV</label>
                  <input type="text" class="form-control" placeholder="123">
                </div>
              </div>
            </div>

            <!--<button class="btn btn-pay w-100 py-3 mt-4">Confirm and Pay</button>-->
            
		    <!-- Payment Form -->
		    <div class="payment-form">
		        <form id="checkout-form">
		            <span class="payment_details p-3"></span>
		            </form>
		            <span id="payment-url" class="w-100"></span>
		            <span id="payment-url-status"></span>
			<input type="hidden" class="form-control" id="temp_order_no" name="temp_order_no">
			<input type="hidden" class="form-control" id="order_no" name="order_no">
		    </div>

          </div>

        </div>

      </div>
    </div>
  </div>

</div>
    
<!-- Embed PHP data as JavaScript variable -->
<script>
    let URLROOT = "<?php echo URLROOT; ?>";
    let ccart_id = <?php echo json_encode($data['ccart']['cart']->ccart_id); ?>;
    let cartItems = <?php echo json_encode($data['ccart']['items']); ?>;
    let cpayment_link_uid = <?php echo json_encode($data['ccart']['cart']->cpayment_link_uid); ?>;
    let user_id = <?php echo $user->user_id; ?>;
    let corder_no = "<?php echo generate_random_string(6, true); ?>";
    let corder_cost = <?php echo $data['ccart']['cart_total']; ?>;
    console.log(ccart_id);
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>
<script src="https://cdn.paddle.com/paddle/v2/paddle.js"></script>
<script src="<?php echo URLROOT; ?>/template/assets/addons/catalog.js"></script>

<script src="https://js.stripe.com/v3/"></script>

