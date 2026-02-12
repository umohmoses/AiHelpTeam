<?php
class Facebooks extends Controller{
	public function __construct(){
		
		if(!is_addon_activated('facebook_business_ai_chat')){
			redirect(404);
		}
		require APPROOT.'/views/inc/load_models.php';
	}

	public function index(){
		if(!isLoggedIn()){
			logout();
			die();
		}
		$data = [
			'chats' => facebook_chats(user_id())
		];
		$this->view('addons/facebooks/index', $data);
	}

	public function chat($id){
		if(!isLoggedIn()){
			logout();
			die();
		}
		$chat = chat($id);
		if(empty($chat)){
			redirect(404);
		}
		$data = [
			'chat' => $chat,
			'chat_messages' => chat_messages($id)
		];
		$this->view('addons/facebooks/chat', $data);
	}

	public function files(){
		if(!isLoggedIn()){
			logout();
			die();
		}
		if($_SERVER['REQUEST_METHOD'] == 'POST'){
			$facebook_file_source_id = [];
			if(isset($_POST['user_chat_files'])){
				$facebook_file_source = 'files';
				$facebook_file_source_id = array_merge($facebook_file_source_id, $_POST['user_chat_files']);
			}elseif(isset($_POST['user_chat_links'])){
				$facebook_file_source = 'links';
				$facebook_file_source_id = array_merge($facebook_file_source_id, array($_POST['user_chat_links']));
			}elseif(isset($_POST['user_chat_sitemaps'])){
				$facebook_file_source = 'sitemaps';
				$facebook_file_source_id = array_merge($facebook_file_source_id, array($_POST['user_chat_sitemaps']));
			}
			
			$facebook_file = facebook_files(user_id());
			
			$out = array_values(array_unique(array_merge((json_decode($facebook_file->facebook_file_source_id) ?? array()), $facebook_file_source_id)));
			
			$data = [
				'user' => user(user_id()),
				'facebook_file_id' => $facebook_file->facebook_file_id,
				'facebook_file_source_id' => json_encode($out)
			];
            
			if(empty($data['facebook_file_source_id'])){
				$data['input_error'][] = 'please_select_chatbot_files';
			}
			
			if(empty($data['input_error'])){
				if(empty($facebook_file)){
					$action = $this->facebookModel->addFacebookFiles($data);
				}else{
					$action = $this->facebookModel->updateFacebookFiles($data);
				}
				if($action){
					foreach($out as $file){
						$outt[] = chat_file($file)->chat_file_output_id;
						$out_files[] = chat_file($file)->chat_file;
					}
					
					$result = false;
					$vectore_store_id = $this->createVectorStore($outt);
					if(!is_array($vectore_store_id)){
						$assistant_id = $this->createAssistant($vectore_store_id);
						if(!is_array($assistant_id)){
							$datav = [
								'facebook_file_id' => $data['facebook_file_id'],
								'vector_store_id' => $vectore_store_id,
								'assistant_id' => $assistant_id,
								'chat_instructions' => cleanString($_POST['chat_instructions'])
							];
							
							$result = $this->facebookModel->updateFacebookFilesVS($datav);
							addActivityLog('facebook', user_id(), 'facebook_files_added');
							flash('user_message', 'facebook', 'facebook_files_added');
						}else{
							flash('user_message', 'facebook', $assistant_id['message'], 'danger');
						}
					}else{
						flash('user_message', 'facebook', $vectore_store_id['message'], 'danger');
					}
					flash('user_message', 'facebook', 'adding_facebook_files_failed', 'danger');
				} else{
					flash('user_message', 'facebook', 'adding_facebook_files_failed', 'danger');
				}
				redirect('facebooks/files');
				die();
			}
			$this->view('addons/facebooks/files', $data);
		}
		$data = [
			'user' => user(user_id()),
			'facebook_files' => facebook_files(user_id())
		];
		$this->view('addons/facebooks/files', $data);
	}

	public function delete($id){
		if(!isLoggedIn()){
			logout();
			die();
		}
		if($_SERVER['REQUEST_METHOD'] == 'GET'){
			$_GET = sanitize_get();
            
			$resultArray = array_diff(json_decode(facebook_files(user_id())->facebook_file_source_id), array($id));
			$facebook_files = array_values($resultArray);
            
			$data = [
				'facebook_file_source_id' => json_encode($facebook_files),
				'facebook_file_id' => facebook_files(user_id())->facebook_file_id
			];
			if($this->facebookModel->updateFacebookFiles($data)){
				addActivityLog('facebook', $id, 'widget_deleted');
				flash('user_message', 'facebooks', 'widget_deleted');
			} else{
				flash('user_message', 'widgets', 'widget_delete_failed', 'danger');
			}
		}
		redirect('facebooks/files');
		die();
	}

