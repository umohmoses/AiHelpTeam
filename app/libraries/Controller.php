<?php

/**
 * Base Controller
 * Loads the models, services, and views.
 */
class Controller
{
	public $userModel;
	public $faqModel;
    public $openaiModel;
    public $paymentModel;
    public $subscriptionModel;
    public $documentModel;
    public $utilityModel;
    public $packageModel;
    public $notificationModel;
    public $settingModel;
    public $homepageModel;
    public $companyModel;
    public $favouriteModel;
    public $favModel;
    public $pageModel;
    public $affiliateModel;
    public $payoutModel;
    public $postModel;
    public $adModel;
    public $chatModel;
    public $assistantModel;
    public $ticketModel;
    public $visitModel;
    public $finetuneModel;
    public $chatfileModel;
    public $newsletterModel;
    public $subscriberModel;
    public $themeModel;
    public $widgetModel;
    public $toolModel;
    public $addonModel;
    public $whatsappModel;
    public $instagramModel;
    public $facebookModel;
    public $catalogModel;
    
    /*protected $models = [];
    
    public function __construct($models = [])
    {
        $this->models = $models;
    }*/

    /**
     * Load model
     */
    public function model($model)
    {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    /**
     * Load view
     */
    public function view($view, $data = [])
    {
        $viewPath = '../app/views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die('View ['.$view.'] does not exist');
        }
    }

    
    protected function handleRequest($callback)
    {
        $isApi = !empty($_GET['api']) && $_GET['api'] === 'true';

        if ($isApi) {
            $this->setResponseHeaders();
        }

        $callback($isApi);
    }

    protected function setResponseHeaders()
    {
        header('Content-Type: application/json');
    }

