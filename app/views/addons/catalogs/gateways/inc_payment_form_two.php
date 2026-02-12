<div class="card mb-3">
    <div class="card-body">
        <div class="row rounded">
            <div class="col-md-12">
                <div class="form-group mb-3">
                    <label class="form-label"><?php echo label('credit_card'); ?> <span
                                class="symbol required"></span></label>
                    <input class="form-control" type="text" name="credit_card" id="credit_card" required>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-3">
                    <label class="form-label"><?php echo label('month'); ?> (MM)<span
                                class="symbol required"></span></label>
                    <input class="form-control" type="number" name="expiration_month" id="expiration_month"
                           placeholder="<?php echo date('m'); ?>"
                           maxlength="2" min="1" max="12" required>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-3">
                    <label class="form-label"><?php echo label('year'); ?> (YYYY)<span
                                class="symbol required"></span></label>
                    <input class="form-control" type="number" name="expiration_year" id="expiration_year"
                           placeholder="<?php echo date('Y'); ?>"
                           maxlength="4" min="<?php echo date('Y'); ?>" required>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-3">
                    <label class="form-label"><?php echo label('cvv'); ?> <span
                                class="symbol required"></span></label>
                    <input class="form-control" type="number" name="cvv" id="cvv" maxlength="3" min="1" required>
                </div>
            </div>
        </div>
        <div class="col-md-12 mt-3">
            <div class="float-end">
                <input type="hidden" class="form-control" id="token" name="token" value="">
                <input type="hidden" class="form-control" id="payment_option_id" name="payment_option_id"
                       value="<?php echo $data['payment_option_id']; ?>">
                <input type="hidden" class="form-control" id="total_cost" name="total_cost"
                       value="<?php echo $data['corder_cost']; ?>">
                <input type="submit" class="btn btn-primary float-end"
                       value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
            </div>
        </div>