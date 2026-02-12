<?php
    
    
    class Payment_options extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            $this->checkSuperAdmin();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
        	$this->handleRequest(function($isApi) {
	            $payment_options = payment_options(false);
	            $data = ['payment_options' => $payment_options];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('payment_options/index', $data);
	            }
	        });
        }
        
        public function add()
{
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate POST data
            $_POST = sanitize_post();
            $data = $this->sanitizeAndValidateData($_POST, [
                'payment_option_name' => ['required' => true],
                'payment_option_description' => ['required' => false]
            ], $isApi, 'payment_options/add');

            if ($data === false) {
                return; // If validation fails, errors are handled by handleValidationError.
            }

            // Prepare data for adding payment option
            $data['payment_option'] = generate_seo_url(trim($data['payment_option_name']));
            $data['payment_option_online'] = 0; // Default value
            $data['payment_option_added_by'] = user_id();

            // Check for existing payment option
            if ($this->paymentModel->findPaymentOptionByName($data['payment_option_name'])) {
                $data['input_error'] = 'payment_option_already_exists';
            }

            if (empty($data['input_error'])) {
                // Attempt to add the payment option
                if ($id = $this->paymentModel->addPaymentOption($data)) {
                    $this->handleSuccess($isApi, 'payment_option', $id, 'payment_options/show/' . $id, 'payment_option_added');
                } else {
                    $this->handleOperationError($isApi, 'payment_options', 'add', 'payment_options/add', 'adding_payment_option_failed');
                }
            } else {
                $this->handleOperationError($isApi, 'payment_options', 'add', 'payment_options/add', $data['input_error']);
            }
        } else {
            // Handle invalid method
            $this->handleInvalidMethod($isApi, null, 'payment_options/add');
        }
    });
}

        
        public function edit($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $payment_option = payment_option($id);
        
        if (empty($payment_option)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate POST data
            $data = $this->sanitizeAndValidateData($_POST, [
                'payment_option_name' => ['required' => true],
                'payment_option_description' => ['required' => false]
            ], $isApi, 'payment_options/edit');

            if ($data === false) {
                return; // If validation fails, handled by handleValidationError.
            }

            $data['payment_option_id'] = $id;

            // Attempt to update the payment option
            if ($this->paymentModel->updatePaymentOption($data)) {
                $this->handleSuccess($isApi, 'payment_option', $id, 'payment_options/show/' . $id, 'payment_option_updated');
            } else {
                $this->handleOperationError($isApi, 'payment_options', 'update', 'payment_options/edit/' . $id);
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'payment_options/edit', ['payment_option' => $payment_option]);
        }
    });
}

        
        public function show($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
	            $payment_option = payment_option($id);
	            if (empty($payment_option)) {
	                return $this->handleNotFound($isApi);
	            }

	            $data = ['payment_option' => $payment_option];
	            
	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('payment_options/show', $data);
	            }
	        });
        }

    public function delete($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $payment_option = payment_option($id);
            if (empty($payment_option)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                if ($this->postModel->deletePost($id)) {
                    $this->handleSuccess($isApi, 'payment_option', $id, 'payment_options', 'payment_option_deleted');
                } else {
                    $this->handleOperationError($isApi, 'payment_option', 'delete', 'payment_options/show/' . $id, 'payment_option_delete_failed');
                }
            } else {
                $this->handleInvalidMethod($isApi, 'payment_options');
            }
        });
    }
        
    }