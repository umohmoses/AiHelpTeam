<div class="form-group mb-3">
    <label class="form-label"><?php echo label('currency_symbol'); ?> <span class="symbol required"></span></label>
    <input class="form-control"
           value="<?php echo !empty($data['currency']->supported_currency_symbol) ? htmlentities($data['currency']->supported_currency_symbol) : NULL; ?>"
           name="currency_symbol" type="text" required>
</div>