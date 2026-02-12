<div class="float-end">
    <button class="btn btn-primary buy_now" type="submit"
            onclick="makePayment()"><?php echo getOption('flutterwave_label'); ?></button>
</div>
<script src="https://checkout.flutterwave.com/v3.js"></script>

<?php $flutterwave_public_key = payment_option_settings('flutterwave')['settings']->flutterwave_public_key; ?>
<script>
    function makePayment() {
        FlutterwaveCheckout({
            public_key: "<?php echo $flutterwave_public_key; ?>",
            tx_ref: "<?php echo uid(); ?>",
            amount: "<?php echo package($data['package_id'])->package_cost; ?>",
            currency: '<?php echo getOption("default_currency"); ?>',
            redirect_url: '<?php echo URLROOT . "/pmt_flutterwave/flutterwave_success"; ?>',
            meta: {
                consumer_id: "",
                consumer_mac: "",
            },
            customer: {
                email: "<?php echo user(user_id())->email; ?>",
                phone_number: "<?php echo user(user_id())->phone; ?>",
                name: "<?php echo user(user_id())->firstname; ?> <?php echo user(user_id())->lastname; ?>",
            },
            customizations: {
                title: "<?php echo company(1)->company_name; ?>",
                description: "Payment for <?php echo company(1)->company_name; ?> Order",
                logo: '<?php echo systemPath(getOption("default_system_logo")); ?>',
            },
        });
    }
</script>
