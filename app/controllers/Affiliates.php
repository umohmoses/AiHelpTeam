<?php
    
    
    class Affiliates extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
	        $this->handleRequest(function($isApi) {
	            $data = ['affiliates' => affiliates()];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('affiliates/index', $data);
	            }
	        });
        }
        
        public function overview()
        {
            $this->view('affiliates/overview');
        }
        
        public function payouts()
        {
	        $this->handleRequest(function($isApi) {
	        	if (isSuperAdmin()) {
	                $payouts = payouts();
	            } else {
	                $payouts = payouts(user_id());
	            }
	            
	            $data = ['payouts' => $payouts];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('affiliates/payouts', $data);
	            }
	        });
        }
        
        public function pay($id = NULL)
{
	$this->checkSuperAdmin();
	
    $this->handleRequest(function($isApi) use ($id) {
        $payout = payout($id);
        if (empty($payout)) {
            return $this->handleNotFound($isApi);
        }

        if (payout($payout->payout_id)->payout_status_id != '1') {
        	$this->handleOperationError($isApi, 'payouts', 'pay', 'affiliates/payouts', 'payout_already_processed');
        }

        if ($payout->user_id == user_id()) {
        	$this->handleOperationError($isApi, 'payouts', 'pay', 'affiliates/payouts', 'you_cannot_do_self_payment');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Use sanitizeAndValidateData to handle all POST sanitization and validation
                $data = $this->sanitizeAndValidateData($_POST, [
                    'payout_amount' => ['required' => true],
                    'payout_transaction_id' => ['required' => true],
                    'post_description' => ['required' => true, 'sanitize' => 'ignore_tags'],
                    'payout_note' => ['required' => false]
                ], $isApi, 'posts/add');

	            if ($data['payout_amount'] != $data['payout']->payout_amount) {
	                $data['input_error'] = 'payout_amount_should_be_equal_to_requested_amount';
	            }
	            if (payout_transaction_id_exists($data['payout_transaction_id'])) {
	                $data['input_error'] = 'payout_transaction_id_already_exists';
	            }

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }
                
            $data['payout_id'] = $id;
            $data['user_id'] = $payout->user_id;
            $data['payout_status_id'] = 2;
            $data['total_earnings'] = user_payouts_total($payout->user_id)->payout_amount;

                if ($this->payoutModel->payRequestedPayout($data)) {
                    sendEmail('PayoutSent', user($payout->user_id)->email, 'payouts', $id);
                    notificationToUser('requested_payout_paid', $payout->user_id, 'affiliates/show/' . $id);
                    $this->handleSuccess($isApi, 'payout', $id, 'affiliates/payouts', 'requested_payout_paid');
                } else {
                    $this->handleOperationError($isApi, 'payout', 'pay', 'affiliates/pay', 'paying_requested_payout_failed');
                }
        }else{
			$data = [
	            'user_id' => $payout->user_id,
	            'total_earnings' => user_payouts_total($payout->user_id)->payout_amount,
	            'payout' => $payout
	        ];
	        $this->handleInvalidMethod($isApi, true, 'affiliates/pay', $data);
		}
    });
}
        
        
        public function request_payout()
{
    $user = user(user_id());
    if (empty($user->payout_mode_id) || empty($user->payout_address)) {
    	$this->handleOperationError($isApi, 'payout', 'request', 'users/profile', 'set_payout_mode_and_payout_address_to_request_payout');
    }

    $this->handleRequest(function($isApi) use ($user) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = sanitize_post();

            // Prepare data for payout request
            $data = [
                'payout_name' => getOption('payout_prefix') . '-' . str_pad(next_payout_id(), 5, "0", STR_PAD_LEFT),
                'user_id' => $user->user_id,
                'payout_mode_id' => $user->payout_mode_id,
                'payout_address' => $user->payout_address,
                'payout_amount' => cleanString($_POST['payout_amount']),
                'total_earnings' => affiliates_total()
            ];

            // Validate data
            if (empty($data['payout_amount'])) {
                $data['input_error'] = 'please_enter_payout_amount';
            }
            if ($data['payout_amount'] < payout_mode($data['payout_mode_id'])->payout_mode_minimum) {
                $data['input_error'] = 'your_requested_payout_amount_below_minimum_payout_limit';
            }
            if ($data['payout_amount'] > ($data['total_earnings'] - user_payouts_total($data['user_id'], '1')->payout_amount - user_payouts_total($data['user_id'], '2')->payout_amount)) {
                $data['input_error'] = 'payout_amount_cannot_be_greater_than_due_earnings';
            }
            if (user_payouts_total($data['user_id'], 1)->payout_amount > 0) {
                $data['input_error'] = 'you_have_another_pending_payout';
            }

            // Handle validation errors
            if (empty($data['input_error'])) {
                if ($id = $this->payoutModel->requestPayout($data)) {
                    sendEmail('PayoutRequestedForAdmin', user('1')->email, 'payouts', $id);
                    notificationToUser('payout_requested', '1', 'affiliates/payouts');
                    $this->handleSuccess($isApi, 'payout', $id, 'affiliates/payouts', 'payout_requested');
                } else {
                    $this->handleOperationError($isApi, 'payout', 'request', 'affiliates/request_payout', 'requesting_payout_failed');
                }
            } else {
                $this->handleOperationError($isApi, 'payouts', 'request', 'affiliates/request_payout', $data['input_error']);
            }
        }
        
        $data = [
            'user_id' => $user->user_id,
            'total_earnings' => user_payouts_total($user->user_id)->payout_amount
        ];
        $this->handleInvalidMethod($isApi, true, 'affiliates/request_payout', $data);
    });
}
        
        public function show($id = NULL)
        {
            $this->checkSuperAdmin();
            
            $this->handleRequest(function($isApi) use ($id) {
	            $payout = $this->payoutModel->getPayoutById($id);
	            
	            if (empty($payout)) {
	                return $this->handleNotFound($isApi);
	            }
	            
	            $this->checkOwner(user_id(), $payout->user_id);
	            
	            $data = ['payout' => $payout];
	            
	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('affiliates/show', $data);
	            }
	        });
        }
        
        public function decline($id = NULL)
        {
            $this->checkSuperAdmin();
            
            $this->handleRequest(function($isApi) use ($id) {
	            $payout = $this->payoutModel->getPayoutById($id);
	            
	            if (empty($payout)) {
	                return $this->handleNotFound($isApi);
	            }
	            
	            if (isSuperAdmin() && payout($payout->payout_id)->payout_status_id != '1') {
	                $this->handleOperationError($isApi, 'payout', 'decline', 'affiliates/payouts', 'payout_already_processed');
	            }
	            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
	                if (empty($payout)) {
	                    redirect(404);
	                }
	                $data = [
	                    'payout_id' => $id,
	                    'payout_status_id' => '3',
	                    'payout' => $payout
	                ];
	                if ($this->payoutModel->updatePayoutStatus($data)) {
	                    sendEmail('PayoutDeclined', user($payout->user_id)->email, 'payouts', $id);
	                    notificationToUser('payout_declined', $payout->user_id, 'affiliates/show/' . $id);
	                    $this->handleSuccess($isApi, 'payout', $id, 'affiliates/show/' . $id, 'payout_declined');
	                } else {
	                    $this->handleOperationError($isApi, 'payout', 'decline', 'affiliates/payouts', 'payout_declining_failed');
	                }
	            }
        		$this->handleInvalidMethod($isApi, true, 'affiliates/payouts');
	        });
        }
        
        public function cancel($id = NULL)
{
            $this->handleRequest(function($isApi) use ($id) {
	            $payout = $this->payoutModel->getPayoutById($id);
	            
	            if (empty($payout)) {
	                return $this->handleNotFound($isApi);
	            }
	            
	            $this->checkOwner(user_id(), $payout->user_id);
	            
	            if (payout($payout->payout_id)->payout_status_id != '1') {
	                $this->handleOperationError($isApi, 'payout', 'decline', 'affiliates/payouts', 'payout_already_processed');
	            }
		        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
		            $data = [
		                'payout_id' => $id,
		                'payout_status_id' => '4',
		                'payout' => $payout
		            ];

		            // Attempt to update the payout status
		            if ($this->payoutModel->updatePayoutStatus($data)) {
		                sendEmail('PayoutDeclined', user($payout->user_id)->email, 'payouts', $id);
		                notificationToUser('payout_declined', $payout->user_id, 'affiliates/show/' . $id);
		                $this->handleSuccess($isApi, 'payout', $id, 'affiliates/payouts', 'payout_declined');
		            } else {
		                $this->handleOperationError($isApi, 'payouts', 'cancel', 'affiliates/payouts', 'payout_declining_failed');
		            }
		        }
		        $this->handleInvalidMethod($isApi, true, 'affiliates/payouts');
		    });
		}
        
        
        public function send_referral_link()
		{
		    $this->handleRequest(function($isApi) {
		        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		        	 $data = $this->sanitizeAndValidateData($_POST, [
		                    'email' => ['required' => true]
		                ], $isApi, 'affiliates/overview');

		                if ($data === false) {
		                    return; // If data has errors, they are handled by handleValidationError.
		                }

		                // Attempt to send the email
		                if (sendEmail('InviteFriend', $data['email'], 'affiliates', NULL)) {
		                    $this->handleSuccess($isApi, 'send_referral', NULL, 'affiliates/overview', 'affiliate_link_sent');
		                } else {
		                    $this->handleOperationError($isApi, 'payouts', 'send_referral', 'affiliates/overview', 'sending_affiliate_link_failed');
		                }
		        	}
		        $this->handleInvalidMethod($isApi, true, 'affiliates/overview');
		    });
		}

        
        
    }