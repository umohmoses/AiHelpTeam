<div class="card mb-3">
    <div class="card-header">
        <?php echo label('instructions'); ?>
    </div>
    <div class="card-body">
		<?php 
		if(payment_option_slug($_POST['payment_option'])->payment_option=='free-trial'){
			echo label('free_trial');
		}else{
			echo payment_option_slug($_POST['payment_option'])->payment_option_description;
		}
		?>
    </div>
</div>
<form method="post" id="finalForm"
      action="<?php echo URLROOT; ?>/pmt_cash_on_delivery/pay" autocomplete="off" enctype="multipart/form-data">
    <input value="<?php echo $data['payment_option_id']; ?>" name="payment_option_id" type="hidden"/>
    <input value="<?php echo $data['package_id']; ?>" name="package_id" type="hidden"/>
    <input value="<?php echo $data['package_group']; ?>" name="package_group" type="hidden"/>
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo payment_option_slug($_POST['payment_option'])->payment_option_name; ?>"/>