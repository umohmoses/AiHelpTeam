<?php require APPROOT . '/views/inc/head.php'; ?>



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
    
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-6">
        
            <!-- Payment Summary -->
            <div class="payment-summary">
        <!-- Header with Logo and Badge -->
        <div class="header-banner">
          <img src="<?php echo systemPath(company(1)->company_website_logo); ?>" alt="<?php echo URLROOT; ?>" class="logo">
          <div class="secure-badge">🔒 Secure Payment</div>
        </div>
        
                <h2 class="text-center mb-4">Checkout</h2>
                
                <div class="mb-4 text-center">
                    <span class="text-muted">Amount to pay</span>
                    <h1 class="text-primary fw-bold mt-2"><?php echo bold_currency_format($data['ccart']['cart_total']); ?></h1>
                </div>

                <div class="section-title">Your Order</div>

                <!-- Order Items -->
                <?php
    if (count($data['ccart']['items']) > 0) {
        foreach ($data['ccart']['items'] as $item) {
            ?>
                <div class="order-item d-flex justify-content-between">
                    <div>
                        <div class="order-name"><?php echo $item['item']; ?></div>
                        <small class="text-muted">x<?php echo $item['quantity']; ?></small>
                    </div>
                    <div class="order-price"><?php echo $item['total_cost']; ?></div>
                </div>
                <?php } ?>
                <?php } ?>

                <div class="order-item d-flex justify-content-between mt-3 pt-3 border-top">
                    <div class="fw-bold">Total</div>
                    <div class="fw-bold"><?php echo bold_currency_format($data['ccart']['cart_total']); ?></div>
                </div>

            </div>
        </div>

<div class="col-lg-6">
    <!-- Shipping details -->
    <div class="payment-form">
        <div class="section-title">Shipping details</div>

        <?php
                    $array = $data['ccart'];
                    $address = !empty($array->firstname) ? $array->firstname . ' ' : '';
                    $address .= !empty($array->lastname) ? $array->lastname . ' <br/>' : '';
                    $address .= !empty($array->address) ? $array->address . ' <br/>' : '';
                    $address .= !empty($array->phone) ? $array->phone . ' <br/>' : '';
                    $address .= !empty($array->email) ? $array->email . ' <br/>' : '';
                    echo $address;
            ?>
    </div>
</div>

<div class="col-lg-6">
    <!-- Payment Method -->
    <div class="payment-form">
        <div class="section-title">Payment Method</div>

        <form name="payment_method" id="payment_method"
			                      action="<?php echo URLROOT; ?>/catalogs/choosen"
			                      method="post"
			                      autocomplete="off"
			                      enctype="multipart/form-data">
			                    <div class="card-body">
			                        <?php foreach (cpayment_options() as $payment_option) { ?>
									    <div class="form-check mb-3">
									        <input class="form-check-input package_gateway"
									               id="<?php echo $payment_option->cpayment_option; ?>"
									               name="payment_option"
									               value="<?php echo $payment_option->cpayment_option; ?>" 
									               type="radio" onclick="loadPackageGatewayButton()" required>
									        <label for="<?php echo $payment_option->cpayment_option; ?>"><?php echo $payment_option->cpayment_option_name; ?></label>
									    </div>
                                        <!--onclick="loadPackageGatewayButton()"--> 
									<?php } ?>

			                        <input type="hidden" class="form-control" id="package_id" name="package_id"
			                               value="<?php //echo $data['package_id']; ?>">
			                    </div>
			                    
			                    
			                </form>
    </div>
</div>

<div class="col-lg-6">
    <!-- Payment Form -->
    <div class="payment-form">
        <div class="section-title">Payment Details</div>
        <form id="checkout-form">
            <span class="payment_details p-3"></span>
            </form>
            <span id="payment-url" class="w-100"></span>
            <span id="payment-url-status"></span>
    </div>
</div>

    </div>

</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
<script src="https://cdn.paddle.com/paddle/v2/paddle.js"></script>
<script src="<?php echo URLROOT; ?>/template/assets/addons/catalog.js"></script>

<script src="https://js.stripe.com/v3/"></script>

