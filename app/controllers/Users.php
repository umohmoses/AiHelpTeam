<?php
    
    
    class Users extends Controller
    {
        public function __construct()
        {
            require APPROOT . '/views/inc/load_models.php';
        }
        
    public function index()
    {
    	$this->checkLoggedIn();
    	$this->checkSuperAdmin();
    	
        $this->handleRequest(function($isApi) {
            $users = users();
            $data = ['users' => $users];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('users/index', $data);
            }
        });
    }
        
        public function login()
{
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate input data
            $_POST = sanitize_post();
            $data = $this->sanitizeAndValidateData($_POST, [
                'username' => ['required' => true, 'sanitize' => 'cleanString'],
                'password' => ['required' => true, 'sanitize' => 'cleanString']
            ], $isApi, 'themes/' . getOption('active_theme') . '/login');

            if ($data === false) {
                return; // If data has errors, they are handled by handleValidationError.
            }

            // Google reCAPTCHA verification
            if (getOption('enable_google_recaptcha')) {
                $googleReCaptcha = google_recaptcha(google_recaptcha_settings()->google_recaptcha_secret_key);
                if (empty($googleReCaptcha)) {
                    $data['input_error'] = 'recaptcha_box_must_be_checked';
                } elseif (!$googleReCaptcha->success) {
                    $data['input_error'] = 'recaptcha_verification_failed';
                }
            }

            // Validate user credentials
            if (empty($data['input_error'])) {
                $user = $user = $this->userModel->findUserByEmail($data['username']) ?: $this->userModel->findUserByUsername($data['username']);

                if ($user) {
                    $loggedInUser = $this->userModel->login($data['username'], $data['password']);
                    if ($loggedInUser) {
                        switch ($loggedInUser->user_status_id) {
                            case 1:
                                $this->createUserSession($loggedInUser);
                                break;
                            case 3:
                                $this->handleOperationError($isApi, 'user', 'login', 'users/login', 'user_is_deactivated');
                                break;
                            case 4:
                                 $this->handleOperationError($isApi, 'user', 'login', 'users/login', 'account_is_deleted');
                                break;
                            default:
                                 $this->handleOperationError($isApi, 'user', 'login', 'users/login', 'unknown_error_occured');
                                break;
                        }
                    } else {
                        $this->handleOperationError($isApi, 'user', 'login', 'users/login', 'password_incorrect');
                    }
                } else {
                    $this->handleOperationError($isApi, 'user', 'login', 'users/login', 'login_details_incorrect');
                }
            }else{
				$this->handleOperationError($isApi, 'user', 'login', 'users/login', $data['input_error']);
			}
        } else {

            // Instagram App Credentials
            $client_id = getOption('instagram_app_id');
            $redirect_uri = URLROOT.'/users/instagram_callback';

            // Generate Instagram OAuth URL
            /*$auth_url = "https://api.instagram.com/oauth/authorize"
                    . "?client_id={$client_id}"
                    . "&redirect_uri={$redirect_uri}"
                    . "&scope=user_profile,user_media"
                    . "&response_type=code";*/
            
                    $auth_url = "https://www.instagram.com/oauth/authorize?enable_fb_login=0&force_authentication=1&client_id={$client_id}&redirect_uri={$redirect_uri}&response_type=code&scope=instagram_business_basic%2Cinstagram_business_manage_messages%2Cinstagram_business_manage_comments%2Cinstagram_business_content_publish%2Cinstagram_business_manage_insights";

            $data = [
                'user' => null,
                'auth_url' => $auth_url
            ];

            $this->handleInvalidMethod($isApi, null, 'themes/' . getOption('active_theme') . '/login', $data);
        }
    });
}

