<?php
class Whatsapps extends Controller{
	public function __construct(){
		
		if(!is_addon_activated('whatsapp_business_ai_chat')){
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
			'chats' => whatsapp_chats(user_id())
		];
		$this->view('addons/whatsapps/index', $data);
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
			'chat_messages' => chat_messages($id)
		];
		$this->view('addons/whatsapps/chat', $data);
	}

	public function files(){
		if(!isLoggedIn()){
			logout();
			die();
		}
		if($_SERVER['REQUEST_METHOD'] == 'POST'){
			$whatsapp_file_source_id = [];
			if(isset($_POST['user_chat_files'])){
				$whatsapp_file_source = 'files';
				$whatsapp_file_source_id = array_merge($whatsapp_file_source_id, $_POST['user_chat_files']);
			}elseif(isset($_POST['user_chat_links'])){
				$whatsapp_file_source = 'links';
				$whatsapp_file_source_id = array_merge($whatsapp_file_source_id, array($_POST['user_chat_links']));
			}elseif(isset($_POST['user_chat_sitemaps'])){
				$whatsapp_file_source = 'sitemaps';
				$whatsapp_file_source_id = array_merge($whatsapp_file_source_id, array($_POST['user_chat_sitemaps']));
			}
			
			$whatsapp_file = whatsapp_files(user_id());
			
			$out = array_values(array_unique(array_merge((json_decode($whatsapp_file->whatsapp_file_source_id) ?? array()), $whatsapp_file_source_id)));
			
			$data = [
				'user' => user(user_id()),
				'whatsapp_file_id' => $whatsapp_file->whatsapp_file_id,
				'whatsapp_file_source_id' => json_encode($out)
			];
            
			if(empty($data['whatsapp_file_source_id'])){
				$data['input_error'][] = 'please_select_chatbot_files';
			}
			
			if(empty($data['input_error'])){
				if(empty($whatsapp_file)){
					$action = $this->whatsappModel->addWhatsappFiles($data);
				}else{
					$action = $this->whatsappModel->updateWhatsappFiles($data);
				}
				if($action){
				    
				    $dataT = [
        				'user_id' => user_id(),
        				'whatsapp_tools' => !empty($_POST['whatsapp_tools']) ? json_encode($_POST['whatsapp_tools']) : NULL,
        				'user' => user(user_id())
        			];
        			$this->userModel->updateWhatsappTools($dataT);
        				    
					foreach($out as $file){
						$outt[] = chat_file($file)->chat_file_output_id;
						$out_files[] = chat_file($file)->chat_file;
					}
					
					$generate_tool_text_files = generate_tool_text_files($_POST['whatsapp_tools']);
					$array = !empty($generate_tool_text_files) ? array_merge($outt, $generate_tool_text_files) : $outt;
										
					$result = false;
					$vector_store = ai_create_vector_store(implode(",", $array));
					if($vector_store['status'] == 'success'){

						$whatsapp_tools = json_decode(user(user_id())->whatsapp_tools);

						$tools = openai_tools_processor($whatsapp_tools, user_id());

						$assistant = ai_create_assistant_v2($vector_store['vector_store_id'], '', $tools);
						if($assistant['status'] == 'success'){
							$datav = [
								'whatsapp_file_id' => $data['whatsapp_file_id'],
								'vector_store_id' => $vector_store['vector_store_id'],
								'assistant_id' => $assistant['assistant_id'],
								'chat_instructions' => cleanString($_POST['chat_instructions'])
							];
							
							$result = $this->whatsappModel->updateWhatsappFilesVS($datav);
							addActivityLog('whatsapp', user_id(), 'whatsapp_files_added');
							flash('user_message', 'whatsapp', 'whatsapp_files_added');
						}else{
							flash('user_message', 'whatsapp', $assistant['message'], 'danger');
						}
					}else{
						flash('user_message', 'whatsapp', $vector_store['message'], 'danger');
					}
					flash('user_message', 'whatsapp', 'adding_whatsapp_files_failed', 'danger');
				} else{
					flash('user_message', 'whatsapp', 'adding_whatsapp_files_failed', 'danger');
				}
				redirect('whatsapps/files');
				die();
			}
			$this->view('addons/whatsapps/files', $data);
		}
		$data = [
			'user' => user(user_id()),
			'whatsapp_files' => whatsapp_files(user_id())
		];
		$this->view('addons/whatsapps/files', $data);
	}

	public function delete($id){
		if(!isLoggedIn()){
			logout();
			die();
		}
		if($_SERVER['REQUEST_METHOD'] == 'GET'){
			$_GET = sanitize_get();
            
			$resultArray = array_diff(json_decode(whatsapp_files(user_id())->whatsapp_file_source_id), array($id));
			$whatsapp_files = array_values($resultArray);
            
			$data = [
				'whatsapp_file_source_id' => json_encode($whatsapp_files),
				'whatsapp_file_id' => whatsapp_files(user_id())->whatsapp_file_id
			];
			if($this->whatsappModel->updateWhatsappFiles($data)){
				addActivityLog('whatsapp', $id, 'widget_deleted');
				flash('user_message', 'whatsapps', 'widget_deleted');
			} else{
				flash('user_message', 'widgets', 'widget_delete_failed', 'danger');
			}
		}
		redirect('whatsapps/files');
		die();
	}

	public function settings(){
		if(!isLoggedIn()){
			logout();
			die();
		}
		$user = user(user_id());
		if($_SERVER['REQUEST_METHOD'] == 'POST'){
			$whatsapp_ai_response_schedule = [];
            
            $count = count(array_values(array_filter(array_map('trim', $_POST['from']), fn($v) => $v !== '')));
            
            for ($i = 0; $i < $count; $i++) {
                $when = $_POST['when'][$i] ?? '';
                $option = $_POST['option'][$i] ?? '';
                $from = $_POST['from'][$i] ?? '';
                $to = $_POST['to'][$i] ?? '';
                $alternative_response = $_POST['alternative_response'][$i] ?? '';
            
                // Check if any field is empty or contains only whitespace
                if (
                    trim($when) === '' ||
                    trim($option) === '' ||
                    trim($from) === '' ||
                    trim($to) === '' ||
                    trim($alternative_response) === ''
                ) {
                    $data['input_error'] = 'all_fields_in_when_to_use_ai_responses_are_required';
                    break;  // Stop the loop on error
                }
            
                $combined = implode(',', [$when, $option, $from, $to, $alternative_response]);
                
                if (trim($combined, ',') !== '') {
                    $whatsapp_ai_response_schedule[] = [$combined];
                }
            }
			if(empty($data['input_error'])){
			
			$_POST = sanitize_post();
			$data = [
				'user_id' => user_id(),
				'whatsapp_access_token' => cleanString($_POST['whatsapp_access_token']),
				'whatsapp_phone_number' => cleanString($_POST['whatsapp_phone_number']),
				'whatsapp_phone_number_id' => cleanString($_POST['whatsapp_phone_number_id']),
				'whatsapp_webhook_listener' => cleanString($_POST['whatsapp_webhook_listener']),
				'whatsapp_webhook_verify_token' => cleanString($_POST['whatsapp_webhook_verify_token']),
				'whatsapp_default_response' => cleanString($_POST['whatsapp_default_response']),
				'whatsapp_default_response_usage' => json_encode($_POST['whatsapp_default_response_usage']) ?? NULL,
				'send_again_for_existing_chats_after' => cleanString($_POST['send_again_for_existing_chats_after']),
				'whatsapp_api_version' => cleanString($_POST['whatsapp_api_version']),
				'whatsapp_ai_response_schedule' => json_encode($whatsapp_ai_response_schedule),
				'whatsapp_tools' => !empty($_POST['whatsapp_tools']) ? json_encode($_POST['whatsapp_tools']) : NULL,
				'user' => $user
			];
				if($this->userModel->updateWhatsappSettings($data)){
					addActivityLog('whatsapp', user_id(), 'whatsapp_settings_updated');
					flash('user_message', 'whatsapp', 'whatsapp_settings_updated');
				} else{
					flash('user_message', 'whatsapp', 'whatsapp_settings_update_failed', 'danger');
				}
			}else{
			    flash('user_message', 'whatsapp', $data['input_error'], 'danger');
			}
			redirect('whatsapps/settings');
		}
		
		$is_connected = false;
		if($user->whatsapp_phone_number_id && $user->whatsapp_access_token){
			$is_connected = true;
		}
		
		$is_whatsapp_access_token_valid = $this->is_whatsapp_access_token_valid($user->whatsapp_access_token);
		
		$whatsapp_phone_numbers = $this->whatsapp_phone_numbers($user->user_uid);
		
		$data = [
			'user' => $user,
			'is_connected' => $is_whatsapp_access_token_valid,
			'connected_whatsapp_account' => $user->whatsapp_phone_number,
			'whatsapp_phone_numbers' => $whatsapp_phone_numbers
		];
		$this->view('addons/whatsapps/settings', $data);
	}
	
	public function is_whatsapp_access_token_valid($whatsapp_access_token){

// Your Facebook app credentials
    $app_id = getOption('facebook_app_id');
    $app_secret = getOption('facebook_app_secret');
$appAccessToken = $app_id . '|' . $app_secret;

// Facebook debug_token endpoint
$url = "https://graph.facebook.com/debug_token?" .
       "input_token={$whatsapp_access_token}&" .
       "access_token={$appAccessToken}";

// Initialize cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute request
$response = curl_exec($ch);
curl_close($ch);

// Decode the response
$data = json_decode($response, true);

// Check if token is valid
if (isset($data['data']) && $data['data']['is_valid']) {
    //echo "✅ Token is valid.\n";
    // Optional: inspect other fields
    return true;
} else {
    //echo "❌ Token is invalid or expired.\n";
    if (isset($data['data']['error'])) {
        //echo "Error: " . $data['data']['error']['message'] . "\n";
    }
    return false;
}
	}

