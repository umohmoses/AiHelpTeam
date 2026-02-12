<input type="hidden" class="form-control" id="payment_option_id" name="payment_option_id"
           value="<?php echo $data['payment_option_id']; ?>"/>
    <input type="hidden" name="order_currency" value="<?php echo getOption('default_currency'); ?>"/>
    <input type="hidden" class="form-control" id="corder_cost" name="corder_cost"
           value="<?php echo $data['corder_cost']; ?>"/>
    <button class="btn btn-primary float-end buy_now"
            type="submit"><?php echo getOption($_POST['payment_option'] . '_label'); ?></button>