public function register()
{
    $this->handleRequest(function($isApi) {
        if (!getOption('create_accounts')) {
            $this->handleOperationError($isApi, 'user', 'register', 'users/login', 'creating_account_is_currently_disabled');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate input data
            $_POST = sanitize_post();
            $data = $this->sanitizeAndValidateData($_POST, [
                'username' => ['required' => true],
                'firstname' => ['required' => true],
                'lastname' => ['required' => true],
                'email' => ['required' => true],
                'password' => ['required' => true],
                //'terms_and_conditions' => ['required' => getOption('terms_and_conditions_page')]
            ], $isApi, 'themes/' . getOption('active_theme') . '/register');

            if ($data === false) {
                return; // If data has errors, they are handled by handleValidationError.
            }
            
            // Handle session for email if coming from home
            if (isset($_POST['from_home'])) {
                $_SESSION['email'] = $data['email'];
                redirect('users/register');
                die();
            } elseif (isset($_SESSION['email'])) {
                unset($_SESSION['email']);
            }

            // Google reCAPTCHA verification
            if (getOption('enable_google_recaptcha')) {
                $googleReCaptcha = google_recaptcha(google_recaptcha_settings()->google_recaptcha_secret_key);
                if (empty($googleReCaptcha)) {
                    $data['input_error'] = 'recaptcha_box_must_be_checked';
                } elseif (!$googleReCaptcha->success) {
                    $data['input_error'] = 'recaptcha_verification_failed';
                }
            }

            // Validate additional fields
            if (empty($data['input_error'])) {
                if (email_exists($data['email'])) {
                    $data['input_error'] = 'email_is_already_taken';
                } elseif (username_exists($data['username'])) {
                    $data['input_error'] = 'username_is_already_taken';
                } elseif (strlen($data['password']) < 6) {
                    $data['input_error'] = 'password_must_be_at_least_6_characters';
                } /*elseif (is_null($data['terms_and_conditions']) && page(getOption('terms_and_conditions_page'))) {
                    $data['input_error'] = 'you_must_accept_terms_and_conditions_to_register';
                }*/
            }

            // Process registration if no errors
            if (empty($data['input_error'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                $data['role_id'] = '2';
                $data['referred_by'] = !empty(get_affiliate_cookie()) ? user_by_uid(get_affiliate_cookie())->user_id : NULL;

                if ($id = $this->userModel->addUser($data)) {
                    sendEmail('CreateAccount', $data['email'], 'users', $id);
                    $this->handleSuccess($isApi, 'user', $id, 'users/register', 'account_created');
                } else {
                    $this->handleOperationError($isApi, 'user', 'register', 'users/register', 'creating_account_failed');
                }
            }

            $this->handleOperationError($isApi, 'user', 'register', 'users/register', $data['input_error']);
        } else {
            $this->handleInvalidMethod($isApi, null, 'themes/' . getOption('active_theme') . '/register', ['user' => null]);
        }
    });
}

public function instagram_callback()
{
    session_start();

    // Instagram App Credentials
    $client_id = getOption('instagram_app_id');
    $client_secret = getOption('instagram_app_secret');
    $redirect_uri = URLROOT.'/users/instagram_callback';

    // Get authorization code
    if (isset($_GET['code'])) {
        $code = $_GET['code'];

        // Exchange code for access token
        $url = "https://api.instagram.com/oauth/access_token";
        $data = [
            'client_id' => $client_id,
            'client_secret' => $client_secret,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $redirect_uri,
            'code' => $code
        ];

        // Send request using cURL
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $response = curl_exec($ch);
        curl_close($ch);

        $response_data = json_decode($response, true);
        file_put_contents('instagram_callback.txt', print_r($response_data, true), FILE_APPEND);
        
        if (isset($response_data['access_token'])) {
	        if (isset($_GET['state'])) {
		        $state_value = $_GET['state'];  // This should match the value you passed in the 'state' parameter
		    	// Use this $state_value for whatever you need (e.g., match the session or store in DB)
		    	if($state_value=='settings'){
		            $instagram_access_token = $response_data['access_token'];
		            $instagram_user_id = $response_data['user_id'];
		            
		            $exchanged_token = $this->instagram_exchange_token($instagram_access_token);
					if ($exchanged_token) {
					    $instagram_access_token = $exchanged_token;  // Update with new token
					}
					
					//Get the username
					$ig_username = $this->instagram_username($instagram_access_token);

		                //Add Instagram details
		                    $datai = [
		                    	'instagram_user_id' => $instagram_user_id,
		                    	'instagram_username' => $ig_username['username'] ?? null,
		                    	'instagram_access_token' => $instagram_access_token,
		                    	'user_id' => user_id()
		                    ];
		                    $in = $this->userModel->updateInstagramUserId($datai);
					flash('user_message', 'instagram', 'instagram_account_connected');
			        redirect('instagrams/settings');
			        die();
				}
			}
		
            $_SESSION['instagram_access_token'] = $response_data['access_token'];
            $_SESSION['instagram_user_id'] = $response_data['user_id'];

            $user_by_ig_id = $this->userModel->getUserByInstagramUserId($_SESSION['instagram_user_id']);
            if(empty($user_by_ig_id)){
                $this->handleInvalidMethod($isApi, null, 'themes/' . getOption('active_theme') . '/complete_profile', ['user' => null]);
            }else{
                $this->createUserSession($user_by_ig_id);
            }
            //redirect("dashboards");
            exit();
        } else {
            echo "Error getting access token";
        }
    }
}

public function instagram_username($instagram_access_token){
	// Assuming $access_token is the access token you've retrieved from the previous response

// Set the Instagram Graph API URL for the current user
$user_info_url = "https://graph.instagram.com/me?fields=id,username&access_token=" . $instagram_access_token;

// Send a GET request using cURL
$ch = curl_init($user_info_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// Decode the response
$user_data = json_decode($response, true);
file_put_contents('instagram_username.txt', print_r($user_data, true), FILE_APPEND);

// Check if there was an error or if the data is valid
if (isset($user_data['username'])) {
    $username = $user_data['username'];
    $igsid = $user_data['instagram_business_account']['id'] ?? $user_data['id'];
    $out = [
        'username' => $username,
        'igsid' => $igsid
    ];
    //echo "Instagram Username: " . $username;
    return $out;
} else {
    //echo "Error retrieving username: " . $user_data['error']['message'];
    return false;
}
}



public function instagram_exchange_token($instagram_access_token){
// Replace these with your app's actual details
$client_secret = getOption('instagram_app_secret');

// Build the URL to exchange the short-lived token for a long-lived one
$exchange_url = "https://graph.instagram.com/access_token?grant_type=ig_exchange_token&client_secret={$client_secret}&access_token={$instagram_access_token}";

// Initialize cURL
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $exchange_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  // Return the response as a string

// Execute the cURL request
$response = curl_exec($ch);

// Check for errors in the cURL request
if(curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    // Decode the JSON response
    $response_data = json_decode($response, true);

    // Check if the response contains a long-lived token
    if (isset($response_data['access_token'])) {
        return $response_data['access_token'];
        //echo "Long-lived token: " . $long_lived_token;
    } else {
    	return false;
        //echo "Error: Unable to exchange token. Response: " . $response;
    }
}

// Close cURL session
curl_close($ch);
}

public function complete_profile()
{
    $this->handleRequest(function($isApi) {
        
        if (!isset($_SESSION['instagram_access_token'])) {
            die("Unauthorized access!");
        }

        if (!getOption('create_accounts')) {
            $this->handleOperationError($isApi, 'user', 'register', 'users/login', 'creating_account_is_currently_disabled');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate input data
            $_POST = sanitize_post();
            $data = $this->sanitizeAndValidateData($_POST, [
                'username' => ['required' => true],
                'firstname' => ['required' => true],
                'lastname' => ['required' => true],
                'email' => ['required' => true],
            ], $isApi, 'themes/' . getOption('active_theme') . '/complete_profile');

            if ($data === false) {
                return; // If data has errors, they are handled by handleValidationError.
            }
            
            // Validate additional fields
            if (empty($data['input_error'])) {
                if (email_exists($data['email'])) {
                    $data['input_error'] = 'email_is_already_taken';
                } elseif (username_exists($data['username'])) {
                    $data['input_error'] = 'username_is_already_taken';
                }
            }

            // Process registration if no errors
            if (empty($data['input_error'])) {
                $data['password'] = password_hash(uid(), PASSWORD_DEFAULT);
                $data['role_id'] = '2';
                $data['referred_by'] = !empty(get_affiliate_cookie()) ? user_by_uid(get_affiliate_cookie())->user_id : NULL;

                if ($id = $this->userModel->addUser($data)) {
                    //Add Instagram details
                    $data['instagram_user_id'] = $_SESSION['instagram_user_id'];
                    $data['instagram_access_token'] = $_SESSION['instagram_access_token'];
                    
                    $data['user_id'] = $id;
                    $this->userModel->updateInstagramUserId($data);
                    sendEmail('CreateAccount', $data['email'], 'users', $id);
                    $this->createUserSession(user($id));
                } else {
                    $this->handleOperationError($isApi, 'user', 'register', 'users/complete_profile', 'creating_account_failed');
                }
            }

            $this->handleOperationError($isApi, 'user', 'register', 'users/complete_profile', $data['input_error']);
        } else {
            $this->handleInvalidMethod($isApi, null, 'themes/' . getOption('active_theme') . '/complete_profile', ['user' => null]);
        }
    });
}


public function change_password()
{
    $this->handleRequest(function($isApi) {
        // Check if user is logged in
        $this->checkLoggedIn();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate input data
            $_POST = sanitize_post();
            $data = $this->sanitizeAndValidateData($_POST, [
                'old_password' => ['required' => true],
                'new_password' => ['required' => true],
                'confirm_password' => ['required' => true]
            ], $isApi, 'users/change_password');
            
            if ($data === false) {
                return; // If data has errors, they are handled by handleValidationError.
            }
            
            // Additional data handling
            $data['user_id'] = user_id();
            
            // Validate input data
            if (!password_verify($data['old_password'], user(user_id())->password)) {
                $data['input_error'][] = 'password_does_not_match_old_password';
            }
            if (strlen($data['new_password']) < 6) {
                $data['input_error'][] = 'password_must_be_at_least_6_characters';
            }
            if ($data['new_password'] !== $data['confirm_password']) {
                $data['input_error'][] = 'confirm_password_does_not_match';
            }

            // Handle validation errors
            if (!empty($data['input_error'])) {
                $this->handleValidationError($isApi, $data['input_error'], 'users/change_password', $data);
                return; // Early return if there are validation errors
            }

            // Hash new password and attempt to change it
            $data['new_password'] = password_hash($data['new_password'], PASSWORD_DEFAULT);
            if ($this->userModel->changePassword($data)) {
                sendEmail('PasswordChanged', user(user_id())->email, 'users', user_id());
                $this->handleSuccess($isApi, 'user', user_id(), 'users/change_password', 'user_password_changed');
            } else {
                $this->handleOperationError($isApi, 'user', 'change', 'users/change_password', 'user_password_change_failed');
            }
        } else {
            // Handle invalid request method
            $this->handleInvalidMethod($isApi, null, 'users/change_password', []);
        }
    });
}

public function forgot_password()
{
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize input data
            $_POST = sanitize_post();
            $data = $this->sanitizeAndValidateData($_POST, [
                'email' => ['required' => true]
            ], $isApi, 'users/forgot_password');

            // Early return if validation failed
            if ($data === false) {
                return; // If there are errors, they have already been handled
            }

            // Additional validation
            if (!email_exists($data['email'])) {
                $data['input_error'][] = 'email_address_does_not_exist';
            }
            
            // Handle validation errors
            if (!empty($data['input_error'])) {
                $this->handleValidationError($isApi, $data['input_error'], 'themes/' . getOption('active_theme') . '/forgot_password', $data);
                return; // Early return if there are validation errors
            }

            // Attempt to send the password reset email
            $user = $this->userModel->findUserByEmail($data['email']);
            if (sendEmail('ForgotPassword', $data['email'], 'users', $user->user_id)) {
            	$this->handleSuccess($isApi, 'user', $user->user_id, 'users/forgot_password', 'password_reset_link_sent_to_email');
            } else {
                $this->handleOperationError($isApi, 'user', 'change', 'users/forgot_password', 'forgot_password_request_failed');
            }
        } else {
            // Handle invalid request method
            $this->handleInvalidMethod($isApi, null, 'themes/' . getOption('active_theme') . '/forgot_password', []);
        }
    });
}
        
        public function reset_password()
        {
            if ((($_SERVER['REQUEST_METHOD'] == 'GET') && (isset($_GET['email'])) && (isset($_GET['passkey']))) || (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['email'])) && (isset($_POST['passkey'])))) {
                if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                    $_GET = sanitize_get();
                    $data = [
                        'email' => cleanString($_GET['email']),
                        'passkey' => cleanString($_GET['passkey'])
                    ];
                } else {
                    $_POST = sanitize_post();
                    $data = [
                        'email' => cleanString($_POST['email']),
                        'passkey' => cleanString($_POST['passkey'])
                    ];
                }
                if (($this->userModel->findUserByEmail($data['email'])) && ($this->userModel->findUserByPasskey($data['passkey']))) {
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $_POST = sanitize_post();
                        $data = [
                            'email' => cleanString($_POST['email']),
                            'passkey' => cleanString($_POST['passkey']),
                            'new_password' => cleanString($_POST['new_password']),
                            'confirm_password' => cleanString($_POST['confirm_password'])
                        ];
                        if (empty($data['new_password'])) {
                            $data['input_error'] = 'please_enter_password';
                        } elseif (strlen($data['new_password']) < 6) {
                            $data['input_error'] = 'password_must_be_at_least_6_characters';
                        }
                        if (empty($data['confirm_password'])) {
                            $data['input_error'] = 'please_enter_confirm_password';
                        }
                        if ($data['new_password'] != $data['confirm_password']) {
                            $data['input_error'] = 'confirm_password_does_not_match';
                        }
                        if (empty($data['input_error'])) {
                            $data['new_password'] = password_hash($data['new_password'], PASSWORD_DEFAULT);
                            if ($this->userModel->resetPassword($data)) {
                                $user = $this->userModel->findUserByEmail($data['email']);
                                sendEmail('PasswordChanged', $data['email'], 'users', $user->user_id);
                                flash('user_message', 'users', 'password_has_been_reset');
                                redirect('users/login');
                            } else {
                                flash('user_message', 'users', 'user_reset_password_failed', 'danger');
                                redirect('users/forgot_password');
                            }
                            die();
                        }
                        flash('user_message', 'users', $data['input_error'], 'danger');
                        redirect('users/reset_password/?email=' . $data['email'] . '&&passkey=' . $data['passkey']);
                        die();
                    }
                    $this->view('themes/' . getOption('active_theme') . '/reset_password', $data);
                } else {
                    flash('user_message', 'users', 'invalid_password_reset_link', 'danger');
                    redirect('users/forgot_password');
                }
            } else {
                redirect('users/forgot_password');
            }
        }
        
        public function show($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
        	$this->checkLoggedIn(); // Check if user is logged in
        	$this->checkSuperAdmin(); // Ensure only super admin can access
        	
            $user = user($id);
            if (empty($user)) {
                return $this->handleNotFound($isApi);
            }

            $data = ['user' => $user];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('users/show', $data);
            }
        });
    }
        
        public function profile()
        {
	        $this->handleRequest(function($isApi) {
	        	$this->checkLoggedIn(); // Check if user is logged in
	        	
	            $data = ['user' => user(user_id())];
	            
	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('users/profile', $data);
	            }
	        });
	    }
	    
	    public function update_profile()
{
    $this->handleRequest(function($isApi) {
        // Check if user is logged in
        $this->checkLoggedIn();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize input data
            $_POST = sanitize_post();

            // Validate and sanitize data
            $data = $this->sanitizeAndValidateData($_POST, [
               	'role_id' => ['optional' => true],
                'firstname' => ['required' => true],
                'lastname' => ['required' => true],
                'email' => ['required' => true],
                'calling_code' => ['optional' => true],
                'phone' => ['optional' => true],
                'country_id' => ['optional' => true],
                'city' => ['optional' => true],
                'state' => ['optional' => true],
                'postal_code' => ['optional' => true],
                'zip_code' => ['optional' => true],
                'street' => ['optional' => true]
            ], $isApi, 'users/profile');

            // Early return if validation failed
            if ($data === false) {
                return; // If there are errors, they have already been handled
            }
            
            // Additional data handling
            $data['user_id'] = user_id();

            // Update user profile
            if ($this->userModel->editUser($data)) {
                $this->handleSuccess($isApi, 'user', user_id(), 'users/profile', 'user_profile_updated');
            } else {
                $this->handleOperationError($isApi, 'user', 'update', 'users', 'user_profile_update_failed');
            }
		}
    });
}