public function whatsapp_phone_numbers($user_uid){

$user = user_by_uid($user_uid);
$token = $user->whatsapp_access_token;

// Facebook debug_token endpoint
$url = "https://graph.facebook.com/".($user->whatsapp_api_version ?? 'v23.0')."/".$user->whatsapp_waba_id."/phone_numbers";

// Initialize cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				"Authorization: Bearer $token",
				"Content-Type: application/json"
			]);

// Execute request
$response = curl_exec($ch);
curl_close($ch);

// Decode the response
$data = json_decode($response, true);

return $data;

	}


	public function whatsapp_disconnect(){
		$data = [
    		'user_id' => user_id(),
    		'whatsapp_access_token' => null,
    		'whatsapp_phone_number' => null,
    		'whatsapp_phone_number_id' => null,
    		'user' => user(user_id())
    	];
		$in = $this->userModel->updateWhatsappDisconnect($data);
		flash('user_message', 'whatsapp', 'whatsapp_account_disconnected');
		redirect('whatsapps/settings');
		die();

	}

	public function whatsapp_webhook_listener($user_uid){
// Now continue processing without blocking WhatsApp
try {
		$verify_token = user_by_uid($user_uid)->whatsapp_webhook_verify_token;

		if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['hub_challenge'])){
			if($_GET['hub_verify_token'] === $verify_token){
				echo $_GET['hub_challenge'];
                http_response_code(200);
                file_put_contents('whatsapp_response_log.txt', "HTTP Status: 200\nResponse Body: OK\n", FILE_APPEND);
                echo "OK";
                exit;
			} else{
				echo "Invalid verify token";
			}
		} else{
			// Your WhatsApp API credentials
			$token = user_by_uid($user_uid)->whatsapp_access_token;
			$phone_id = user_by_uid($user_uid)->whatsapp_phone_number_id; // The ID associated with your phone number
		
			// Get the incoming data from WhatsApp
			$input = file_get_contents("php://input");
			$input_data = json_decode($input, true);
			file_put_contents(time() . uid() . "status.txt", print_r($input, true));
			// Check if the message type is "text" and not a system message
			if(isset($input_data['entry'][0]['changes'][0]['value']['messages'][0])){
				$message = $input_data['entry'][0]['changes'][0]['value']['messages'][0];	
				$body = isset($message['text']['body']) ? $message['text']['body'] : '';
				//$from = isset($message['from']) ? $message['from'] : '';	
				$from = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['from'] ?? null;
				$wamid = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['id'] ?? null;
				$timestamp = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['timestamp'] ?? null;
				
				$type = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['type'];
				
				
				
				
				if(!$this->chatModel->getChatWamid($wamid)){
				$this->whatsapp_mark_as_read($user_uid, $wamid);
				$this->whatsapp_typing_indicator($user_uid, $wamid);
    				if($type == 'interactive'){
    					$button_reply_id = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['interactive']['button_reply']['id'] ?? null;
    					$list_reply_id = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['interactive']['list_reply']['id'] ?? null;
    					$from = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['from'] ?? null;
    					file_put_contents(time() . uid() . "replyMMMMMMMMMMMM.txt", print_r($input_data, true));
    					
    					
    					if(!is_null($button_reply_id)){
    						file_put_contents(time() . uid() . "with_reply.txt", print_r($input_data, true));
				            http_response_code(200);
                file_put_contents('whatsapp_response_log.txt', "HTTP Status: 200\nResponse Body: OK\n", FILE_APPEND);
                echo "OK";
    						return $this->message_payload_item($user_uid, $from, $button_reply_id);
    						//return $this->whatsapp_send_response($user_uid, $from, $body);
    					}else{
    						if(empty($body)){
    							$body = $list_reply_id;
    						}
    						/*if($list_reply_id && (strpos($body, 'COLLECTIONS') !== false)){
    						file_put_contents(time() . uid() . "without_reply_items.txt", print_r($input_data, true));
    						return $this->message_payload_collections($user_uid, $from, $body);
    						}elseif($list_reply_id && (strpos($body, 'COLLECTION') !== false)){
    						file_put_contents(time() . uid() . "without_reply_collections1.txt", print_r($input_data, true));
    						return $this->message_payload_items($user_uid, $from, $list_reply_id);
    						}else{*/
    						file_put_contents(time() . uid() . "without_reply_collections2.txt", print_r($input_data, true));
				            http_response_code(200);
    						return $this->message_payload_item($user_uid, $from, $list_reply_id);
    						//}
    						//file_put_contents(time() . uid() . "without_reply.txt", print_r($input_data, true));
    						//return $this->message_payload($user_uid, $from, $body);
    						//return $this->whatsapp_send_response($user_uid, $from, $body);
    					}
    				}else{
    					file_put_contents(time() . uid() . "other.txt", print_r($input_data, true));
				        http_response_code(200);
                file_put_contents('whatsapp_response_log.txt', "HTTP Status: 200\nResponse Body: OK\n", FILE_APPEND);
                echo "OK";
                
    					$this->whatsapp_send_response($user_uid, $from, $body);
		
                		//START FORCED CATALOG
                		$this->message_catalog($user_uid, $from);
                		//END FORCED CATALOG
    				}
    				    $this->record_wamid($wamid);
    				http_response_code(200);
                file_put_contents('whatsapp_response_log.txt', "HTTP Status: 200\nResponse Body: OK\n", FILE_APPEND);
                echo "OK";
				}
				http_response_code(200);
                file_put_contents('whatsapp_response_log.txt', "HTTP Status: 200\nResponse Body: OK\n", FILE_APPEND);
                echo "OK";
			}
		}
    // Decode input, log, process, etc.
} catch (Exception $e) {
    error_log('Webhook error: ' . $e->getMessage());
}
	}
	
	public function whatsapp_callback(){
    header('Content-Type: application/json');
    
    // Retrieve user data (this function might be custom)

    // Read raw POST input
    $input = json_decode(file_get_contents('php://input'), true);
    file_put_contents(time() . "whatsapp_callback.txt", print_r($input, true));

    // Check for required fields
    if (!isset($input['code'], $input['waba_id'], $input['phone_number_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing data']);
        exit;
    }

    $user = user_by_uid($input['user_uid']);
    $code = $input['code'];
    $waba_id = $input['waba_id'];
    $phone_number_id = $input['phone_number_id'];

    // Your Facebook App credentials
    $app_id = getOption('facebook_app_id');
    $app_secret = getOption('facebook_app_secret');
    $redirect_uri = URLROOT.'/whatsapps/whatsapp_callback'; // Must match app settings
    
    // Build the URL with the query parameters
$url = "https://graph.facebook.com/".($user->whatsapp_api_version ?? 'v23.0')."/oauth/access_token?" .
       "client_id=" . urlencode($app_id) .
       //"&redirect_uri=" . urlencode($redirect_uri) .
       "&client_secret=" . urlencode($app_secret) .
       "&code=" . urlencode($code);

// Initialize cURL session
$ch = curl_init();

// Set the cURL options
curl_setopt($ch, CURLOPT_URL, $url);         // Set the URL to send the GET request to
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // Return the response as a string
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // Disable SSL verification for simplicity (not recommended for production)

// Execute the cURL request
$response = curl_exec($ch);

    // Check for cURL errors
    if (curl_errno($ch)) {
        http_response_code(500);
        echo json_encode(['error' => 'cURL error: ' . curl_error($ch)]);
        curl_close($ch);
        exit;
    }

    // Decode response
    $data = json_decode($response, true);

    // Check if access token is received
    if (!isset($data['access_token'])) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to exchange code for token', 'details' => $data]);
        curl_close($ch);
        exit;
    }

    // Extract access token
    $access_token = $data['access_token'];
    
    // Optional: Get phone number info using cURL
    $graph_url = "https://graph.facebook.com/".($user->whatsapp_api_version ?? 'v23.0')."/$phone_number_id?fields=display_phone_number,status&access_token=$access_token";

    // Initialize cURL for phone info request
    $ch = curl_init();

    // Set cURL options for phone number info request
    curl_setopt($ch, CURLOPT_URL, $graph_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute the cURL request
    $phone_info_response = curl_exec($ch);

    // Check for cURL errors
    if (curl_errno($ch)) {
        http_response_code(500);
        echo json_encode(['error' => 'cURL error: ' . curl_error($ch)]);
        curl_close($ch);
        exit;
    }

    // Decode the phone info response
    $phone_info = json_decode($phone_info_response, true);

    // Close cURL
    curl_close($ch);
    
    $data = [
		'user_id' => $user->user_id,
		'whatsapp_access_token' => $access_token,
		'whatsapp_phone_number' => $phone_info['display_phone_number'],
		'whatsapp_phone_number_id' => $phone_number_id,
		'whatsapp_waba_id' => $waba_id,
		'user' => $user
	];
    $this->userModel->updateWhatsappEmbeddedSettings($data);

    // Return the access_token, phone info, and other details (store securely in DB!)
    echo json_encode([
        'access_token' => $access_token,
        'waba_id' => $waba_id,
        'phone_number_id' => $phone_number_id,
        'phone_number' => $phone_info['display_phone_number']
    ]);
}

	public function record_wamid($wamid){
		$datay = [
			'chat_wamid' => $wamid
		];
		$this->chatModel->addWamid($datay);
	}
	
	public function send_post_to_scommerce($input){
			file_put_contents(time() . "BBBBBBBBBBBBBBBBBBBBBBBBB.txt", print_r($input, true));
		$ch = curl_init();

		$url = URLROOT."/scommerces";

		$data =	[
			'action' => $input['action'],
			'added_by' => $input['added_by'],
			//'added_by' => $inputData['added_by']
		];

		// Convert the data array to URL-encoded string (application/x-www-form-urlencoded)
		$postData = json_encode($data);

		// Set the necessary cURL options
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				'Content-Type: application/json',
				'Content-Length: ' . strlen($postData)
			]);
			
		// Execute the cURL request and get the response
		$response = curl_exec($ch);

		if(curl_errno($ch)){
			$error_msg = curl_error($ch);
			file_put_contents(time() . "curl_error.txt", $error_msg);
		} else{
			file_put_contents(time() . "response.txt", print_r($response, true));
		}


		// Check if there was an error with the cURL request
		if($response === false){
			$out = [
				'success' => false,
				'message' => 'cURL Error: ' . curl_error($ch)
			];
		} else{
			/*$out = [
			'success' => true,
			'result' => $response
			];*/
			/*
			if ($response['success']) {
			if($response['action'] == ''){

			}
			}*/

			$out = $response;

		}
		file_put_contents(time() . uid() . "repdssssssssssssssssssssssly.txt", print_r($out, true));

		// Close the cURL session
		curl_close($ch);
			
		return $out;
	}

	public function test(){
		$string = '"entry":[
		{
		"id":"104069612607465",
		"changes":[
		{
		"value":{
		"messaging_product":"whatsapp","metadata":{
		"display_phone_number":"15550735726","phone_number_id":"115386791464383"
		},
		"contacts":[
		{
		"profile":{
		"name":"Nick"
		},
		"wa_id":"254719818518"
		}
		],
		"messages":[
		{
		"context":{
		"from":"15550735726","id":"wamid.HBgMMjU0NzE5ODE4NTE4FQIAERgSQjhFNUY5NUZFNDBEN0FDMDIyAA=="
		},
		"from":"254719818518",
		"id":"wamid.HBgMMjU0NzE5ODE4NTE4FQIAEhgWM0VCMDc0N0Y3NDlGNzVGQkM0MDVDNAA=",
		"timestamp":"1745394745",
		"type":"interactive",
		"interactive":{
		"type":"list_reply",
		"list_reply":{
		"id":"ITEM-40","title":"PVC Flooring","description":"$65.00"
		}
		}
		}
		]
		},
		"field":"messages"
		}
		]
		}
		]';
		$type = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['type'];
		$list_reply_id = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['interactive']['list_reply']['id'];
		$from = $input_data['entry'][0]['changes'][0]['value']['messages'][0]['from'];
	}
	
	public function whatsapp_send_response($user_uid, $from, $body, $reply=NULL){
		file_put_contents(time() . uid() . "IN0XXXXXXXMMMMM.txt", print_r($user_uid.$from.$body, true));
		$response = NULL;
		if(!empty($body)){
			// Your WhatsApp API credentials
			$token = user_by_uid($user_uid)->whatsapp_access_token;
			$phone_id = user_by_uid($user_uid)->whatsapp_phone_number_id;
        
			//Check if chat already exists. Only for Whatsapp
			$chat = last_chat_by_source(user_by_uid($user_uid)->user_id, 'whatsapp', $from);
		
			if(empty($chat)){
				$datam = [
					'source' => 'whatsapp',
					'source_id' => $from,
					'chat_subject' => label('new_chat'),
					'chat_added_by' => user_by_uid($user_uid)->user_id,
					'chat_ip_address' => ip_address(),
					'visit_id' => !empty(last_visit_by_ip_address(ip_address())) ? last_visit_by_ip_address(ip_address())->visit_id :  NULL
				];
                
				$chat_id = $this->chatModel->addChat($datam);
				$data_chat = [
					'chat_id' => $chat_id
				];
				
				$dataw = [
	            	'whatsapp_phone_id' => user_by_uid($user_uid)->whatsapp_phone_id,
	            	'message' => [
						"messaging_product" => "whatsapp",
						"to" => user_by_uid($user_uid)->calling_code.user_by_uid($user_uid)->phone,
						"text" => ["body" => $datay['chat_subject']]
					]
				];
	            //$this->send_transcript_to_whatsapp($dataw);
				
			}else{
				$data_chat = [
					'chat_id' => $chat->chat_id
				];
			}
			if($data_chat['chat_id'] && !isset($reply)){
				$datay = [
					'is_bot' => NULL,
					'message' => $body,
					'chat_id' => $data_chat['chat_id'],
					'assistant_file_id' => NULL,
					'assistant_id' => NULL,
					'chat_message_added_by' => chat($data_chat['chat_id'])->chat_added_by
				];
				$this->chatModel->addChatMessage($datay);
			}
		
			$params = [
				'from' => $from,
				'message' => $body,
				'assistant_id' => whatsapp_files(user_by_uid($user_uid)->user_id)->assistant_id,
				'assistant_file_id' => NULL,
				'thread_id' => NULL,
				'chat_id' => $data_chat['chat_id'],
				'user_id' => user_by_uid($user_uid)->user_id,
				'chat_instructions' => whatsapp_files(user_by_uid($user_uid)->user_id)->chat_instructions,
				'widget_id' => NULL,
				'start_from' => 'create_thread'
			];

			if(!isset($reply)){$message_to_send = false;

$user = user_by_uid($user_uid);
$schedule_list = json_decode($user->whatsapp_ai_response_schedule);

if (is_array($schedule_list)) {
    foreach ($schedule_list as $schedule) {
        $should_send_message = should_send_message($schedule);
        if ($should_send_message !== false && !empty($should_send_message)) {
            $message_to_send = $should_send_message;
            break;
        }
    }
}

// Check if chat is in checkout — if yes, reset message and update cart
if (chat($data_chat['chat_id'])->is_checkout) {
    $this->update_cart_column($user_uid, $from, $body);
    $message_to_send = false;
}

file_put_contents(time() . uid() . "NOTCheckout.txt", print_r($message_to_send, true));

if (empty($message_to_send)) {
    // No scheduled message, run AI process to generate one
    $response = $this->runProcesses($params, $user->user_id, $from);

    file_put_contents(time() . uid() . "RunProcesses.txt", print_r($response, true));

    if (isset($response['messages']) && !empty($response['messages'])) {
        $responseMessage = $response['messages'][0];
        notificationToUser('ai_generated_message_sent', $user->user_id, 'whatsapps/chat/' . $data_chat['chat_id'], 'is_whatsapp');
    } else {
        // fallback default message or handle no AI response case
        $responseMessage = $user->whatsapp_default_response;
        $datay = [
            'is_bot' => NULL,
            'message' => $responseMessage,
            'chat_id' => $data_chat['chat_id'],
            'assistant_file_id' => NULL,
            'assistant_id' => NULL,
            'source' => 'whatsapp',
            'source_id' => $from,
            'chat_message_added_by' => $user->user_id,
            'chat_subject' => label('new_chat'),
            'chat_added_by' => $user->user_id,
            'chat_ip_address' => ip_address(),
            'visit_id' => NULL,
            'widget_id' => NULL,
            'is_whatsapp_default_message' => true,
        ];
        $this->chatModel->addChatMessage($datay);
        notificationToUser('ai_message_not_generated_whatsapp_default_response_sent', $user->user_id, 'whatsapps/chat/' . $data_chat['chat_id'], 'is_whatsapp');
    }
} else {
    // We have a scheduled message, use it
    $responseMessage = $message_to_send;

    $datay = [
        'is_bot' => NULL,
        'message' => $responseMessage,
        'chat_id' => $data_chat['chat_id'],
        'assistant_file_id' => NULL,
        'assistant_id' => NULL,
        'source' => 'whatsapp',
        'source_id' => $from,
        'chat_message_added_by' => $user->user_id,
        'chat_subject' => label('new_chat'),
        'chat_added_by' => $user->user_id,
        'chat_ip_address' => ip_address(),
        'visit_id' => NULL,
        'widget_id' => NULL,
        'is_whatsapp_default_message' => true,
    ];
    $this->chatModel->addChatMessage($datay);
    notificationToUser('ai_message_not_generated_whatsapp_default_response_sent', $user->user_id, 'whatsapps/chat/' . $data_chat['chat_id'], 'is_whatsapp');
}

			}else{
				/*
				$datay = [
					'is_bot' => NULL,
					'message' => $body,
					'chat_id' => NULL,
					'assistant_file_id' => NULL,
					'assistant_id' => NULL,
					'source' => 'whatsapp',
					'source_id' => $from,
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
					'source' => 'whatsapp',
					'source_id' => $from,
					'chat_message_added_by' => user_by_uid($user_uid)->user_id,
					'chat_subject' => label('new_chat'),
					'chat_added_by' => user_by_uid($user_uid)->user_id,
					'chat_ip_address' => ip_address(),
					'visit_id' => NULL,
					'widget_id' => NULL
				];
				$this->chatModel->addChatMessage($datay);
			}
		
			$response = NULL;
			if(!isset($dont_sent_message)){
				if(strpos($body, 'COLLECTIONS') !== false){
					$this->message_payload_collections($user_uid, $from, $responseMessage);
				}elseif(strpos($body, 'COLLECTION') !== false){
					$this->message_payload_items($user_uid, $from, $responseMessage);
				}else{
					$whatsapp_data = [
						"messaging_product" => "whatsapp",
						"to" => $from,
						"text" => ["body" => $responseMessage]
					];
					$this->send_whatsapp_message($user_uid, $from, $whatsapp_data);
				}
			}
		}
		return $response;
	
	}
	
	public function message_payload_old_but_works_perfectly($user_uid, $from, $message){
		file_put_contents(time() . uid() . "replymsg.txt", print_r($message, true));
		// Prepare the payload for sending the message
		if(is_array($message)){
			$it = [];

			foreach($message as $item){
				$it[] = [
					'id' => 'ITEM' . $item->citem_no,
					'title' => $item->citem_name,
					'category' => collection($item->collection_id)->collection_name,
					'price' => $item->citem_cost,
				];
			}
				
			$sections = [];
			$grouped = [];

			//foreach ($products as $product) {
			foreach($it as $product){
				$category = $product['category'];

				if(!isset($grouped[$category])){
					$grouped[$category] = []; // initialize as an array
				}

				$grouped[$category][] = [
					'id' => $product['id'],
					'title' => $product['title'],
					'description' => user_by_uid($user_uid)->default_currency . number_format($product['price'], 2),
				];
			}

			foreach($grouped as $category => $rows){
				$sections[] = [
					'title' => $category,
					'rows' => array_slice($rows, 0, 1) // ���� limit to first 10
				];
			}
			
			$payload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'interactive',
				'interactive' => [
					'type' => 'list',
					'header' => [
						'type' => 'text',
						'text' => 'Product Catalog'
					],
					'body' => [
						'text' => 'Browse our categories below:'
					],
					'footer' => [
						'text' => 'Tap to choose a product.'
					],
					'action' => [
						'button' => 'View Products',
						'sections' => array_slice($sections, 0, 10) // ���� limit to first 10
					]
				]
			];
		}else{
			$payload = [
				"messaging_product" => "whatsapp",
				"to" => $from,
				"text" => ["body" => $message]
			];
		}
		//return $payload;
		return $this->send_whatsapp_message($user_uid, $from, $payload);
	}
	
	public function message_payload_collections($user_uid, $from, $message){
		file_put_contents(time() . uid() . "replymsg.txt", print_r($message, true));
		// Prepare the payload for sending the message
		$rows = [];
		
		foreach(collections(user_by_uid($user_uid)->user_id) as $collection){
			$rows[] = [
				"id" => "COLLECTION" . $collection->collection_no,
				"title" => $collection->collection_name
			];
		}
		file_put_contents(time() . uid() . "posted.txt", print_r($user_uid.$from.$message, true));
		file_put_contents(time() . uid() . "rows.txt", print_r($rows, true));
		
		if(!empty($rows)){			
			$payload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'interactive',
				"interactive" => [
					"type" => "list",
					"body" => [
						"text" => "Please choose a collection:"
					],
					"action" => [
						"button" => "Select Collection",
						"sections" => [
							[
								"title" => "Collections",
								"rows" => $rows
							]
						]
					]
				]
			];
		}else{
			$payload = [
				"messaging_product" => "whatsapp",
				"to" => $from,
				"text" => ["body" => $message]
			];
		}
		file_put_contents(time() . uid() . "replyggggggXXCC.txt", print_r($payload, true));
		//return $payload;
		return $this->send_whatsapp_message($user_uid, $from, $payload);
	}
	
	public function message_payload_items($user_uid, $from, $message){
		file_put_contents(time() . uid() . "OOOOOOO.txt", print_r($message, true));
		// Prepare the payload for sending the message
		
		$collection_no = str_replace("COLLECTION", "", $message);
		$collection = $this->catalogModel->getCollectionByNo($collection_no);
		if(!empty($collection)){
		$rows = [];
		
		foreach(collection_items($collection->collection_id) as $item){
			$rows[] = [
				'id' => 'ITEM' . $item->citem_no,
				'title' => $item->citem_name,
				//'category' => collection($item->collection_id)->collection_name,
				'description' => 'For '.number_format($item->citem_cost, 2)
			];
		}
		
		if(!empty($rows)){			
			$payload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'interactive',
				"interactive" => [
					"type" => "list",
					"body" => [
						"text" => "Tap to choose a product:"
					],
					"action" => [
						"button" => "Select Product",
						"sections" => [
							[
								"title" => "View Products",
								"rows" => $rows
							]
						]
					]
				]
			];
		}else{
			$payload = [
				"messaging_product" => "whatsapp",
				"to" => $from,
				"text" => ["body" => $message]
			];
		}
		file_put_contents(time() . uid() . "xzzzzzxxinputmessaging_productmessaging_product.txt", print_r($payload, true));
		//return $payload;
		return $this->send_whatsapp_message($user_uid, $from, $payload);
		}
	}
	
	public function message_payload_item($user_uid, $from, $message){
		$input = [
			'action' => $message,
			'added_by' => $from
		];
		file_put_contents(time() . uid() . "xzzzzzxxinput.txt", print_r($input, true));
		
		$send_post_to_scommerce = json_decode($this->send_post_to_scommerce($input), true);
		file_put_contents(time() . uid() . "send_post_to_scommerce.txt", print_r($send_post_to_scommerce, true));
		
		$citem = citem_by_no($send_post_to_scommerce['value']);
		file_put_contents(time() . uid() . "send_post_to_scommerceXX.txt", print_r($citem, true));
		
		//$this->message_cart($user_uid, $from);
		if($send_post_to_scommerce['action'] == 'ITEM'){
			$product = [
				'id' => $citem->citem_no,
				'title' => $citem->citem_name,
				'price' => $citem->citem_cost
			];
			$buttonPayload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'interactive',
				'interactive' => [
					'type' => 'button',
                    'header' => [
                        'type' => 'image',
                        'image' => [
                            'link' => URLROOT . '/app' . MEDIA_FOLDER . $citem->citem_image
                        ]
                    ],
					'body' => [
						'text' => "*{$product['title']}*\n ". user_by_uid($user_uid)->default_currency . number_format($product['price'], 2) . "\n\nWhat would you like to do?"
					],
					'action' => [
						'buttons' => [
							[
								'type' => 'reply',
								'reply' => [
									'id' => 'BUY' . $product['id'],
									'title' => '➕ Add to Cart'
								]
							],
							[
								'type' => 'reply',
								'reply' => [
									'id' => 'REMOVE' . $product['id'],
									'title' => '❌ Remove from Cart'
								]
							],
							/*[
							'type' => 'reply',
							'reply' => [
							'id' => 'CART',
							'title' => '���� View Cart'
							]
							],
							[
								'type' => 'reply',
								'reply' => [
									'id' => 'CHECKOUT',
									'title' => '✅ Checkout'
								]
							]*/
						]
					]
				]
			];
		}elseif($send_post_to_scommerce['action'] == 'BUY'){
		
			$this->message_cart($user_uid, $from);
		
			sleep(2);
		
			$product = [
				'id' => $citem->citem_no,
				'title' => $citem->citem_name,
				'price' => $citem->citem_cost
			];
		
			$buttonPayload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'interactive',
				'interactive' => [
					'type' => 'button',
					'body' => [
						'text' => $product['title'].' added to cart successfully. What would you like to do next?'
					],
					'action' => [
						'buttons' => [
							[
								'type' => 'reply',
								'reply' => [
									'id' => 'REMOVE' . $product['id'],
									'title' => '❌ Remove from Cart'
								]
							],
							[
								'type' => 'reply',
								'reply' => [
									'id' => 'CONTINUESHOPPING',
									'title' => 'Continue Shopping'
								]
							],
							[
								'type' => 'reply',
								'reply' => [
									'id' => 'CHECKOUT',
									'title' => '✅ Checkout'
								]
							]
						]
					]
				]
			];
			file_put_contents(time() . uid() . "buttonPayloadXXXXXBUYBUY.txt", print_r($buttonPayload, true));
		}elseif($send_post_to_scommerce['action'] == 'REMOVE'){
		
			$this->message_cart($user_uid, $from);
		
			$product = [
				'id' => $citem->citem_no,
				'title' => $citem->citem_name,
				'price' => $citem->citem_cost
			];
		
			$buttonPayload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'interactive',
				'interactive' => [
					'type' => 'button',
					'body' => [
						'text' => $product['title'].' removed from cart successfully. What would you like to do next?'
					],
					'action' => [
						'buttons' => [
							[// return to product list
								'type' => 'reply',
								'reply' => [
									'id' => 'CONTINUESHOPPING',
									'title' => 'Continue Shopping'
								]
							],
							[
								'type' => 'reply',
								'reply' => [
									'id' => 'CHECKOUT',
									'title' => '✅ Checkout'
								]
							]
						]
					]
				]
			];
		}elseif($send_post_to_scommerce['action'] == 'CART'){
			$cart = view_cart($from);
			$buttons = []; // Initialize an array to store the dynamically created remove buttons

			/*foreach($cart['items'] as $item) {
			// Dynamically add the Remove button for each item
			$buttons[] = [
			'type' => 'reply',
			'reply' => [
			'id' => 'REMOVE' . $item['item_no'],
			'title' => '❌ Remove from Cart'
			]
			];
			}*/

			$buttons = [];

			// Now, create the payload for the message
			$buttonPayload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'interactive',
				'interactive' => [
					'type' => 'button',
					'body' => [
						'text' => "What would you like to do?"
					],
					'action' => [
						'buttons' => array_merge($buttons,  // Add the remove buttons and static checkout button
							[// return to product list
								'type' => 'reply',
								'reply' => [
									'id' => 'CONTINUESHOPPING',
									'title' => 'Continue Shopping'
								]
							],[
								'type' => 'reply',
								'reply' => [
									'id' => 'CHECKOUT',
									'title' => '✅ Checkout'
								]
							]/*,
							[
							'type' => 'reply',
							'reply' => [
							'id' => 'PAY',
							'title' => '���� Pay'
							]                
							]*/)
					]
				]
			];

			// Send the payload (use your own function to send the message)

		
		}elseif(in_array($send_post_to_scommerce['action'], ['CHECKOUT', 'PAY'])){
		
			$initialPayload = [
				"messaging_product" => "whatsapp",
				"to" => $from,
			];
		
		
			$cart = view_cart($from)['cart'];
			$cartItems = view_cart($from)['items'];

			// Check which field is missing and prompt the user
			if(!$cart->firstname){
				$extraPayload = [
					"text" => [
						"body" => 'Please enter your *first name*:'
					]
				];
			} elseif(!$cart->lastname){
				$extraPayload = [
					"text" => [
						"body" => 'Thanks! Now enter your *last name*:'
					]
				];
			} elseif(!$cart->email){
				$extraPayload = [
					"text" => [
						"body" => 'Thanks! Now enter your *email*:'
					]
				];
			} elseif(!$cart->phone){
				$extraPayload = [
					"text" => [
						"body" => 'Great. Please provide your *phone number* ����:'
					]
				];

			} elseif(!$cart->address){
				$extraPayload = [
					"text" => [
						"body" => 'Almost done! What\'s your *delivery address* ����?:'
					]
				];
			} else{
				// All info available, send order summary
				$summary = "*✅ Checkout Summary:*\n\n";
				$summary .= "*Name:* {$cart->firstname} {$cart->lastname}\n";
				$summary .= "*Email:* {$cart->email}\n";
				$summary .= "*Phone:* {$cart->phone}\n";
				$summary .= "*Address:* {$cart->address}\n\n";
			
				$total = 0;
				$summary .= "*���� Your Cart:*\n\n";
				foreach($cartItems as $index => $item){
					$citem = citem_by_no($item['item_no']);
					$subtotal = $citem->citem_cost * $item['quantity'];
					$total += $subtotal;
					$summary .= ($index + 1) . ". *{$item['item']}*\n";
					$summary .= "Qty: {$item['quantity']} x $" . number_format($citem->citem_cost, 2) . " = $" . number_format($subtotal, 2) . "\n\n";
				}
				$summary .= "*Total: $" . number_format($total, 2) . "*\n";
			
				$summary .= "���� You can now pay using this link:\n";
				//$summary .= "���� https://yourdomain.com/pay/{$cart->ccart_id}";
				$summary .= "���� ".URLROOT."/scommerces/pay/".$cart->cpayment_link_uid;
			
				$extraPayload = [
					"text" => [
						"body" => $summary
					]
				];
		    
				//$this->send_whatsapp_message($user_uid, $from, $buttonPayload);
		    
				//$this->send_whatsapp_message($user_uid, $from, "Your order is confirmed! ����");
			}
			$buttonPayload = array_merge($initialPayload, $extraPayload);
			file_put_contents(time() . uid() . "buttonPayloadXXXXX.txt", print_r($buttonPayload, true));
		}elseif($send_post_to_scommerce['action'] == 'ORDER'){
			$order = view_order($send_post_to_scommerce['value']);
		
			$message = "*���� Payment Received!*\n\n";
			$message .= "Thank you *{$order['order']->firstname }*, your order has been confirmed and is now being processed. ����️\n\n";
			$message .= "*🛒 Order Summary:*\n";
			$message .= "*Order ID:* {$order['order']->order_no}\n";
			$message .= "*Name:* {$order['order']->firstname} {$order['order']->lastname}\n";
			$message .= "*Phone:* {$order['order']->phone}\n";
			$message .= "*Address:* {$order['order']->address}\n\n";

			$message .= "*Items:*\n";

			foreach($order['items'] as $item){
				$message .= "- {$item->citem_name} × {$item->corder_item_quantity} — $" . number_format($item->corder_item_cost, 2) . "\n";
			}

			$message .= "\n*Total Paid:* $" . number_format($order['order_total'], 2) . "\n";
			$message .= "🛒 Your order will be delivered soon.\n\n";
			$message .= "If you have any questions, reply here anytime.";

			$buttonPayload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'text',
				'text' => [
					'body' => $message
				]
			];
		}elseif($send_post_to_scommerce['action'] == 'CONTINUESHOPPING'){
			$this->message_payload_collections($user_uid, $from, $message);
			return;	
		}elseif($send_post_to_scommerce['action'] == 'COLLECTIONS'){
			$this->message_payload_collections($user_uid, $from, $message);
			return;	
		}elseif($send_post_to_scommerce['action'] == 'COLLECTION'){
			$this->message_payload_items($user_uid, $from, $message);
			return;	
		}
		//file_put_contents(time() . uid() . "buttonPayload.txt", print_r($buttonPayload, true));
		//return $buttonPayload;
		
		$chat = last_chat_by_source(user_by_uid($user_uid)->user_id, 'whatsapp', $from);
		$datay = [
			'is_bot' => NULL,
			'message' => $buttonPayload['text']['body'],
			'chat_id' => $chat->chat_id,
			'assistant_file_id' => NULL,
			'assistant_id' => NULL,
			'source' => 'whatsapp',
			'source_id' => $from,
			'chat_message_added_by' => user_by_uid($user_uid)->user_id,
			'chat_subject' => label('new_chat'),
			'chat_added_by' => user_by_uid($user_uid)->user_id,
			'chat_ip_address' => ip_address(),
			'visit_id' => NULL,
			'widget_id' => NULL,
			'is_checkout' => true
		];
		$this->chatModel->addChatMessage($datay);
		if($cart->firstname && $cart->lastname && $cart->email && $cart->phone && $cart->address){
			$datay['is_checkout'] = null;
		}
		$this->chatModel->updateChatCheckout($datay);
		
		return $this->send_whatsapp_message($user_uid, $from, $buttonPayload);
	}
	
	public function send_whatsapp_message($user_uid, $from, $responseMessage){
		/*
		//$responseMessage = citems();
		$responseMessage = 'UPDATE39';
		
		//$data = $this->message_payload($user_uid, $from, $responseMessage);
		
		$data = $this->message_payload_item($user_uid, $from, $responseMessage);
		echo '<pre>' . var_export($data, true) . '</pre>';
		file_put_contents(time() . uid() . "replygggggg.txt", print_r($data, true));*/
		
		// Your WhatsApp API credentials
		$token = user_by_uid($user_uid)->whatsapp_access_token;
		$phone_id = user_by_uid($user_uid)->whatsapp_phone_number_id;
		$chat_id = null;
		$payload = json_encode($responseMessage);
		file_put_contents(time() . uid() . "replygggggg.txt", print_r($payload, true));
		file_put_contents(time() . uid() . "replyGGGGGG.txt", print_r($phone_id, true));

		// Send the response via the WhatsApp API
		$url = "https://graph.facebook.com/".(user_by_uid($user_uid)->whatsapp_api_version ?? 'v23.0')."/$phone_id/messages";


		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				"Authorization: Bearer $token",
				"Content-Type: application/json"
			]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

		$result = curl_exec($ch);
		file_put_contents(time() . uid() . "replyggggggFFFFFFFFFFFFF.txt", print_r($result, true));
		//var_dump($result); die();
		$response = json_decode($result, true);
		if(json_last_error() === JSON_ERROR_NONE){
			if(isset($response) && isset($response['error'])){
				
				//add_notification
				notificationToUser($response['error']['message'], user_by_uid($user_uid)->user_id, 'whatsapps/chat/'.$chat_id, 'is_whatsapp');
			}else{
		
			}
		}
		
		return $response;

		curl_close($ch);
	}
    
    public function whatsapp_mark_as_read($user_uid, $wamid){
		// Your WhatsApp API credentials
		$token = user_by_uid($user_uid)->whatsapp_access_token;
		$phone_id = user_by_uid($user_uid)->whatsapp_phone_number_id;
		
		$textPayload = [
			'messaging_product' => 'whatsapp',
			'status' => 'read',
			'message_id' => $wamid
		];
		$payload = json_encode($textPayload);

		// Send the response via the WhatsApp API
		$url = "https://graph.facebook.com/".(user_by_uid($user_uid)->whatsapp_api_version ?? 'v23.0')."/$phone_id/messages";


		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				"Authorization: Bearer $token",
				"Content-Type: application/json"
			]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

		$result = curl_exec($ch);
		
		file_put_contents(time() . uid() . "whatsapp_mark_as_read.txt", print_r($result, true));

		curl_close($ch);
	}
	
    public function whatsapp_typing_indicator($user_uid, $wamid){
		// Your WhatsApp API credentials
		$token = user_by_uid($user_uid)->whatsapp_access_token;
		$phone_id = user_by_uid($user_uid)->whatsapp_phone_number_id;
		
		$textPayload = [
			'messaging_product' => 'whatsapp',
			'status' => 'read',
			'message_id' => $wamid,
			'typing_indicator' => [
				'type' => 'text'
			]
		];
		$payload = json_encode($textPayload);

		// Send the response via the WhatsApp API
		$url = "https://graph.facebook.com/".(user_by_uid($user_uid)->whatsapp_api_version ?? 'v23.0')."/$phone_id/messages";


		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				"Authorization: Bearer $token",
				"Content-Type: application/json"
			]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

		$result = curl_exec($ch);
		
		file_put_contents(time() . uid() . "whatsapp_typing_indicator.txt", print_r($result, true));

		curl_close($ch);
	}
    
    
	public function message_cart($user_uid, $from){
		$cart = view_cart($from);
		$cartItems = $cart['items'];
		file_put_contents(time() . uid() . "from.txt", print_r($from, true));
		file_put_contents(time() . uid() . "cart.txt", print_r($cart, true));
		file_put_contents(time() . uid() . "cart_items.txt", print_r($cartItems, true));

		$total = 0;
		$body = "*���� Your Cart:*\n\n";

		foreach($cartItems as $index => $item){
			$citem = citem_by_no($item['item_no']);
			$subtotal = $citem->citem_cost * $item['quantity'];
			$total += $subtotal;
			$body .= ($index + 1) . ". *{$item['item']}*\n";
			$body .= "Qty: {$item['quantity']} x $" . number_format($citem->citem_cost, 2) . " = $" . number_format($subtotal, 2) . "\n\n";
		}

		$body .= "*Total: $" . number_format($total, 2) . "*";
		file_put_contents(time() . uid() . "body.txt", print_r($body, true));

		$textPayload = [
			'messaging_product' => 'whatsapp',
			'to' => $from,
			'type' => 'text',
			'text' => [
				'body' => $body
			]
		];
		
		return $this->send_whatsapp_message($user_uid, $from, $textPayload);
	}
    
    
	public function message_catalog($user_uid, $from){
	$buttonPayload = [
				'messaging_product' => 'whatsapp',
				'to' => $from,
				'type' => 'interactive',
				'interactive' => [
					'type' => 'button',
					'body' => [
						'text' => '*Want to view products & shop now?*'
					],
					'action' => [
						'buttons' => [
							[
								'type' => 'reply',
								'reply' => [
									'id' => 'COLLECTIONS',
									'title' => 'View Products & Shop'
								]
							]
						]
					]
				]
			];
		
		//return $this->send_whatsapp_message($user_uid, $from, $buttonPayload);
		$token = user_by_uid($user_uid)->whatsapp_access_token;
		$phone_id = user_by_uid($user_uid)->whatsapp_phone_number_id;
		$chat_id = null;
		$payload = json_encode($buttonPayload);

		// Send the response via the WhatsApp API
		$url = "https://graph.facebook.com/".(user_by_uid($user_uid)->whatsapp_api_version ?? 'v23.0')."/$phone_id/messages";


		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
				"Authorization: Bearer $token",
				"Content-Type: application/json"
			]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

		$result = curl_exec($ch);
		file_put_contents(time() . uid() . "SUPPORT.txt", print_r($result, true));
	}
	
	public function update_cart_column($user_uid, $from, $body){
		$cart = view_cart($from)['cart'];
		file_put_contents(time() . uid() . "IN0.txt", print_r($cart, true));
		if(!$cart->firstname || !$cart->lastname || !$cart->email || !$cart->phone || !$cart->address){
			file_put_contents(time() . uid() . "IN1.txt", print_r($cart, true));
			$message_to_send = false;
			// Find the first missing field
			if(!$cart->firstname){
				$which_field = 'firstname';
			} elseif(!$cart->lastname){
				$which_field = 'lastname';
			} elseif(!$cart->email){
				$which_field = 'email';
			} elseif(!$cart->phone){
				$which_field = 'phone';
			} elseif(!$cart->address){
				$which_field = 'address';
			}
			$ins = $this->catalogModel->updateCCartColumn($which_field, $body, $cart->ccart_id);
			file_put_contents(time() . uid() . "IN22.txt", print_r($which_field.$body.$cart->ccart_id, true));
			file_put_contents(time() . uid() . "IN2.txt", print_r($ins, true));
			$innn = $this->message_payload_item($user_uid, $from, 'CHECKOUT');
			file_put_contents(time() . uid() . "IN3.txt", print_r($innn, true));
			
			$this->catalogModel->updateCCartColumn('source', 'whatsapp', $cart->ccart_id);
			$this->catalogModel->updateCCartColumn('source_id', $from, $cart->ccart_id);
		}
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
				$response = $this->whatsapp_send_response(user($chat->chat_added_by)->user_uid, $chat->source_id, 'body', $data['reply']);
				var_dump($response);
				//if(isset($response['messages'])){
					addActivityLog('whatsapp', $id, 'reply_added');
					flash('user_message', 'whatsapp', 'reply_added');
				//} else{
				//	flash('user_message', 'whatsapp', 'error'.($response['error']['message'] ?? '), 'danger');
				//}
			}else{
				flash('user_message', 'whatsapp', $data['input_error'], 'danger');
			}
		}
		redirect('whatsapps/chat/'.$chat->chat_id);
		die();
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
                file_put_contents("log_process_flow.txt", date('Y-m-d H:i:s') . " - Running: $processNumber\n", FILE_APPEND);

			file_put_contents(time() . uid() .$processNumber. "BBBBBBBBBBBBBBB.txt", print_r($response, true));
		return json_decode($response, true);
	}

	public function promptUntilCompleted($processNumber, $inputData, $user_id, $from){
		$widget_document_retries = $this->retries_timeout($user_id)['retries'];
		$widget_document_timeout = $this->retries_timeout($user_id)['timeout'];

		while($widget_document_retries > 0){
			$result = $this->callPHPProcess($processNumber, $inputData);
			$this->updateStatus("Processing..." . $processNumber . json_encode($result), $result['alert'], $result);

			if($result['status'] == 'wait'){
				$result = $this->callPHPProcess('retrieve_run', $inputData);

				if($inputData['status'] === 'failed'){
					throw new Exception("Run failed.");
				}

				sleep($widget_document_timeout);
			}

			if($result['status'] == 'requires_action'){
				file_put_contents(time() . uid() . "inputDataXXTOOL.txt", print_r($inputData, true));
				file_put_contents(time() . uid() . "inputDataXXTOOLRESULT.txt", print_r($result, true));

				$tool_output = handle_tool_calls($result, $user_id, $from);
				file_put_contents(time() . uid() . "tool_outputs.txt", print_r($tool_output, true));
				$tool_output = is_array($tool_output) ? $tool_output : json_decode($tool_output, true);
				file_put_contents(time() . uid() . "TOOLOUTPUTS.txt", print_r($tool_output, true));
				if(isset($tool_output['tool_name']) && $tool_output['tool_name'] == 'departments'){
						$inputData['tool_output'] = json_encode($tool_output);
						file_put_contents(time() . uid() . "submit_tool_outputs.txt", print_r($inputData, true));
						$inputData['status'] = 'success';
						$result = $this->callPHPProcess('submit_tool_outputs', $inputData);
                        if (isset($result['status']) && strtolower(trim($result['status'])) === 'success') {
                            // ✅ After submitting tool outputs, continue the flow with retrieve_run
                            $result = $this->callPHPProcess('retrieve_run', $inputData);
                            $this->updateStatus("Tool outputs submitted, resuming with retrieve_run", $result['alert'], $result);
                            continue; // re-enter the loop to handle the new result
                        } else {
                            throw new Exception("Submitting tool outputs failed.");
                        }
				}else{
				//if($tool_output['success']){
					//if ($tool_output['social_network'] == 'whatsapp') {
					//$formatted_response_message = whatsapp_formatted_response_message($tool_output['action'], $inputData['from']);
					//}
					//$this->send_whatsapp_message(user($user_id)->user_uid, $inputData['from'], $inputData['chat_id'], $formatted_response_message);

					//if($tool_output['force_fail']){
						//$inputData['status'] = 'failed';
					//} else{
					
					$needles = $this->catalogModel->getCShortCodes(0);  // Array of substrings to check
					foreach($needles as $needle){
					    $check[] = $needle->short_code;
					}
                    $haystack = $tool_output['action'];          // The string you're checking against
                    
                    $found = false;
                    foreach ($check as $needle) {
                        if (strpos($haystack, $needle) !== false) {
                            $found = true;
                            break;  // Stop once a match is found
                        }
                    }
                    
                    /*if ($found) {
                        // Do something if any needle is found in the haystack
                        echo "Match found!";
                    }*/

					
				if(strpos($tool_output['action'], 'COLLECTIONS') !== false){
				    if($tool_output['force_fail']){
						$inputData['status'] = 'failed';
					}
					$this->message_payload_collections(user($user_id)->user_uid, $from, $tool_output['action']);
				}elseif(strpos($tool_output['action'], 'COLLECTION') !== false){
				    if($tool_output['force_fail']){
						$inputData['status'] = 'failed';
					}
					$this->message_payload_items(user($user_id)->user_uid, $from, $tool_output['action']);
				}elseif($found){
				    if($tool_output['force_fail']){
						$inputData['status'] = 'failed';
					}
				    $this->message_payload_item(user($user_id)->user_uid, $from, $tool_output['action']);
				}else{
						$inputData['tool_output'] = json_encode($tool_output);
						file_put_contents(time() . uid() . "submit_tool_outputs.txt", print_r($inputData, true));
						$inputData['status'] = 'success';
						$result = $this->callPHPProcess('submit_tool_outputs', $inputData);
                        if (isset($result['status']) && strtolower(trim($result['status'])) === 'success') {
                            // ✅ After submitting tool outputs, continue the flow with retrieve_run
                            $result = $this->callPHPProcess('retrieve_run', $inputData);
                            $this->updateStatus("Tool outputs submitted, resuming with retrieve_run", $result['alert'], $result);
                            continue; // re-enter the loop to handle the new result
                        } else {
                            throw new Exception("Submitting tool outputs failed.");
                        }
					}
				}

				if($inputData['status'] === 'failed'){
					throw new Exception("Run failed.");
				}

				sleep($widget_document_timeout);
			}

			file_put_contents(time() . uid() . "inputDataXX.txt", print_r($inputData, true));

			if($result['status'] === 'failed'){
				throw new Exception("Run failed.");
			}

			if($result['status'] === 'success'){
				$this->updateStatus("Completed successfully", $result['alert'], $result);
				return $result['data'];
			}

			if($result['status'] === 'error'){
				$this->updateStatus($result['message'], $result['alert'], $result);
				throw new Exception($result['message']);
			}

			// Central retry decrement and log
			$widget_document_retries--;
			$this->updateStatus("Retrying... ($widget_document_retries retries left)", $result['alert'], $result);
			sleep($widget_document_timeout);
		}
			
			if($result['status'] === 'success'){
			    $widget_document_retries = 0;
			}

		// Handle case when $result is null
		if($result === null){
			$this->updateStatus("Failed after multiple retries", 'danger', $result);
		} else{
			$this->updateStatus("Failed after multiple retries: " . $result['message'], $result['alert'], $result);
		}
    
		throw new Exception($result['message'] ?? 'Unknown error occurred');
	}

	public function runProcesses($params, $user_id, $from){
		$widget_document_retries = $this->retries_timeout($user_id)['retries'];
		$widget_document_timeout = $this->retries_timeout($user_id)['timeout'];

		try{
			$inputData = $params;

			$processNames = ['create_thread', 'create_thread_message', 'create_run', 'retrieve_run', 'list_messages'];
			$startIndex = array_search($params['start_from'], $processNames);
			$modifiedProcessNames = ($startIndex !== false) ? array_slice($processNames, $startIndex) : $processNames;

			foreach($modifiedProcessNames as $processNumber){
				$inputData = $this->promptUntilCompleted($processNumber, $inputData, $user_id, $from);
				
				// Update 'start_from' to avoid reprocessing
                $params['start_from'] = $processNumber;

				if($processNumber === 'create_thread'){
					// Update relevant fields
					$_POST['thread_id'] = $inputData['thread_id'] ?? $_POST['thread_id'];
					$_POST['chat_id'] = $inputData['chat_id'] ?? $_POST['chat_id'];
					$_POST['assistant_file_id'] = $inputData['assistant_file_id'] ?? NULL;
				}
				if($processNumber === 'create_thread_message'){
					$_POST['assistant_id'] = $inputData['assistant_id'] ?? $_POST['assistant_id'];
					// Handle message appending and scrolling
				}
				
				if($processNumber === 'submit_tool_outputs'){
					$_POST['tool_output'] = $inputData['tool_output'] ?? '';
					// Handle message appending and scrolling
				}
                        
				if($processNumber === 'create_run'){
					// Update the run ID in the input data
					$_POST['run_id'] = $inputData['run_id'] ?? $_POST['run_id'];
				}
				
				 // ✅ Stop immediately if success from list_messages
                if($processNumber === 'list_messages'){
                    $this->updateStatus("List messages successful — stopping further processing.", 'success', $inputData);
                    break;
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




}