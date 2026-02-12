
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" class="form-control" name="billing_name" id="billing_name" value="<?php echo user(user_id())->firstname; ?> <?php echo user(user_id())->lastname; ?>" required="" autofocus="">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="billing_email" id="billing_email" value="<?php echo user(user_id())->email; ?>" required="">
                        </div>
                        
                  <div class="mb-3">
                            <label>Mobile Number</label>
                            <input type="number" class="form-control" name="billing_mobile" id="billing_mobile" min-length="10" max-length="10" value="<?php echo user(user_id())->calling_code; ?><?php echo user(user_id())->phone; ?>" required="" autofocus="">
                        </div>
                        
	<div class="float-end">
                <input type="hidden" class="form-control" id="payment_option_id" name="payment_option_id"
                       value="<?php echo $data['payment_option_id']; ?>">
                <input type="hidden" class="form-control" id="package_id" name="package_id"
                       value="<?php echo $data['package_id']; ?>">
			    <input type="hidden" class="form-control" id="package_group" name="package_group"
			           value="<?php echo $data['package_group']; ?>">
	    <button id="PayNow" class="btn btn-primary"><?php echo getOption('razorpay_label'); ?></button>
	</div>
<?php $package_cost = package_cost($_POST['package_id'], $_POST['package_group']); ?>
<?php $currency = getOption('default_currency'); ?>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
    //Pay Amount
    jQuery(document).ready(function($){

jQuery('#PayNow').click(function(e){

	var paymentOption='';
let billing_name = $('#billing_name').val();
	let billing_mobile = $('#billing_mobile').val();
	let billing_email = $('#billing_email').val();
  var shipping_name = $('#billing_name').val();
	var shipping_mobile = $('#billing_mobile').val();
	var shipping_email = $('#billing_email').val();
var paymentOption= "netbanking";
var payAmount = <?php echo $package_cost; ?>;
			
var request_url="<?php echo URLROOT; ?>/pmt_razorpay/razorpay_submit";
		var formData = {
			billing_name:billing_name,
			billing_mobile:billing_mobile,
			billing_email:billing_email,
			shipping_name:shipping_name,
			shipping_mobile:shipping_mobile,
			shipping_email:shipping_email,
			paymentOption:paymentOption,
			payAmount:payAmount,
			action:'payOrder'
		}
		
		$.ajax({
			type: 'POST',
			url:request_url,
			data:formData,
			dataType: 'json',
			encode:true,
		}).done(function(data){
		
		if(data.res=='success'){
				var orderID=data.order_number;
				var orderNumber=data.order_number;
				var options = {
    "key": data.razorpay_key, // Enter the Key ID generated from the Dashboard
    "amount": data.userData.amount, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
    "currency": "<?php echo $currency; ?>",
    "name": "<?php echo company(1)->company_name; ?>", //your business name
    "description": data.userData.description,
    "image": "",
    "order_id": data.userData.rpay_order_id, //This is a sample Order ID. Pass 
    "handler": function (response){

    window.location.replace("<?php echo URLROOT; ?>/pmt_razorpay/razorpay_success?oid="+orderID+"&rp_payment_id="+response.razorpay_payment_id+"&rp_signature="+response.razorpay_signature);

    },
    "modal": {
    "ondismiss": function(){
         window.location.replace("<?php echo URLROOT; ?>/pmt_razorpay/razorpay_success?oid="+orderID);
     }
},
    "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information especially their phone number
        "name": data.userData.name, //your customer's name
        "email": data.userData.email,
        "contact": data.userData.mobile //Provide the customer's phone number for better conversion rates 
    },
    "notes": {
        "address": "<?php echo company(1)->company_name; ?>"
    },
    "config": {
    "display": {
      "blocks": {
        "banks": {
          "name": 'Pay using '+paymentOption,
          "instruments": [
           
            {
                "method": paymentOption
            },
            ],
        },
      },
      "sequence": ['block.banks'],
      "preferences": {
        "show_default_blocks": true,
      },
    },
  },
    "theme": {
        "color": "#3f3eed"
    }
};
var rzp1 = new Razorpay(options);
rzp1.on('payment.failed', function (response){

    window.location.replace("<?php echo URLROOT; ?>/pmt_razorpay/razorpay_failed?oid="+orderID+"&reason="+response.error.description+"&paymentid="+response.error.metadata.payment_id);

         });
      rzp1.open();
     e.preventDefault(); 
}
 
});
 });
    });
</script>