public function update_language()
{
    $this->handleRequest(function($isApi) {
        // Check if user is logged in
        $this->checkLoggedIn();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize input data
            $_POST = sanitize_post();

            // Validate and sanitize data
            $data = $this->sanitizeAndValidateData($_POST, [
                'default_language' => ['required' => true]
            ], $isApi, 'users/profile');

            // Early return if validation failed
            if ($data === false) {
                return; // If there are errors, they have already been handled
            }
            
            // Additional data handling
            $data['user_id'] = user_id();

            // Update user language preference
            if ($this->userModel->updateLanguage($data)) {
            	$this->handleSuccess($isApi, 'user', user_id(), 'users/profile', 'user_language_updated');
            } else {
                $this->handleOperationError($isApi, 'user', 'update', 'users/profile', 'user_language_update_failed');
            }
        }
    });
}

        
        
        
        public function update_image()
        {
	        // Check if user is logged in
	        $this->checkLoggedIn();
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'image' => fileExists(APPROOT . MEDIA_FOLDER, trim($_FILES['image']['name'])),
                    'current_image' => cleanString($_POST['current_image'])
                ];
                if (!upload_image($data['image'], 'media', $_FILES['image']['tmp_name'])) {
                    flash('user_message', 'users', 'update_failed', 'danger');
                } else {
                    if ($this->userModel->updateProfileImage($data)) {
                        if ($data['current_image'] != 'default_user.png') {
                            unlinkUploads('media', $data['current_image']);
                        }
                        addActivityLog('user', user_id(), 'profile_image_updated');
                        flash('user_message', 'users', 'profile_image_updated');
                    } else {
                        flash('user_message', 'users', 'profile_image_update_failed', 'danger');
                    }
                }
            }
            redirect('users/profile');
            die();
        }
        
        public function delete_profile_image()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if (user(user_id())->profile_image != 'default_user.png') {
                    unlinkUploads('media', user(user_id())->profile_image);
                }
                if ($this->userModel->deleteProfileImage()) {
                    addActivityLog('user', user_id(), 'profile_image_deleted');
                    flash('user_message', 'users', 'profile_image_deleted');
                } else {
                    flash('user_message', 'users', 'profile_image_delete_failed', 'danger');
                }
            }
            redirect('users/profile');
            die();
        }
        
        public function update_payout_settings()
{
    $this->handleRequest(function($isApi) {
        // Check if user is logged in
        $this->checkLoggedIn();

        // Fetch user details
        $user = user(user_id());
        if (empty($user)) {
            $this->handleNotFound($isApi);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize input data
            $_POST = sanitize_post();

            // Validate and sanitize data
            $data = $this->sanitizeAndValidateData($_POST, [
                'payout_mode_id' => ['required' => true],
                'payout_address' => ['required' => true]
            ], $isApi, 'users/profile');

            // Early return if validation failed
            if ($data === false) {
                return; // If there are errors, they have already been handled
            }

            // Prepare data for update
            $data['user_id'] = user_id();
            $data['user'] = $user;

            // Update payout settings
            if ($this->userModel->updatePayoutSettings($data)) {
            	$this->handleSuccess($isApi, 'user', user_id(), 'users/profile', 'payout_settings_updated');
            } else {
                $this->handleOperationError($isApi, 'user', 'update', 'users/profile', 'updating_payout_settings_failed');
            }
        }
    });
}