    protected function handleNotFound($isApi)
    {
        if ($isApi) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Resource not found']);
        } else {
            redirect(404);
        }
    }

    protected function handleInvalidMethod($isApi, $redirectUrl = null, $view = null, $data = [])
	{
	    if ($isApi) {
	        // For API calls, return a JSON error response
	        $this->jsonResponse(['error' => 'Invalid request method'], 405);
	    } else {
	        // For non-API calls, either redirect or render a view
	        if ($redirectUrl) {
	            redirect($redirectUrl);
	        } else if ($view) {
	            // If a view is provided, load the view
	            $this->view($view, $data);
	        } else {
	            // Default action, could be a 404 or home page redirection
	            redirect('pages/index');
	        }
	    }
	}
	
	protected function handleFileUpload($inputName, $subDir, $destinationPath, $isImage = null)
	{
	    // Check if the file was uploaded with no errors
	    if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
	        // Get the uploaded file information
	        $fileTmpPath = $_FILES[$inputName]['tmp_name'];
	        $fileName = fileExists($destinationPath, trim($_FILES[$inputName]['name']));
	        // Check if the file is an image (if required)
	        if ($isImage && !is_image($fileName, $destinationPath, $fileTmpPath)) {
	            return false; // Return false if the file is not a valid image
	        }

	        // Create the destination directory if it doesn't exist
	        if (!is_dir($destinationPath)) {
	            mkdir($destinationPath, 0755, true);
	        }

	        // Handle file upload (image or other file types)
	        if ($isImage) {
	            if (upload_image($fileName, $subDir, $fileTmpPath)) {
	                return $fileName; // Return the uploaded file name on success
	            }
	        } else {
	            if (any_file($fileName, $subDir, $fileTmpPath)) {
	                return $fileName; // Return the uploaded file name on success
	            }
	        }

	        // If the upload failed, return false
	        return false;
	    }

	    // Return false if no file was uploaded or an error occurred
	    return false;
	}

    protected function jsonResponse($data)
    {
        echo json_encode($data);
        exit;
    }

    /**
     * Handle success response
     */
    protected function handleSuccess($isApi, $item, $id, $redirectUrl, $message=null, $notification = null, $isLogin = false)
    {
    	if($notification){
			notificationToUser($message, $notification, $redirectUrl);
		}
    	addActivityLog($item, $id, $message);
        if ($isApi) {
	        // Prepare the response
	        $response = [
	            'status' => 'success',
	            'id' => $id,
	        ];
	        
	        // If this is a login request, include the tokens
	        if ($isLogin) {
	            $response['access_token'] = $_SESSION['session_access_token']; // Ensure this is set
	            $response['refresh_token'] = $_SESSION['session_refresh_token']; // Ensure this is set
	        }

	        // Respond with the JSON response
	        $this->jsonResponse($response);
        } else {
            flash('user_message', $item, $message);
            redirect($redirectUrl);
        }
    }

    /**
     * Handle validation errors
     */
    protected function handleValidationError($isApi, $errors, $view, $data)
    {
        if ($isApi) {
            $this->jsonResponse(['status' => 'error', 'input_error' => $errors]);
        } else {
            $this->view($view, array_merge($data, ['input_error' => $errors]));
        }
    }
    
    /**
	 * Handle operation error (add/update/delete)
	 */
	protected function handleOperationError($isApi, $item, $operation, $redirectUrl, $custom = null)
	{
	    $message = $custom ?? $item.'_' . $operation . '_failed';
	    
	    if ($isApi) {
	        $this->jsonResponse(['status' => 'error', 'message' => $message]);
	    } else {
	        flash('user_message', $item, $message, 'danger');
	        redirect($redirectUrl);
	    }
	}

    protected function sanitizeAndValidateData($input, $rules, $isApi, $view)
{
    $data = [];
    $input_error = [];

    // Check if input is an array
    $isArrayInput = is_array($input);

    foreach ($rules as $key => $options) {
        $required = isset($options['required']) && $options['required'];
        $optional = isset($options['optional']) && $options['optional'];
        $sanitize = isset($options['sanitize']) ? $options['sanitize'] : 'cleanString'; // Default sanitizer

        if ($required && empty($input[$key])) {
            $input_error[] = 'please_enter_' . $key;
        } else {
            // If the input key is not set, assign null for optional fields
            $data[$key] = isset($input[$key]) && !empty($input[$key])
                ? ($isArrayInput ? $input[$key] : ($sanitize === 'ignore_tags' 
                    ? cleanString($input[$key], 'ignore_tags') 
                    : cleanString($input[$key])))
                : null;
        }
    }

    if (!empty($input_error)) {
        $data['input_error'] = $input_error;
        $this->handleValidationError($isApi, $input_error, $view, $input);
        
        return false;
    }

    return $data;
}

    /**
     * Check if user is logged in
     */
    protected function checkLoggedIn()
{
    $this->handleRequest(function($isApi) {
        if (!isLoggedIn()) {
            if ($isApi) {
                $this->jsonResponse(['status' => 'error', 'message' => 'You are not logged in']);
            } else {
            	logout();
            }
        }
    });
}


    /**
     * Check if user is super admin
     */
    protected function checkSuperAdmin()
    {
    $this->handleRequest(function($isApi) {
        if (!isSuperAdmin()) {
            if ($isApi) {
                $this->jsonResponse(['status' => 'error', 'message' => 'Access_denied']);
            } else {
                redirect(404);
            }
        }
    });
    }

	protected function checkSubscription()
    {
        if (!has_valid_subscription(user_id())) {
            flash('user_message', 'chats', 'you_do_not_have_an_active_subscription', 'danger');
            redirect('packages/all');
            die();
        }
    }
    
    protected function hasReachedMax($item)
    {
    	$item_in = 'user_remaining_'.$item;
        if ((int)user(user_id())->$item_in == 0) {
            flash('user_message', 'chats', 'maximum_number_of_'.$item.'_in_your_subscription_package_reached', 'danger');
            redirect('packages/all');
            die();
        }
    }
    
    protected function checkOwner($userId, $itemAddedBy)
    {
    	if($userId != $itemAddedBy){
			redirect(404);
            die();
		}
    }
    
}
