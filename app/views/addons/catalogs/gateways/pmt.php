<input type="hidden" class="form-control" id="corder_cost" name="corder_cost"
           value="<?php echo $data['corder_cost']; ?>"/>
<input type="submit" class="btn btn-primary float-end payment-button"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>