public function activate($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        // Check if user is logged in and is a super admin
        $this->checkLoggedIn();
        $this->checkSuperAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Fetch user by ID
            $user = user($id);
            if (empty($user)) {
                $this->handleNotFound($isApi);
                return;
            }

            // Prepare data for activation
            $data = [
                'user_status_id' => 1,
                'user_id' => $id
            ];

            // Check activation conditions
            if ($id == 1) {
                flash('user_message', 'users', 'superadmin_cannot_be_activated', 'danger');
                $this->handleOperationError($isApi, 'user', 'update', 'users/show/'.$id, 'superadmin_cannot_be_activated');
            } elseif ($id == user_id()) {
                $this->handleOperationError($isApi, 'user', 'update', 'users/show/'.$id, 'cannot_self_activate');
            } elseif ($this->userModel->updateUserStatus($data)) {
            	$this->handleSuccess($isApi, 'user', $id, 'users/show/'.$id, 'user_activated');
            } else {
                flash('user_message', 'users', 'user_activation_failed', 'danger');
                $this->handleOperationError($isApi, 'user', 'update', 'users/show/'.$id, 'user_activation_failed');
            }
		}
    });
}

public function deactivate($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        // Check if user is logged in and is a super admin
        $this->checkLoggedIn();
        $this->checkSuperAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Fetch user by ID
            $user = $this->userModel->getUserById($id);
            if (empty($user)) {
                $this->handleNotFound($isApi);
                return;
            }

            // Prepare data for deactivation
            $data = [
                'user_status_id' => 3,
                'user_id' => $id
            ];

            // Check deactivation conditions
            if ($id == 1) {
                $this->handleOperationError($isApi, 'user', 'update', 'users/show/'.$id, 'superadmin_cannot_be_deactivated');
            } elseif ($id == user_id()) {
                $this->handleOperationError($isApi, 'user', 'update', 'users/show/'.$id, 'cannot_self_deactivate');
            } elseif ($this->userModel->updateUserStatus($data)) {
                $this->handleSuccess($isApi, 'user', $id, 'users/show/'.$id, 'user_deactivated');
            } else {
                $this->handleOperationError($isApi, 'user', 'update', 'users/show/'.$id, 'user_deactivation_failed');
            }
		}
    });
}
        
        public function adjust($id = NULL)
        {
                $this->handleRequest(function($isApi) use ($id) {
                    // Check if user is logged in and is a super admin
                    $this->checkLoggedIn();
                    $this->checkSuperAdmin();
            // Fetch user by ID
            $user = $this->userModel->getUserById($id);
            if (empty($user)) {
                $this->handleNotFound($isApi);
                return;
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'type' => ['required' => true],
                    'quantity' => ['required' => true]
                ], $isApi, 'users/show');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['transaction_type'] = ($_POST['quantity'] > 0) ? 'in' : 'out';

                if (empty($data['quantity']) || $data['quantity'] == 0) {
                    $data['input_error'] = 'please_enter_quantity';
                }
                if (empty($data['input_error'])) {
                    $dataw = [
                        'user_id' => $id,
                        'user_remaining_words' => adjust_user_remaining_balances($id, (($data['type'] == 'words') ? $data['quantity'] : NULL), 'words'),
                        'user_remaining_chat_assistants' => adjust_user_remaining_balances($id, (($data['type'] == 'chat_assistants') ? $data['quantity'] : NULL), 'chat_assistants'),
                        'user_remaining_trained_models' => adjust_user_remaining_balances($id, (($data['type'] == 'trained_models') ? $data['quantity'] : NULL), 'trained_models'),
                        'user_remaining_chat_files' => adjust_user_remaining_balances($id, (($data['type'] == 'chat_files') ? $data['quantity'] : NULL), 'chat_files'),
                        'user_remaining_chat_links' => adjust_user_remaining_balances($id, (($data['type'] == 'chat_links') ? $data['quantity'] : NULL), 'chat_links'),
                        'user_remaining_chat_sitemaps' => adjust_user_remaining_balances($id, (($data['type'] == 'chat_sitemaps') ? $data['quantity'] : NULL), 'chat_sitemaps')
                    ];
                    
                    $out_type = 'user_remaining_' . $data['type'];
                    $dataz = [
                        'user_id' => $id,
                        'type' => $data['type'],
                        'transaction_type' => $data['transaction_type'],
                        'package_id' => NULL,
                        'old' => (int)user($id)->$out_type,
                        'current' => $dataw[$out_type],
                        'user_package_history_comment' => 'adjustment',
                        'user_package_history_added_by' => user_id()
                    ];


                    if ($this->userModel->editUserRemaining($dataw)) {
                        $this->userModel->addUserPackageHistory($dataz);
                        $this->handleSuccess($isApi, 'post', $id, 'users/show/' . $id, 'user_balance_adjusted');
                    } else {
                        $this->handleOperationError($isApi, 'post', 'update', 'users', 'user_balance_adjusting_failed');
                    }
                } else {
                    $this->handleOperationError($isApi, 'post', 'update', 'users', $data['input_error']);
                }
            } else {
                $this->handleInvalidMethod($isApi, 'users/show/'.$id);
            }
        });
    }
        
        public function createUserSession($user)
{
    // Initialize user session variables
    $_SESSION['user_id'] = $user->user_id;
    $_SESSION['email'] = $user->email;
    $_SESSION['username'] = $user->username;

    // Generate access and refresh tokens
    $_SESSION['session_access_token'] = $this->generateSessionToken();
    $_SESSION['session_refresh_token'] = $this->generateSessionToken();
    //$access_token_expiry_seconds = 1200;
	//$refresh_token_expiry_seconds = 1209600;

    // Store the session in the database
    $this->userModel->addUserSession(
        $_SESSION['user_id'],
        $_SESSION['session_access_token'],
        $_SESSION['session_refresh_token']
    );

    // Redirect based on user role
    $this->redirectAfterLogin();
    
}

private function generateSessionToken()
{
    return base64_encode(bin2hex(openssl_random_pseudo_bytes(24) . time()));
}

private function redirectAfterLogin()
{
	$this->handleRequest(function($isApi) {
	    if (isset($_SESSION['selected_package'])) {
	        $this->handleSuccess($isApi, 'user', $_SESSION['user_id'], 'packages/choose/' . $_SESSION['selected_package'][0], 'login_successful', false, true);
	    } else {
	        $this->handleSuccess($isApi, 'user', $_SESSION['user_id'], 'dashboards', 'login_successful', false, true);
	    }
	});
}

        
        public function logout()
        {
        	logout();
        }
        
    }