<?php
class Instagrams extends Controller{
	public function __construct(){
		
		if(!is_addon_activated('instagram_business_ai_chat')){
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
			'chats' => instagram_chats(user_id())
		];
		$this->view('addons/instagrams/index', $data);
	}

	public function messages(){
		if(!isLoggedIn()){
			logout();
			die();
		}
		
		$chats = instagram_chats(user_id(), 'messages');
		$data = [
			'chats' => $chats
		];
		$this->view('addons/instagrams/messages', $data);
	}

	public function posts(){
		if(!isLoggedIn()){
			logout();
			die();
		}
		
		$chats = $this->chatModel->getInstagramPosts(user_id());
		$array =  (array) $chats;
		$first = reset($array);
		$last = end($array);
		$data = [
			'chats' => $chats,
			'first' => (object) $first,
			'last' => (object) $last,
		];
		
		$this->view('addons/instagrams/posts', $data);
	}
	
	public function post($id){
		if(!isLoggedIn()){
			logout();
			die();
		}
		$chat = chat($id);
		if(empty($chat)){
			redirect(404);
		}
		
		$chats = $this->chatModel->getInstagramPostComments($chat->post_id);
		$array =  (array) $chats;
		$first = reset($array);
		$last = end($array);
		$data = [
			'chats' => $chats,
			'first' => (object) $first,
			'last' => (object) $last,
		];
		
		$this->view('addons/instagrams/post', $data);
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
		$this->view('addons/instagrams/chat', $data);
	}

