<?php
    
    
    class Pmt_paypal_standard extends Controller
    {
        public function __construct()
        {
	        // Check if user is logged in
	        $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index($silence = NULL)
        {
//silence
        }
        
        public function paypal_standard_success()
        {
            if ($_GET['st'] == 'Completed') {
                    flash('user_message', 'subscriptions', 'paypal_standard_payment_added');
            } else {
                flash('user_message', 'subscriptions', 'paypal_standard_payment_transaction_failed', 'danger');
            }
            redirect('subscriptions');
            die();
        }
        
    }