	public function settings(){
        $this->checkLoggedIn();
        $this->checkSubscription();
        $subscription = has_valid_subscription(user_id());
		$subscription_items = json_decode($subscription->subscription_items);
		if(!$subscription_items->accept_facebook_business_ai_chat){
			flash('user_message', 'chats', 'facebook_business_ai_chat_not_available_in_your_current_subscription', 'danger');
            redirect('packages/all');
            die();
		}
		
		$user = user(user_id());
		
        // Facebook App Credentials
        $client_id = getOption('facebook_app_id');
        $redirect_uri = URLROOT.'/users/facebook_callback';
        $auth_url = "https://api.facebook.com/oauth/authorize"
        . "?client_id={$client_id}"
        . "&redirect_uri={$redirect_uri}"
        . "&state=" . urlencode('settings')
        . "&scope=facebook_business_basic"
        . "&response_type=code";
        
		if($_SERVER['REQUEST_METHOD'] == 'POST'){			
			$facebook_ai_response_schedule = [];

			for($i = 0; $i < count($_POST['when']); $i++){
				$when = $_POST['when'][$i];
				$option = $_POST['option'][$i];
				$from = $_POST['from'][$i];
				$to = $_POST['to'][$i];
				$alternative_response = $_POST['alternative_response'][$i];
			    
				// Check if all the fields are non-empty and not just commas
				if($when && $option && $from && $to && $alternative_response){
					$combined = implode(',', [$when, $option, $from, $to, $alternative_response]);
			        
					// Ensure the combined string is not just a series of commas
					if(trim($combined, ',') !== ''){
						$facebook_ai_response_schedule[] = [$combined];
					}
				}
			}
			
			$_POST = sanitize_post();
			$data = [
				'user_id' => user_id(),
				'facebook_access_token' => cleanString($_POST['facebook_access_token']),
				'facebook_user_id' => cleanString($_POST['facebook_user_id']),
				'facebook_webhook_listener' => cleanString($_POST['facebook_webhook_listener']),
				'facebook_webhook_verify_token' => cleanString($_POST['facebook_webhook_verify_token']),
				'facebook_default_response' => cleanString($_POST['facebook_default_response']),
				'facebook_default_response_usage' => json_encode($_POST['facebook_default_response_usage']) ?? NULL,
				'send_again_for_existing_chats_after' => cleanString($_POST['send_again_for_existing_chats_after']),
				'facebook_api_version' => cleanString($_POST['facebook_api_version']),
				'facebook_ai_response_schedule' => json_encode($facebook_ai_response_schedule),
				'user' => $user
			];
			if(empty($data['input_error'])){
				if($this->userModel->updateFacebookSettings($data)){
					addActivityLog('facebook', user_id(), 'facebook_settings_updated');
					flash('user_message', 'facebook', 'facebook_settings_updated');
				} else{
					flash('user_message', 'facebook', 'facebook_settings_update_failed', 'danger');
				}
			}
			redirect('facebooks/settings');
		}
		
		$is_facebook_access_token_valid = $this->is_facebook_access_token_valid($user->facebook_access_token);

		$is_connected = false;
		if($user->facebook_user_id && $user->facebook_access_token && $is_facebook_access_token_valid){
			$is_connected = true;
		}
		
		$data = [
			'user' => $user,
			'auth_url' => $auth_url,
			'is_connected' => $is_connected
		];
		$this->view('addons/facebooks/settings', $data);
	}

	public function facebook_webhook_listener($user_uid){
// Set your Verify Token (this is the token you set up in the Meta Developer Console)
$verify_token = user_by_uid($user_uid)->facebook_webhook_verify_token; //'my_secure_verify_token_12345'

// Step 1: Handle the verification request from Meta
//if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['hub_mode']) && $_GET['hub_mode'] == 'subscribe') {
if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['hub_challenge'])){
    // Check if the verification token matches
    if (isset($_GET['hub_verify_token']) && $_GET['hub_verify_token'] === $verify_token) {
        // Respond with the challenge token to confirm the callback URL
        echo $_GET['hub_challenge'];
        exit;
    } else {
        // If tokens don't match, return an error
        echo "Error: Invalid verify token";
        exit;
    }
}