	public function files(){
		if(!isLoggedIn()){
			logout();
			die();
		}
		if($_SERVER['REQUEST_METHOD'] == 'POST'){
			$instagram_file_source_id = [];
			if(isset($_POST['user_chat_files'])){
				$instagram_file_source = 'files';
				$instagram_file_source_id = array_merge($instagram_file_source_id, $_POST['user_chat_files']);
			}elseif(isset($_POST['user_chat_links'])){
				$instagram_file_source = 'links';
				$instagram_file_source_id = array_merge($instagram_file_source_id, array($_POST['user_chat_links']));
			}elseif(isset($_POST['user_chat_sitemaps'])){
				$instagram_file_source = 'sitemaps';
				$instagram_file_source_id = array_merge($instagram_file_source_id, array($_POST['user_chat_sitemaps']));
			}
			
			$instagram_file = instagram_files(user_id());
			
			$out = array_values(array_unique(array_merge((json_decode($instagram_file->instagram_file_source_id) ?? array()), $instagram_file_source_id)));
			
			$data = [
				'user' => user(user_id()),
				'instagram_file_id' => $instagram_file->instagram_file_id,
				'instagram_file_source_id' => json_encode($out)
			];
            
			if(empty($data['instagram_file_source_id'])){
				$data['input_error'][] = 'please_select_chatbot_files';
			}
			
			if(empty($data['input_error'])){
				if(empty($instagram_file)){
					$action = $this->instagramModel->addInstagramFiles($data);
				}else{
					$action = $this->instagramModel->updateInstagramFiles($data);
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
								'instagram_file_id' => $data['instagram_file_id'],
								'vector_store_id' => $vectore_store_id,
								'assistant_id' => $assistant_id,
								'chat_instructions' => cleanString($_POST['chat_instructions'])
							];
							
							$result = $this->instagramModel->updateInstagramFilesVS($datav);
							addActivityLog('instagram', user_id(), 'instagram_files_added');
							flash('user_message', 'instagram', 'instagram_files_added');
						}else{
							flash('user_message', 'instagram', $assistant_id['message'], 'danger');
						}
					}else{
						flash('user_message', 'instagram', $vectore_store_id['message'], 'danger');
					}
					flash('user_message', 'instagram', 'adding_instagram_files_failed', 'danger');
				} else{
					flash('user_message', 'instagram', 'adding_instagram_files_failed', 'danger');
				}
				redirect('instagrams/files');
				die();
			}
			$this->view('addons/instagrams/files', $data);
		}
		$data = [
			'user' => user(user_id()),
			'instagram_files' => instagram_files(user_id())
		];
		$this->view('addons/instagrams/files', $data);
	}

	public function delete($id){
		if(!isLoggedIn()){
			logout();
			die();
		}
		if($_SERVER['REQUEST_METHOD'] == 'GET'){
			$_GET = sanitize_get();
            
			$resultArray = array_diff(json_decode(instagram_files(user_id())->instagram_file_source_id), array($id));
			$instagram_files = array_values($resultArray);
            
			$data = [
				'instagram_file_source_id' => json_encode($instagram_files),
				'instagram_file_id' => instagram_files(user_id())->instagram_file_id
			];
			if($this->instagramModel->updateInstagramFiles($data)){
				addActivityLog('instagram', $id, 'widget_deleted');
				flash('user_message', 'instagrams', 'widget_deleted');
			} else{
				flash('user_message', 'widgets', 'widget_delete_failed', 'danger');
			}
		}
		redirect('instagrams/files');
		die();
	}

	public function settings(){
        $this->checkLoggedIn();
        $this->checkSubscription();
        $subscription = has_valid_subscription(user_id());
		$subscription_items = json_decode($subscription->subscription_items);
		if(!$subscription_items->accept_facebook_business_ai_chat){
			flash('user_message', 'chats', 'instagram_business_ai_chat_not_available_in_your_current_subscription', 'danger');
            redirect('packages/all');
            die();
		}
		
		$user = user(user_id());
		
        // Instagram App Credentials
        $client_id = getOption('instagram_app_id');
        $redirect_uri = URLROOT.'/users/instagram_callback';
        /*$auth_url = "https://api.instagram.com/oauth/authorize"
        . "?client_id={$client_id}"
        . "&redirect_uri={$redirect_uri}"
        . "&state=" . urlencode('settings')
        . "&scope=instagram_business_basic"
        . "&response_type=code";*/
        $auth_url = "https://www.instagram.com/oauth/authorize?enable_fb_login=0&force_authentication=1&client_id={$client_id}&redirect_uri={$redirect_uri}&response_type=code&state=settings&scope=instagram_business_basic%2Cinstagram_business_manage_messages%2Cinstagram_business_manage_comments%2Cinstagram_business_content_publish%2Cinstagram_business_manage_insights";
        
		if($_SERVER['REQUEST_METHOD'] == 'POST'){			
			$instagram_ai_response_schedule = [];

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
						$instagram_ai_response_schedule[] = [$combined];
					}
				}
			}
			
			$_POST = sanitize_post();
			$data = [
				'user_id' => user_id(),
				'instagram_access_token' => cleanString($_POST['instagram_access_token']),
				'instagram_user_id' => cleanString($_POST['instagram_user_id']),
				'instagram_default_response' => cleanString($_POST['instagram_default_response']),
				'instagram_default_response_usage' => json_encode($_POST['instagram_default_response_usage']) ?? NULL,
				'send_again_for_existing_chats_after' => cleanString($_POST['send_again_for_existing_chats_after']),
				'instagram_ai_response_schedule' => json_encode($instagram_ai_response_schedule),
				'user' => $user
			];
			if(empty($data['input_error'])){
				if($this->userModel->updateInstagramSettings($data)){
					addActivityLog('instagram', user_id(), 'instagram_settings_updated');
					flash('user_message', 'instagram', 'instagram_settings_updated');
				} else{
					flash('user_message', 'instagram', 'instagram_settings_update_failed', 'danger');
				}
			}
			redirect('instagrams/settings');
		}
		
		$is_instagram_access_token_valid = $this->is_instagram_access_token_valid($user->instagram_access_token);

		$is_connected = false;
		if($user->instagram_user_id && $user->instagram_access_token){
			$is_connected = true;
		}
		
		$data = [
			'user' => $user,
			'auth_url' => $auth_url,
			'is_connected' => $is_connected,
			'connected_ig_account' => $is_instagram_access_token_valid
		];
		$this->view('addons/instagrams/settings', $data);
	}

	public function instagram_webhook_listener($user_uid){
		// Set your Verify Token (this is the token you set up in the Meta Developer Console)
		$verify_token = user_by_uid($user_uid)->instagram_webhook_verify_token; //'my_secure_verify_token_12345'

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
			file_put_contents('webhook_log.txt', print_r($data, true), FILE_APPEND);
			
			if(isset($data['entry'][0]['changes'][0]['field']) && $data['entry'][0]['changes'][0]['field']=='comments'){
			$field = $data['entry'][0]['changes'][0]['field'];
				// Extracting media id and text
				$senderId = $data['entry'][0]['changes'][0]['value']['from']['id'];
				$recipientId = $data['entry'][0]['id'];
				$mediaId = $data['entry'][0]['changes'][0]['value']['id'] ?? '';
				$postId = $data['entry'][0]['changes'][0]['value']['media']['id'] ?? '';
				$parentId = $data['entry'][0]['changes'][0]['value']['parent_id'] ?? $data['entry'][0]['changes'][0]['value']['id'];
				$messageText = $data['entry'][0]['changes'][0]['value']['text'] ?? '';
				$senderUsername = $data['entry'][0]['changes'][0]['value']['from']['username'] ?? '';
				
				$user = $this->userModel->getUserByInstagramIgsid($recipientId);
			file_put_contents('webhook_loguser.txt', print_r($user, true), FILE_APPEND);
				if(empty($user)){
				$owner = $this->instagram_igsid($recipientId);
				$user = $this->userModel->getUserByInstagramUserId($owner['id']);
				file_put_contents('mid_text.txt', $mediaId.' - '.$messageText, FILE_APPEND);
				
				$datai = [
					'instagram_igsid' => $recipientId,
					'user_id' => $user->user_id
				];
				$in = $this->userModel->updateInstagramIgsid($datai);
				}
				$this->instagram_username($user->user_id, $recipientId);
				$instagram_media_content = $this->instagram_media_content($user, $postId);

				if(isset($instagram_media_content['media_url'])){
				    if(!$this->instagramModel->getInstagramMedia($instagram_media_content['id'])){
    				    $datam = [
        					'instagram_media_mediaid' => $instagram_media_content['id'],
        					'instagram_media_type' => $instagram_media_content['media_type'],
        					'instagram_media_url' => $instagram_media_content['media_url'],
        					'instagram_media_owner' => $instagram_media_content['owner']['id'] ?? $instagram_media_content['owner']['username'],
        					'instagram_media_permalink' => $instagram_media_content['permalink'],
        					'instagram_media_caption' => $instagram_media_content['caption'] ?? null
        				];
        				$this->instagramModel->addInstagramMedia($datam);
				    }
				}
				
				if($senderId != $user->instagram_igsid){
					$this->instagram_send_response($user->user_uid, $senderId, $messageText, $field, $mediaId, $parentId, $postId);
				}
			}elseif(isset($data['entry'][0]['messaging'])){
				// Access sender ID and message text
				$senderId = $data['entry'][0]['messaging'][0]['sender']['id'];
				$recipientId = $data['entry'][0]['messaging'][0]['recipient']['id'];
				$messageText = $data['entry'][0]['messaging'][0]['message']['text'];
				
				$user = $this->userModel->getUserByInstagramIgsid($recipientId);
				if(empty($user)){
				$owner = $this->instagram_igsid($recipientId);
				$user = $this->userModel->getUserByInstagramUserId($owner['id']);
				file_put_contents('sid_text.txt', $senderId.' - '.$messageText, FILE_APPEND);
				
				$datai = [
					'instagram_igsid' => $recipientId,
					'user_id' => $user->user_id
				];
				$in = $this->userModel->updateInstagramIgsid($datai);
				}
				$this->instagram_username($user->user_id, $senderId);
				if($senderId != $user->instagram_igsid){
				$this->instagram_send_response($user->user_uid, $senderId, $messageText, 'messages');
				}
			}
			
			// Respond with a success message
			header('HTTP/1.1 200 OK');
			echo "Webhook received successfully!";
		}
	}
	
	public function instagram_media_content($user, $media_id){
			$accessToken = $user->instagram_access_token;
			$igId = $user->instagram_user_id;
			$instagram_api_version = $user->instagram_api_version;
	      $user_info_url = "https://graph.instagram.com/".$instagram_api_version."/".$media_id."?fields=id,media_type,media_url,owner,permalink,caption,timestamp&access_token=" . $accessToken;

        // Send a GET request using cURL
        $ch = curl_init($user_info_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        
        // Decode the response
        $user_data = json_decode($response, true);
        file_put_contents('instagram_content.txt', print_r($user_data, true), FILE_APPEND);
        file_put_contents('instagram_content1.txt', print_r($user, true), FILE_APPEND);
        file_put_contents('instagram_content2.txt', print_r($media_id, true), FILE_APPEND);
        return $user_data;
	}

	public function instagram_send_response($user_uid, $senderId, $messageText, $field, $mediaId = null, $parentId = null, $postId = null, $reply=NULL){
		$response = NULL;
		if(!empty($messageText)){
			//Check if chat already exists. Only for Instagram
			if($field == 'messages'){
				$chat = last_chat_by_source(user_by_uid($user_uid)->user_id, 'instagram', $senderId, $field);
				$source_id = $senderId;
			}else{
				$chat = last_chat_by_source(user_by_uid($user_uid)->user_id, 'instagram', $parentId, $field);
				$source_id = $parentId;
			}
			if(empty($chat)){
				$datay = [
					'chat_subject' => 'New Instagram Chat',
					'source' => 'instagram',
					'source_id' => $source_id,
					'post_id' => $postId ?? null,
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
    file_put_contents('should_send_new.txt', print_r($data_chat, true), FILE_APPEND);
			
			$params = [
				'message' => $messageText,
				'wamid' => $mediaId,
				'assistant_id' => instagram_files(user_by_uid($user_uid)->user_id)->assistant_id,
				'assistant_file_id' => NULL,
				'thread_id' => NULL,
				'chat_id' => $data_chat['chat_id'],
				'user_id' => user_by_uid($user_uid)->user_id,
				'chat_instructions' => instagram_files(user_by_uid($user_uid)->user_id)->chat_instructions,
				'widget_id' => NULL,
				'is_instagram' => true,
				'start_from' => 'create_thread'
			];

			if(!isset($reply)){
				$message_to_send = false; // Initialize the variable to hold the message

				foreach(json_decode(user_by_uid($user_uid)->instagram_ai_response_schedule) as $schedule){
					$should_send_message = should_send_message($schedule);
    file_put_contents('shoul_send_message1.txt', print_r($schedule, true), FILE_APPEND);
    file_put_contents('shoul_send_message2.txt', print_r($should_send_message, true), FILE_APPEND);
        
					if($should_send_message !== false){
						$message_to_send = $should_send_message;
						break; // Exit the loop once the first valid message is found
					}
				}
    file_put_contents('messag_to_send.txt', print_r($message_to_send, true), FILE_APPEND);
        
				if($message_to_send !== false){
    file_put_contents('params.txt', print_r($params, true), FILE_APPEND);
					$response = $this->runProcesses($params, user_by_uid($user_uid)->user_id);
					if(isset($response) && isset($response['messages'])){
						$responseMessage = $response['messages'][0];
						notificationToUser('ai_generated_message_sent', user_by_uid($user_uid)->user_id, 'instagrams/chat/'.$data_chat['chat_id'], 'is_instagram');
					} else{
						$dataz = [
							'message' => $messageText,
							'chat_id' => $data_chat['chat_id'],
							'assistant_file_id' => NULL,
							'assistant_id' => NULL,
							'source' => 'instagram',
							'source_id' => $senderId,
							'wamid' => null,
							'chat_message_added_by' => user_by_uid($user_uid)->user_id,
							'chat_subject' => label('new_instagram_chat'),
							'chat_added_by' => user_by_uid($user_uid)->user_id,
							'chat_ip_address' => ip_address(),
							'visit_id' => NULL,
							'widget_id' => NULL,
							'is_instagram_default_message' => null
						];
						$this->chatModel->addChatMessage($dataz);
				
						$responseMessage = $should_send_message;
					
						$datay = [
							'is_bot' => 1,
							'message' => $responseMessage,
							'chat_id' => $data_chat['chat_id'],
							'assistant_file_id' => NULL,
							'assistant_id' => NULL,
							'source' => 'instagram',
							'source_id' => $senderId,
							'wamid' => $mediaId,
							'field' => $field,
							'chat_message_added_by' => user_by_uid($user_uid)->user_id,
							'chat_subject' => label('new_chat'),
							'chat_added_by' => user_by_uid($user_uid)->user_id,
							'chat_ip_address' => ip_address(),
							'visit_id' => NULL,
							'widget_id' => NULL,
							'is_instagram_default_message' => true
						];
						$this->chatModel->addChatMessage($datay);
						
						notificationToUser('ai_message_not_generated_instagram_default_response_sent', user_by_uid($user_uid)->user_id, 'instagrams/chat/'.$data_chat['chat_id'], 'is_instagram');
					}
				}else{
					if(
						(in_array('ai_respose_generation_fails', (json_decode(user_by_uid($user_uid)->instagram_default_response_usage) ?? array())) || 
							in_array('new_chat', (json_decode(user_by_uid($user_uid)->instagram_default_response_usage) ?? array())) && 
							empty(last_chat_by_source(user_by_uid($user_uid)->user_id, 'instagram', $senderId, $field)))){
						/* && 
						((strtotime(now()) - strtotime(last_instagram_chat_message($data_chat['chat_id'], true)->chat_message_date_added)) > (user_by_uid($user_uid)->send_again_for_existing_chats_after*60))*/
						
						$dataz = [
							'is_bot' => null,
							'message' => $messageText,
							'chat_id' => $data_chat['chat_id'],
							'assistant_file_id' => NULL,
							'assistant_id' => NULL,
							'source' => 'instagram',
							'source_id' => $senderId,
							'wamid' => null,
							'chat_message_added_by' => user_by_uid($user_uid)->user_id,
							'chat_subject' => label('new_instagram_chat'),
							'chat_added_by' => user_by_uid($user_uid)->user_id,
							'chat_ip_address' => ip_address(),
							'visit_id' => NULL,
							'widget_id' => NULL,
							'is_instagram_default_message' => null
						];
						$this->chatModel->addChatMessage($dataz);
					
						$responseMessage = user_by_uid($user_uid)->instagram_default_response;
					
						$datay = [
							'is_bot' => 1,
							'message' => $responseMessage,
							'chat_id' => $data_chat['chat_id'],
							'assistant_file_id' => NULL,
							'assistant_id' => NULL,
							'source' => 'instagram',
							'source_id' => $senderId,
							'wamid' => $mediaId,
							'chat_message_added_by' => user_by_uid($user_uid)->user_id,
							'chat_subject' => label('new_instagram_chat'),
							'chat_added_by' => user_by_uid($user_uid)->user_id,
							'chat_ip_address' => ip_address(),
							'visit_id' => NULL,
							'widget_id' => NULL,
							'is_instagram_default_message' => true
						];
						$this->chatModel->addChatMessage($datay);
						
						notificationToUser('ai_message_not_generated_instagram_default_response_sent', user_by_uid($user_uid)->user_id, 'instagrams/chat/'.$data_chat['chat_id'], 'is_instagram');
					}else{
						$dont_sent_message = true;
					}
				}
			}else{
				/*
				$datay = [
					'is_bot' => NULL,
					'message' => $messageText,
					'chat_id' => NULL,
					'assistant_file_id' => NULL,
					'assistant_id' => NULL,
					'source' => 'instagram',
					'source_id' => $senderId.'-'.$field,
					'chat_message_added_by' => user_by_uid($user_uid)->user_id,
					'chat_subject' => label('new_chat'),
					'chat_added_by' => user_by_uid($user_uid)->user_id,
					'chat_ip_address' => ip_address(),
					'visit_id' => NULL,
					'widget_id' => NULL
				];
			
				$this->chatModel->addChatMessage(array_merge($datay, $data_chat));*/
				$responseMessage = $reply;
				$datay = [
					'is_bot' => NULL,
					'message' => $responseMessage,
					'chat_id' => $data_chat['chat_id'],
					'assistant_file_id' => NULL,
					'assistant_id' => NULL,
					'source' => 'instagram',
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
				//Add comment_id for replies
				if($mediaId){
					$this->ig_message($user_uid, $senderId, $responseMessage, $data_chat['chat_id'], $mediaId);
				}else{
					$this->ig_message($user_uid, $senderId, $responseMessage, $data_chat['chat_id']);
				}
			}
		}
		return $response;
	
	}
	
	//START : MESSAGES
	public function ig_message($user_uid, $senderId, $responseMessage, $chat_id, $mediaId = null){
    file_put_contents('should_send_new.txt', print_r($responseMessage, true), FILE_APPEND);
			// Your Instagram API credentials
			$user = user_by_uid($user_uid);
			$accessToken = $user->instagram_access_token;
			$igId = $user->instagram_user_id;
			
			if(isset($mediaId)){
				// Instagram Graph API URL for posting a reply to a comment
				//$url = "https://graph.instagram.com/{$mediaId}/replies?message=" . urlencode($responseMessage) . "&access_token={$accessToken}";
				$url = "https://graph.instagram.com/".$user->instagram_api_version."/{$mediaId}/replies?access_token={$accessToken}";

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
				// Instagram Graph API URL
				$url = "https://graph.instagram.com/".user_by_uid($user_uid)->instagram_api_version."/{$igId}/messages";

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
					notificationToUser($response['error']['message'], user_by_uid($user_uid)->user_id, 'instagrams/chat/'.$chat_id, 'is_instagram');
				}
			}

			// Check for errors
			if(curl_errno($ch)) {
				//add_notification
				notificationToUser('Error:' . curl_error($ch), user_by_uid($user_uid)->user_id, 'instagrams/chat/'.$chat_id, 'is_instagram');
			    //return 'Error:' . curl_error($ch);
			} else {
			    // Output the response from Instagram API
				file_put_contents(time() . uid() . "response.txt", print_r($result, true), FILE_APPEND);
				
			    return $result;
			}

			// Close the cURL session
			curl_close($ch);
	}
	
	public function ig_image($user_uid, $senderId, $responseMessage, $attachment, $chat_id){
			// Your Instagram API credentials
			$user = user_by_uid($user_uid);
			$accessToken = $user->instagram_access_token;
			$igId = $user->instagram_user_id;
			
			//Send an image or GIF
			//$ig_id = '<IG_ID>';
			//$access_token = '<INSTAGRAM_USER_ACCESS_TOKEN>';
			//$recipient_id = '<IGSID>';
			//$image_url = '<IMAGE_OR_GIF_URL>';

		$url = "https://graph.instagram.com/".user_by_uid($user_uid)->instagram_api_version."/{$igId}/messages";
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
				notificationToUser($response['error']['message'], user_by_uid($user_uid)->user_id, 'instagrams/chat/'.$chat_id, 'is_instagram');
			}
		}

		// Check for errors
		if(curl_errno($ch)) {
			//add_notification
			notificationToUser('Error:' . curl_error($ch), user_by_uid($user_uid)->user_id, 'instagrams/chat/'.$chat_id, 'is_instagram');
		    //return 'Error:' . curl_error($ch);
		} else {
		    // Output the response from Instagram API
			file_put_contents(time() . uid() . "response_attachment.txt", print_r($result, true), FILE_APPEND);
			
		    return $result;
		}
	}
	
public function instagram_igsid($receiverId) {
    $user =user(9);
        if($user->instagram_user_id && !($user->instagram_igsid)){
            $instagram_access_token = $user->instagram_access_token;
    
            $user_info_url = "https://graph.instagram.com/".$user->instagram_api_version."/".$receiverId."?fields=id,username&access_token=" . $instagram_access_token;
    
            // Send a GET request using cURL
            $ch = curl_init($user_info_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
    
            // Check if there was an error with the cURL request
            if(curl_errno($ch)) {
                // Log the error (you can write this to a log file instead of printing)
                file_put_contents('instagram_error_log.txt', 'Error: ' . curl_error($ch) . "\n", FILE_APPEND);
                curl_close($ch);
            }
    
            curl_close($ch);
    
            // Decode the response
            $user_data = json_decode($response, true);
    
            file_put_contents('instagram_usernameXX.txt', print_r($user_data, true), FILE_APPEND);
    
            // Check if there was a valid username and ID
            if (isset($user_data['username']) && isset($user_data['id'])) {
                $username = $user_data['username'];
                $id = $user_data['id'];
                $out = [
                    'username' => $username,
                    'id' => $id
                ];
    
                // Return the valid data and stop the loop
                return $out;
            }
        }

    // If no valid data was found, return false
    return false;
}
    
public function instagram_username($user_id, $instagram_igsid) {
	$user = user($user_id);
            $instagram_access_token = $user->instagram_access_token;
    
            $user_info_url = "https://graph.instagram.com/".$user->instagram_api_version."/".$instagram_igsid."?fields=id,username,name&access_token=" . $instagram_access_token;
    
            // Send a GET request using cURL
            $ch = curl_init($user_info_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
    
            // Check if there was an error with the cURL request
            if(curl_errno($ch)) {
                // Log the error (you can write this to a log file instead of printing)
                file_put_contents('instagram_error_log_username.txt', 'Error: ' . curl_error($ch) . "\n", FILE_APPEND);
                curl_close($ch);
            }
    
            curl_close($ch);
    
            // Decode the response
            $user_data = json_decode($response, true);
    
            file_put_contents('instagram_usernameXX_username.txt', print_r($user_data, true), FILE_APPEND);
    
            // Check if there was a valid username and ID
            if (isset($user_data['username']) && isset($user_data['id'])) {
                $name = $user_data['name'];
                $username = $user_data['username'];
                $id = $user_data['id'];
                if(empty($this->instagramModel->getInstagramUserByIgSId($id))){
	                $out = [
	                    'instagram_user_name' => $name,
	                    'instagram_user_username' => $username,
	                    'instagram_user_igsid' => $id
	                ];
	                $this->instagramModel->addInstagramUser($out);
				}
    
                //return $out;
            }

    // If no valid data was found, return false
    return false;
}


    
	
	public function ig_audio_video(){
		//Send audio or video
		$ig_id = '<IG_ID>';
		$access_token = '<INSTAGRAM_USER_ACCESS_TOKEN>';
		$recipient_id = '<IGSID>';
		$media_url = '<AUDIO_OR_VIDEO_FILE_URL>'; // This could be an audio or video URL

		$url = "https://graph.instagram.com/v22.0/{$ig_id}/messages";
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

		$url = "https://graph.instagram.com/v22.0/{$ig_id}/messages";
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

		$url = "https://graph.instagram.com/v22.0/{$ig_id}/messages";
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
		$access_token = $user->instagram_access_token;
		$igId = $user->instagram_user_id;
		//$media_id = '<IG_MEDIA_ID>'; // The media ID of the Instagram post
		//$media_id = '18056502236318067'; // The media ID of the Instagram post
		//$media_id = '17841467719963601'; // The media ID of the Instagram post

		$url = "https://graph.instagram.com/v22.0/{$media_id}/comments";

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

		$url = "https://graph.instagram.com/v22.0/{$comment_id}/replies?access_token={$access_token}";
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
				$result = json_decode($response, true);
				if(isset($result['message_id'])){
    				$datay = [
    					'is_bot' => 1,
    					'message' => $data['reply'],
    					'attachment' => $data['attachment'],
    					'chat_id' => $id,
    					'assistant_file_id' => NULL,
    					'assistant_id' => NULL,
    					'source' => 'instagram',
    					'source_id' => $chat->source_id,
    					'chat_message_added_by' => $chat->chat_added_by,
    					'chat_subject' => label('new_chat'),
    					'chat_added_by' => $chat->chat_added_by,
    					'chat_ip_address' => ip_address(),
    					'visit_id' => NULL,
    					'widget_id' => NULL
    				];
    				$this->chatModel->addChatMessage($datay);
					addActivityLog('instagram', $id, 'reply_added');
					flash('user_message', 'instagram', 'reply_added');
				} else{
					flash('user_message', 'instagram', 'error '.$response, 'danger');
				}
			}else{
				flash('user_message', 'instagram', $data['input_error'], 'danger');
			}
		}
		redirect('instagrams/chat/'.$chat->chat_id);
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
			    $getLastInstagramChatMessageWithMediaId = $this->chatModel->getLastInstagramChatMessageWithMediaId($chat->chat_id);
				$response = $this->ig_message(user($chat->chat_added_by)->user_uid, $chat->source_id, $data['reply'], $chat->chat_id, $getLastInstagramChatMessageWithMediaId->wamid);
				$result = json_decode($response, true);
				if(isset($result['id'])){
    				$datay = [
    					'is_bot' => 1,
    					'message' => $data['reply'],
    					'chat_id' => $id,
    					'assistant_file_id' => NULL,
    					'assistant_id' => NULL,
    					'source' => 'instagram',
    					'source_id' => $chat->source_id,
    					'chat_message_added_by' => $chat->chat_added_by,
    					'chat_subject' => label('new_chat'),
    					'chat_added_by' => $chat->chat_added_by,
    					'chat_ip_address' => ip_address(),
    					'visit_id' => NULL,
    					'widget_id' => NULL
    				];
    				$this->chatModel->addChatMessage($datay);
					addActivityLog('instagram', $id, 'reply_added');
					flash('user_message', 'instagram', 'reply_added');
				} else{
					flash('user_message', 'instagram', 'error '.$response, 'danger');
				}
			}
		}
		redirect('instagrams/chat/'.$chat->chat_id);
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
    file_put_contents('paramssss'.uid().'.txt', print_r($response, true), FILE_APPEND);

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
    file_put_contents('params'.uid().'.txt', print_r($inputData, true), FILE_APPEND);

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
			        
						if ($inputData['run_status'] === 'completed') {
						// If status is 'completed', retrieve and return messages
						$result = callPHPProcess('list_messages', $inputData);
						return $result;
						}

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
	
public function is_instagram_access_token_valid($instagram_access_token){

// Instagram API endpoint to validate the token
$validate_url = "https://graph.instagram.com/me?fields=id,username&access_token=" . $instagram_access_token;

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
    // Decode the JSON response from Instagram API
    $response_data = json_decode($response, true);

    // Check if there is an error (e.g., token is invalid)
    if (!isset($response_data['username'])) {
        //echo "Your Instagram connection has been revoked or the token has expired.";
        
        // Optionally: Clear the invalid token from session or database
        //unset($instagram_access_token);  // Clear token (or use database query to nullify the token)
        return false;
    } else {
        // The token is valid
        //echo "Instagram account is connected. Token is valid!";
        return $response_data;
    }
}

// Close cURL session
curl_close($ch);

}

public function instagram_disconnect(){
    
		                    $datai = [
		                    	'instagram_user_id' => null,
		                    	'instagram_access_token' => null,
		                    	'instagram_igsid' => null,
		                    	'user_id' => user_id()
		                    ];
		                    $in = $this->userModel->updateInstagramUserId($datai);
					flash('user_message', 'instagram', 'instagram_account_disconnected');
			        redirect('instagrams/settings');
			        die();

}





}