// Step 2: Handle incoming data notifications (POST request from Meta)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture the incoming data
    $inputData = file_get_contents('php://input');
    
    // Decode the JSON string into a PHP associative array
    $data = json_decode($inputData, true);
    
    // Process the received data (log it, handle it, etc.)
    // For example, log the data to a file for debugging
    file_put_contents('facebook_webhook_log.txt', print_r($data, true), FILE_APPEND);
    /*
{
  "entry": [
    {
      "id": "PAGE_ID",
      "time": 1644367323000,
      "changes": [
        {
          "field": "feed",
          "value": {
            "item": "comment",
            "post_id": "POST_ID",
            "created_time": "2025-02-08T00:00:00+0000",
            "from": {
              "id": "USER_ID",
              "name": "User Name"
            },
            "message": "This is a comment text"
          }
        }
      ]
    }
  ]
}

{
  "entry": [
    {
      "id": "PAGE_ID",
      "time": 1644367323000,
      "messaging": [
        {
          "sender": {
            "id": "USER_ID"
          },
          "recipient": {
            "id": "PAGE_ID"
          },
          "timestamp": 1644367323000,
          "message": {
            "mid": "m_mid_1234567890",
            "text": "Hello, I have a question about your product."
          }
        }
      ]
    }
  ]
}
*/
    
    $field = $data['entry'][0]['changes'][0]['field'];
    if($field=='feed'){
		// Access sender ID and message text
	    $senderId = $data['entry'][0]['changes'][0]['value']['sender']['id'] ?? '';
	    $messageText = $data['entry'][0]['changes'][0]['value']['message']['text'] ?? '';
		file_put_contents('facebook_sid_text.txt', $senderId.' - '.$messageText, FILE_APPEND);
    	$this->facebook_send_response($user_uid, $senderId, $messageText, $field);
	}elseif($field=='comments'){
		// Extracting media id and text
		$senderId = $data['entry'][0]['changes'][0]['value']['from']['id'];
		$mediaId = $data['entry'][0]['changes'][0]['value']['media']['id'] ?? '';
		$messageText = $data['entry'][0]['changes'][0]['value']['text'] ?? '';
		file_put_contents('facebook_mid_text.txt', $mediaId.' - '.$messageText, FILE_APPEND);
    	$this->facebook_send_response($user_uid, $senderId, $messageText, $field, $mediaId);
	}
    
    // Respond with a success message
    header('HTTP/1.1 200 OK');
    echo "Webhook received successfully!";
}
	}
	
	public function facebook_send_response($user_uid, $senderId, $messageText, $field, $mediaId = null, $reply=NULL){
		$response = NULL;
		if(!empty($messageText)){
        
			//Check if chat already exists. Only for Facebook
			$chat = last_chat_by_source(user_by_uid($user_uid)->user_id, 'facebook', $senderId, $field);
		
			if(empty($chat)){
				$datay = [
					'chat_subject' => 'New Facebook Chat',
					'source' => 'facebook',
					'source_id' => $senderId,
					'field' => $field,
					'chat_added_by' => user_by_uid($user_uid)->user_id,
					'visit_id' => !empty(last_visit_by_ip_address(ip_address())) ? last_visit_by_ip_address(ip_address())->visit_id : NULL,
					'widget_id' => null
				];
				$chat_id = $this->chatModel->addChat($datay);
				$data_chat = [
					'chat_id' => $chat_id
				];
			}else{
				$data_chat = [
					'chat_id' => $chat->chat_id
				];
			}
			$params = [
				'message' => $messageText,
				'wamid' => $mediaId,
				'assistant_id' => facebook_files(user_by_uid($user_uid)->user_id)->assistant_id,
				'assistant_file_id' => NULL,
				'thread_id' => NULL,
				'chat_id' => $data_chat['chat_id'],
				'user_id' => user_by_uid($user_uid)->user_id,
				'chat_instructions' => facebook_files(user_by_uid($user_uid)->user_id)->chat_instructions,
				'widget_id' => NULL,
				'is_facebook' => true,
				'start_from' => 'create_thread'
			];

			if(!isset($reply)){
		    
				$message_to_send = false; // Initialize the variable to hold the message

				foreach(json_decode(user_by_uid($user_uid)->facebook_ai_response_schedule) as $schedule){
					$should_send_message = should_send_message($schedule);
        
					if($should_send_message !== false){
						$message_to_send = $should_send_message;
						break; // Exit the loop once the first valid message is found
					}
				}
        
				if($message_to_send !== false){
    file_put_contents('facebook_params.txt', print_r($params, true), FILE_APPEND);
					$response = $this->runProcesses($params, user_by_uid($user_uid)->user_id);
					if(isset($response) && isset($response['messages'])){
						$responseMessage = $response['messages'][0];
						notificationToUser('ai_generated_message_sent', user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$data_chat['chat_id'], 'is_facebook');
					} else{
				
						$responseMessage = $should_send_message;
					
						$datay = [
							'is_bot' => NULL,
							'message' => $responseMessage,
							'chat_id' => $data_chat['chat_id'],
							'assistant_file_id' => NULL,
							'assistant_id' => NULL,
							'source' => 'facebook',
							'source_id' => $senderId,
							'wamid' => $mediaId,
							'field' => $field,
							'chat_message_added_by' => user_by_uid($user_uid)->user_id,
							'chat_subject' => label('new_chat'),
							'chat_added_by' => user_by_uid($user_uid)->user_id,
							'chat_ip_address' => ip_address(),
							'visit_id' => NULL,
							'widget_id' => NULL,
							'is_facebook_default_message' => true
						];
						$this->chatModel->addChatMessage($datay);
						notificationToUser('ai_message_not_generated_facebook_default_response_sent', user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$data_chat['chat_id'], 'is_facebook');
					}
				}else{
					if(
						(in_array('ai_respose_generation_fails', (json_decode(user_by_uid($user_uid)->facebook_default_response_usage) ?? array())) || 
							in_array('new_chat', (json_decode(user_by_uid($user_uid)->facebook_default_response_usage) ?? array())) && 
							empty(last_chat_by_source(user_by_uid($user_uid)->user_id, 'facebook', $senderId, $field))) && 
						((strtotime(now()) - strtotime(last_facebook_chat_message($data_chat['chat_id'], true)->chat_message_date_added)) > (user_by_uid($user_uid)->send_again_for_existing_chats_after*60))){
					
						$responseMessage = user_by_uid($user_uid)->facebook_default_response;
					
						$datay = [
							'is_bot' => 1,
							'message' => $responseMessage,
							'chat_id' => $data_chat['chat_id'],
							'assistant_file_id' => NULL,
							'assistant_id' => NULL,
							'source' => 'facebook',
							'source_id' => $senderId,
							'wamid' => $mediaId,
							'chat_message_added_by' => user_by_uid($user_uid)->user_id,
							'chat_subject' => label('new_facebook_chat'),
							'chat_added_by' => user_by_uid($user_uid)->user_id,
							'chat_ip_address' => ip_address(),
							'visit_id' => NULL,
							'widget_id' => NULL,
							'is_facebook_default_message' => true
						];
						$this->chatModel->addChatMessage($datay);
						notificationToUser('ai_message_not_generated_facebook_default_response_sent', user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$data_chat['chat_id'], 'is_facebook');
					}else{
						$dont_sent_message = true;
					}
				}
			}else{
				$responseMessage = $reply;
				$datay = [
					'is_bot' => NULL,
					'message' => $responseMessage,
					'chat_id' => $data_chat['chat_id'],
					'assistant_file_id' => NULL,
					'assistant_id' => NULL,
					'source' => 'facebook',
					'source_id' => $senderId,
					'wamid' => $mediaId,
					'chat_message_added_by' => user_by_uid($user_uid)->user_id,
					'chat_subject' => label('new_chat'),
					'chat_added_by' => user_by_uid($user_uid)->user_id,
					'chat_ip_address' => ip_address(),
					'visit_id' => NULL,
					'widget_id' => NULL
				];
				$this->chatModel->addChatMessage($datay);
			}
		
			$response = '';
			if(!isset($dont_sent_message)){
				if($mediaId){
					$this->comment_on_a_post($user_uid, $senderId, $responseMessage, $data_chat['chat_id'], $mediaId);
				}else{
					$this->comment_on_a_comment($user_uid, $senderId, $responseMessage, $data_chat['chat_id']);
				}
			}
		}
		return $response;
	
	}
	
	public function comment_on_a_post($user_uid, $senderId, $responseMessage, $chat_id, $page_post_id){
		// Your Facebook API credentials
		$user = user_by_uid($user_uid);
		$accessToken = $user->facebook_access_token;
		$igId = $user->facebook_user_id;
		
		// Facebook Graph API URL for posting a reply to a comment
		//https://graph.facebook.comv22.0/page_post_id/comments
		$url = "https://graph.facebook.com/".$user->facebook_api_version."/{$page_post_id}/comments";

		$data = [
		    'message' => $responseMessage
		];

		// Initialize cURL session
		$ch = curl_init($url);
		
		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Content-Type: application/json'
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		// Execute cURL request and capture the response
		$result = curl_exec($ch);

		$response = json_decode($result, true);
		
		if(json_last_error() === JSON_ERROR_NONE){
			if(isset($response) && isset($response['error'])){
				//add_notification
				notificationToUser($response['error']['message'], user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$chat_id, 'is_facebook');
			}
		}

		// Check for errors
		if(curl_errno($ch)) {
			//add_notification
			notificationToUser('Error:' . curl_error($ch), user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$chat_id, 'is_facebook');
		    //return 'Error:' . curl_error($ch);
		} else {
		    // Output the response from Facebook API
			file_put_contents(time() . uid() . "facebook_response.txt", print_r($result, true), FILE_APPEND);
			
		    return $result;
		}

		// Close the cURL session
		curl_close($ch);
	}
	
	public function comment_on_a_comment($user_uid, $senderId, $responseMessage, $chat_id, $comment_id){
		// Your Facebook API credentials
		$user = user_by_uid($user_uid);
		$accessToken = $user->facebook_access_token;
		$igId = $user->facebook_user_id;
		
		// Facebook Graph API URL for posting a reply to a comment
		//https://graph.facebook.comv22.0/page_post_id/comments
		$url = "https://graph.facebook.com/".$user->facebook_api_version."/{$comment_id}";

		$data = [
		    'message' => $responseMessage
		];

		// Initialize cURL session
		$ch = curl_init($url);
		
		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Content-Type: application/json'
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		// Execute cURL request and capture the response
		$result = curl_exec($ch);

		$response = json_decode($result, true);
		
		if(json_last_error() === JSON_ERROR_NONE){
			if(isset($response) && isset($response['error'])){
				//add_notification
				notificationToUser($response['error']['message'], user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$chat_id, 'is_facebook');
			}
		}

		// Check for errors
		if(curl_errno($ch)) {
			//add_notification
			notificationToUser('Error:' . curl_error($ch), user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$chat_id, 'is_facebook');
		    //return 'Error:' . curl_error($ch);
		} else {
		    // Output the response from Facebook API
			file_put_contents(time() . uid() . "facebook_comment_response.txt", print_r($result, true), FILE_APPEND);
			
		    return $result;
		}

		// Close the cURL session
		curl_close($ch);
	}
	
	//START : MESSAGES	
	public function fb_message($user_uid, $senderId, $responseMessage, $chat_id, $mediaId = null){
			// Your Facebook API credentials
			$user = user_by_uid($user_uid);
			$accessToken = $user->facebook_access_token;
			$igId = $user->facebook_user_id;
			
			
			if(isset($mediaId)){
				// Facebook Graph API URL for posting a reply to a comment
				//$url = "https://graph.facebook.com/{$mediaId}/replies?message=" . urlencode($responseMessage) . "&access_token={$accessToken}";
				$url = "https://graph.facebook.com/".$user->facebook_api_version."/{$mediaId}/replies?access_token={$accessToken}";

				$data = [
				    'message' => $responseMessage
				];

				// Initialize cURL session
				$ch = curl_init($url);
				
				// Set the necessary cURL options
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_HTTPHEADER, [
				    'Content-Type: application/json'
				]);
				curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

			}else{
				// Facebook Graph API URL
				$url = "https://graph.facebook.com/".user_by_uid($user_uid)->facebook_api_version."/{$igId}/messages";

				// Prepare data
				$data = array(
				    'recipient' => array(
				        'id' => $senderId
				    ),
				    'message' => array(
				        'text' => $responseMessage
				    )
				);
				
				
				// Initialize cURL session
				$ch = curl_init($url);

				// Set cURL options
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
				curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				    'Authorization: Bearer ' . $accessToken,
				    'Content-Type: application/json'
				));
			}

			// Execute cURL request and capture the response
			$result = curl_exec($ch);
    
			$response = json_decode($result, true);
			
			if(json_last_error() === JSON_ERROR_NONE){
				if(isset($response) && isset($response['error'])){
					//add_notification
					notificationToUser($response['error']['message'], user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$chat_id, 'is_facebook');
				}
			}

			// Check for errors
			if(curl_errno($ch)) {
				//add_notification
				notificationToUser('Error:' . curl_error($ch), user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$chat_id, 'is_facebook');
			    //return 'Error:' . curl_error($ch);
			} else {
			    // Output the response from Facebook API
				file_put_contents(time() . uid() . "facebook_response.txt", print_r($result, true), FILE_APPEND);
				
			    return $result;
			}

			// Close the cURL session
			curl_close($ch);
	}
	
	public function ig_image($user_uid, $senderId, $responseMessage, $attachment, $chat_id){
			// Your Facebook API credentials
			$user = user_by_uid($user_uid);
			$accessToken = $user->facebook_access_token;
			$igId = $user->facebook_user_id;
			
			//Send an image or GIF
			//$ig_id = '<IG_ID>';
			//$access_token = '<INSTAGRAM_USER_ACCESS_TOKEN>';
			//$recipient_id = '<IGSID>';
			//$image_url = '<IMAGE_OR_GIF_URL>';

		$url = "https://graph.facebook.com/".user_by_uid($user_uid)->facebook_api_version."/{$igId}/messages";
		$data = [
		    'recipient' => [
		        'id' => $senderId
		    ],
		    'message' => [
		    	'text' => $responseMessage,
		        'attachment' => [
		            'type' => 'image',
		            'payload' => [
		                'url' => $attachment
		            ]
		        ]
		    ]
		];

		// Initialize cURL session
		$ch = curl_init($url);

		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Authorization: Bearer ' . $accessToken,
		    'Content-Type: application/json'
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		// Execute the cURL request
		$result = curl_exec($ch);
    
		$response = json_decode($result, true);
		
		if(json_last_error() === JSON_ERROR_NONE){
			if(isset($response) && isset($response['error'])){
				//add_notification
				notificationToUser($response['error']['message'], user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$chat_id, 'is_facebook');
			}
		}

		// Check for errors
		if(curl_errno($ch)) {
			//add_notification
			notificationToUser('Error:' . curl_error($ch), user_by_uid($user_uid)->user_id, 'facebooks/chat/'.$chat_id, 'is_facebook');
		    //return 'Error:' . curl_error($ch);
		} else {
		    // Output the response from Facebook API
			file_put_contents(time() . uid() . "facebook_response_attachment.txt", print_r($result, true), FILE_APPEND);
			
		    return $result;
		}
	}
	
	public function ig_audio_video(){
		//Send audio or video
		$ig_id = '<IG_ID>';
		$access_token = '<INSTAGRAM_USER_ACCESS_TOKEN>';
		$recipient_id = '<IGSID>';
		$media_url = '<AUDIO_OR_VIDEO_FILE_URL>'; // This could be an audio or video URL

		$url = "https://graph.facebook.com/v22.0/{$ig_id}/messages";
		$data = [
		    'recipient' => [
		        'id' => $recipient_id
		    ],
		    'message' => [
		        'attachment' => [
		            'type' => 'audio', // or 'video' depending on the file type
		            'payload' => [
		                'url' => $media_url
		            ]
		        ]
		    ]
		];

		// Initialize cURL session
		$ch = curl_init($url);

		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Authorization: Bearer ' . $access_token,
		    'Content-Type: application/json'
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		// Execute the cURL request
		$response = curl_exec($ch);

		// Check for cURL errors
		if (curl_errno($ch)) {
		    echo 'Error:' . curl_error($ch);
		} else {
		    echo 'Response: ' . $response;
		}

		// Close cURL session
		curl_close($ch);
	}
	
	public function ig_react(){
		//React or unreact to a message
		$ig_id = '<IG_ID>';
		$access_token = '<INSTAGRAM_USER_ACCESS_TOKEN>';
		$recipient_id = '<IGSID>';
		$message_id = '<MESSAGE_ID>'; // The message ID you want to react or unreact to
		$reaction = 'love'; // Set to 'love' or any other supported reaction like 'like', 'wow', etc.

		// If you want to remove the reaction, you can set sender_action to 'unreact' and omit the reaction in the payload
		$sender_action = 'react'; // Or 'unreact' to remove the reaction

		$url = "https://graph.facebook.com/v22.0/{$ig_id}/messages";
		$data = [
		    'recipient' => [
		        'id' => $recipient_id
		    ],
		    'sender_action' => $sender_action,
		    'payload' => [
		        'message_id' => $message_id,
		        'reaction' => $reaction
		    ]
		];

		// Initialize cURL session
		$ch = curl_init($url);

		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Authorization: Bearer ' . $access_token,
		    'Content-Type: application/json'
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		// Execute the cURL request
		$response = curl_exec($ch);

		// Check for cURL errors
		if (curl_errno($ch)) {
		    echo 'Error:' . curl_error($ch);
		} else {
		    echo 'Response: ' . $response;
		}

		// Close cURL session
		curl_close($ch);
	}
	
	public function ig_send_post(){
		//Send a Published Post
		$ig_id = '<IG_ID>';
		$access_token = '<INSTAGRAM_USER_ACCESS_TOKEN>';
		$recipient_id = '<IGSID>';
		$post_id = '<POST_ID>'; // The ID of the post you want to share

		$url = "https://graph.facebook.com/v22.0/{$ig_id}/messages";
		$data = [
		    'recipient' => [
		        'id' => $recipient_id
		    ],
		    'message' => [
		        'attachment' => [
		            'type' => 'MEDIA_SHARE',
		            'payload' => [
		                'id' => $post_id
		            ]
		        ]
		    ]
		];

		// Initialize cURL session
		$ch = curl_init($url);

		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Authorization: Bearer ' . $access_token,
		    'Content-Type: application/json'
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		// Execute the cURL request
		$response = curl_exec($ch);

		// Check for cURL errors
		if (curl_errno($ch)) {
		    echo 'Error:' . curl_error($ch);
		} else {
		    echo 'Response: ' . $response;
		}

		// Close cURL session
		curl_close($ch);
	}
	//END : MESSAGES
	
	//START : COMMENTS
	public function ig_comments(){
		//Get comments
		$user_uid = user(9)->user_uid;
		$user = user_by_uid($user_uid);
		$access_token = $user->facebook_access_token;
		$igId = $user->facebook_user_id;
		//$media_id = '<IG_MEDIA_ID>'; // The media ID of the Facebook post
		//$media_id = '18056502236318067'; // The media ID of the Facebook post
		//$media_id = '17841467719963601'; // The media ID of the Facebook post

		$url = "https://graph.facebook.com/v22.0/{$media_id}/comments";

		// Initialize cURL session
		$ch = curl_init($url);

		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPGET, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Authorization: Bearer ' . $access_token,
		    'Content-Type: application/json'
		]);

		// Execute the cURL request
		$response = curl_exec($ch);

		// Check for cURL errors
		if (curl_errno($ch)) {
		    echo 'Error:' . curl_error($ch);
		} else {
		    echo 'Response: ' . $response;
		}

		// Close cURL session
		curl_close($ch);
	}
	
	public function ig_reply_comment(){
		//Reply to a comment
		$access_token = '<INSTAGRAM_USER_ACCESS_TOKEN>';
		$comment_id = '<IG_COMMENT_ID>'; // The ID of the comment to which you want to reply
		$message = 'Thanks for sharing!'; // The reply message

		$url = "https://graph.facebook.com/v22.0/{$comment_id}/replies?access_token={$access_token}";
		$data = [
		    'message' => $message
		];

		// Initialize cURL session
		$ch = curl_init($url);

		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Content-Type: application/json'
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		// Execute the cURL request
		$response = curl_exec($ch);

		// Check for cURL errors
		if (curl_errno($ch)) {
		    echo 'Error:' . curl_error($ch);
		} else {
		    echo 'Response: ' . $response;
		}

		// Close cURL session
		curl_close($ch);
	}
	//END : COMMENTS
        
	public function attachment($id){
		if(!isLoggedIn()){
			logout();
			die();
		}
		$chat = chat($id);
		if(empty($chat)){
			redirect(404);
		}
		if($_SERVER['REQUEST_METHOD'] == 'POST'){
			$_POST = sanitize_post();
			
			// Check if a file was uploaded
			if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
				$file = fileExists(APPROOT . MEDIA_FOLDER, trim($_FILES['attachment']['name']));
				$target_dir = APPROOT . MEDIA_FOLDER;
				
	            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_dir . $file)) {
			        $uploadFilePath = URLROOT . '/app' . MEDIA_FOLDER . $file;
			    } else {
			        //echo json_encode(['status' => 'error', 'message' => 'File upload failed.']);
			        $uploadFilePath = null;
			    }
			} else {
			    $uploadFilePath = null;
			}
			
			$data = [
				'reply' => cleanString($_POST['reply']),
				'attachment' => $uploadFilePath
			];

			if(empty($data['reply'])){
				$data['input_error'] = 'please_enter_reply';
			}
			if(empty($data['input_error'])){
				if(empty($data['attachment'])){
					$response = $this->ig_message(user($chat->chat_added_by)->user_uid, $chat->source_id, $data['reply'], $chat->chat_id);
				}else{
					$response = $this->ig_image(user($chat->chat_added_by)->user_uid, $chat->source_id, $data['reply'], $data['attachment'], $chat->chat_id);
				}
				
				if(isset($response['id'])){
    				$datay = [
    					'is_bot' => NULL,
    					'message' => $data['reply'],
    					'attachment' => $data['attachment'],
    					'chat_id' => $id,
    					'assistant_file_id' => NULL,
    					'assistant_id' => NULL,
    					'source' => 'facebook',
    					'source_id' => $chat->source_id,
    					'chat_message_added_by' => $chat->chat_added_by,
    					'chat_subject' => label('new_chat'),
    					'chat_added_by' => $chat->chat_added_by,
    					'chat_ip_address' => ip_address(),
    					'visit_id' => NULL,
    					'widget_id' => NULL
    				];
    				$this->chatModel->addChatMessage($datay);
					addActivityLog('facebook', $id, 'reply_added');
					flash('user_message', 'facebook', 'reply_added');
				} else{
					flash('user_message', 'facebook', 'error '.$response, 'danger');
				}
			}else{
				flash('user_message', 'facebook', $data['input_error'], 'danger');
			}
		}
		redirect('facebooks/chat/'.$chat->chat_id);
		die();
	}
	
	public function reply($id){
		if(!isLoggedIn()){
			logout();
			die();
		}
		$chat = chat($id);
		if(empty($chat)){
			redirect(404);
		}
		if($_SERVER['REQUEST_METHOD'] == 'POST'){
			$_POST = sanitize_post();
			$data = [
				'reply' => cleanString($_POST['reply'])
			];

			if(empty($data['reply'])){
				$data['input_error'] = 'please_enter_reply';
			}
			if(empty($data['input_error'])){
				$response = $this->ig_message(user($chat->chat_added_by)->user_uid, $chat->source_id, $data['reply'], $chat->chat_id, $chat->wamid);
				
				if(isset($response['id'])){
    				$datay = [
    					'is_bot' => NULL,
    					'message' => $data['reply'],
    					'chat_id' => $id,
    					'assistant_file_id' => NULL,
    					'assistant_id' => NULL,
    					'source' => 'facebook',
    					'source_id' => $chat->source_id,
    					'chat_message_added_by' => $chat->chat_added_by,
    					'chat_subject' => label('new_chat'),
    					'chat_added_by' => $chat->chat_added_by,
    					'chat_ip_address' => ip_address(),
    					'visit_id' => NULL,
    					'widget_id' => NULL
    				];
    				$this->chatModel->addChatMessage($datay);
					addActivityLog('facebook', $id, 'reply_added');
					flash('user_message', 'facebook', 'reply_added');
				} else{
					flash('user_message', 'facebook', 'error '.$response, 'danger');
				}
			}else{
				flash('user_message', 'facebook', $data['input_error'], 'danger');
			}
		}
		redirect('facebooks/chat/'.$chat->chat_id);
		die();
	}
	
	public function createVectorStore($files){
		if(!isLoggedIn()){
			logout();
			die();
		}
		$ch = curl_init();

		$url = "https://api.openai.com/v1/vector_stores";  // Replace with the actual endpoint if applicable

		$data = [
			"name" => "My Vector Store",
			"file_ids" => $files
		];

		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/json',
				'Authorization: Bearer ' . getOption('openai_api_key'),
				'OpenAI-Beta: assistants=v2'
			]);

		$response = curl_exec($ch);
    
		if(curl_errno($ch)){
			/*echo 'Error: ' . curl_error($ch);
			curl_close($ch);
			exit("Failed to create vector store.");*/
			$data['status'] = 'error';
			$data['message'] = curl_error($ch);
			return $data;
		}

		curl_close($ch);
		$responseData = json_decode($response, true);

		if(isset($responseData['id'])){
			//echo "Vector store created successfully.\n";
			return $responseData['id'];  // Return the vector store ID for further use
		} else{
			//exit("Failed to create vector store.");
			$data['status'] = 'error';
			$data['message'] = $response;
			return $data;
		}
	}

	public function createAssistant($vectorStoreId){
		if(!isLoggedIn()){
			logout();
			die();
		}
		$ch = curl_init();

		$url = "https://api.openai.com/v1/assistants";  // Replace with the actual endpoint

		$data = [
			"instructions" => '',
			"tools" => [
				["type" => "file_search"]
			],
			"tool_resources" => [
				"file_search" => [
					"vector_store_ids" => [$vectorStoreId]
				]
			],
			"model" => getOption('openai_default_assistant_model')
		];

		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/json',
				'Authorization: Bearer ' . getOption('openai_api_key'),
				'OpenAI-Beta: assistants=v2'
			]);

		$response = curl_exec($ch);

		if(curl_errno($ch)){
			$data['status'] = 'error';
			$data['message'] = curl_error($ch);
			return $data;
		}

		curl_close($ch);
		$responseData = json_decode($response, true);

		if(isset($responseData['id'])){
			//echo "Assistant created successfully.\n";
			return $responseData['id'];  // Return the assistant ID for further use
		} else{
			//exit("Failed to create assistant.");
			$data['status'] = 'error';
			$data['message'] = $response;
			return $data;
		}
	}	
	
	public function updateStatus($message, $alert, $result){
		// This function updates the status and could involve logging or displaying messages
		//file_put_contents(time() . uid() . "status.txt", print_r($result, true));
	}

	public function callPHPProcess($processNumber, $inputData){
		$url = URLROOT . '/embedded/' . $processNumber;
		$data = http_build_query($inputData);

		$options = [
			'http' => [
				'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
				'method'  => 'POST',
				'content' => $data,
			],
		];

		$context  = stream_context_create($options);
		$response = file_get_contents($url, false, $context);

		return json_decode($response, true);
	}

	public function promptUntilCompleted($processNumber, $inputData, $user_id){
		$widget_document_retries = $this->retries_timeout($user_id)['retries'];
		$widget_document_timeout = $this->retries_timeout($user_id)['timeout'];

		while($widget_document_retries > 0){
			$result = $this->callPHPProcess($processNumber, $inputData);
			$this->updateStatus("Processing...".$processNumber.json_encode($result), $result['alert'], $result);

			if($result['status'] === 'success'){
				$this->updateStatus("Completed successfully", $result['alert'], $result);
				return $result['data'];
			} elseif($result['status'] === 'error'){
				$this->updateStatus($result['message'], $result['alert'], $result);
				throw new Exception($result['message']);
			} else{
				$this->updateStatus("Retrying...", $result['alert'], $result);
				sleep($widget_document_timeout);
				$widget_document_retries--;
			}
		}

		// Handle case when $result is null
		if($result === null){
			$this->updateStatus("Failed after multiple retries", 'danger', $result);
		} else{
			$this->updateStatus("Failed after multiple retries: " . $result['message'], $result['alert'], $result);
		}
    
		throw new Exception($result['message'] ?? 'Unknown error occurred');
	}

	public function runProcesses($params, $user_id){
		$widget_document_retries = $this->retries_timeout($user_id)['retries'];
		$widget_document_timeout = $this->retries_timeout($user_id)['timeout'];

		try{
			$inputData = $params;

			$processNames = ['create_thread', 'create_thread_message', 'create_run', 'retrieve_run', 'list_messages'];
			$startIndex = array_search($params['start_from'], $processNames);
			$modifiedProcessNames = ($startIndex !== false) ? array_slice($processNames, $startIndex) : $processNames;

			foreach($modifiedProcessNames as $processNumber){
				$inputData = $this->promptUntilCompleted($processNumber, $inputData, $user_id);

				if($processNumber === 'create_thread'){
					// Update relevant fields
					$_POST['thread_id'] = $inputData['thread_id'] ?? $_POST['thread_id'];
					$_POST['chat_id'] = $inputData['chat_id'] ?? $_POST['chat_id'];
					$_POST['assistant_file_id'] = $inputData['assistant_file_id'] ?? NULL;
					$_POST['wamid'] = $inputData['wamid'] ?? NULL;
				}
				if($processNumber === 'create_thread_message'){
					$_POST['assistant_id'] = $inputData['assistant_id'] ?? $_POST['assistant_id'];
					// Handle message appending and scrolling
				}
                        
				if($processNumber === 'create_run'){
					// Update the run ID in the input data
					$_POST['run_id'] = $inputData['run_id'] ?? $_POST['run_id'];

					// Poll 'retrieve_run' process if status is 'queued' or 'in_progress'
					while(in_array($inputData['status'], ['queued', 'in_progress'])){
						$result = callPHPProcess('retrieve_run', ['run_id' => $inputData['run_id']]);
						$inputData['status'] = $result['status'];
			        
						/*if ($inputData['status'] === 'completed') {
						// If status is 'completed', retrieve and return messages
						$result = callPHPProcess('list_messages', $inputData);
						return $result;
						}*/

						if($inputData['status'] === 'failed'){
							throw new Exception("Run failed.");
						}
			        
						sleep($widget_document_timeout);
					}

					// If exited while loop and status is not 'completed', it is 'failed'
					if($inputData['status'] === 'failed'){
						throw new Exception("Run failed.");
					}
				}
			}
			return $inputData;
        
			// Trigger a click event equivalent (if needed)
			// For example: updateStatus("All steps completed successfully");

		} catch(Exception $e){
			$this->updateStatus("Error: " . $e->getMessage(), 'danger', ['message' => $e->getMessage()]);
		}
	}
	
	private function retries_timeout($user_id){
		return [
			'retries' => user($user_id)->widget_document_retries,
			'timeout' => is_numeric(user($user_id)->widget_document_timeout) ? (user($user_id)->widget_document_timeout/1000) : NULL
		];
	}
	
public function is_facebook_access_token_valid($facebook_access_token){

// Facebook API endpoint to validate the token
$validate_url = "https://graph.facebook.com/me?fields=id,username&access_token=" . $facebook_access_token;

// Initialize cURL session
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $validate_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  // To get the response as a string
curl_setopt($ch, CURLOPT_TIMEOUT, 30);  // Timeout after 30 seconds

// Execute the cURL request and get the response
$response = curl_exec($ch);

// Check for cURL errors
if ($response === false) {
    //echo "cURL Error: " . curl_error($ch);
    return false;
} else {
    // Decode the JSON response from Facebook API
    $response_data = json_decode($response, true);

    // Check if there is an error (e.g., token is invalid)
    if (!isset($response_data['username'])) {
        //echo "Your Facebook connection has been revoked or the token has expired.";
        
        // Optionally: Clear the invalid token from session or database
        //unset($facebook_access_token);  // Clear token (or use database query to nullify the token)
        return false;
    } else {
        // The token is valid
        //echo "Facebook account is connected. Token is valid!";
        return true;
    }
}

// Close cURL session
curl_close($ch);

}







}