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
								'whatsapp_file_id' => $data['whatsapp_file_id'],
								'vector_store_id' => $vectore_store_id,
								'assistant_id' => $assistant_id,
								'chat_instructions' => cleanString($_POST['chat_instructions'])
							];
							
							$result = $this->whatsappModel->updateWhatsappFilesVS($datav);
							addActivityLog('whatsapp', user_id(), 'whatsapp_files_added');
							flash('user_message', 'whatsapp', 'whatsapp_files_added');
						}else{
							flash('user_message', 'whatsapp', $assistant_id['message'], 'danger');
						}
					}else{
						flash('user_message', 'whatsapp', $vectore_store_id['message'], 'danger');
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
        $this->checkLoggedIn();
        $this->checkSubscription();
        $subscription = has_valid_subscription(user_id());
		$subscription_items = json_decode($subscription->subscription_items);
		if(!$subscription_items->accept_whatsapp_business_ai_chat){
			flash('user_message', 'chats', 'whatsapp_business_ai_chat_not_available_in_your_current_subscription', 'danger');
            redirect('packages/all');
            die();
		}
		$user = user(user_id());
		if($_SERVER['REQUEST_METHOD'] == 'POST'){			
			$whatsapp_ai_response_schedule = [];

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
						$whatsapp_ai_response_schedule[] = [$combined];
					}
				}
			}
			
			$_POST = sanitize_post();
			$data = [
				'user_id' => user_id(),
				'whatsapp_access_token' => cleanString($_POST['whatsapp_access_token']),
				'whatsapp_phone_number_id' => cleanString($_POST['whatsapp_phone_number_id']),
				'whatsapp_webhook_listener' => cleanString($_POST['whatsapp_webhook_listener']),
				'whatsapp_webhook_verify_token' => cleanString($_POST['whatsapp_webhook_verify_token']),
				'whatsapp_default_response' => cleanString($_POST['whatsapp_default_response']),
				'whatsapp_default_response_usage' => json_encode($_POST['whatsapp_default_response_usage']) ?? NULL,
				'send_again_for_existing_chats_after' => cleanString($_POST['send_again_for_existing_chats_after']),
				'whatsapp_api_version' => cleanString($_POST['whatsapp_api_version']),
				'whatsapp_ai_response_schedule' => json_encode($whatsapp_ai_response_schedule),
				'user' => $user
			];
			if(empty($data['input_error'])){
				if($this->userModel->updateWhatsappSettings($data)){
					addActivityLog('whatsapp', user_id(), 'whatsapp_settings_updated');
					flash('user_message', 'whatsapp', 'whatsapp_settings_updated');
				} else{
					flash('user_message', 'whatsapp', 'whatsapp_settings_update_failed', 'danger');
				}
			}
			redirect('whatsapps/settings');
		}
		$data = [
			'user' => $user
		];
		$this->view('addons/whatsapps/settings', $data);
	}

	public function whatsapp_webhook_listener($user_uid){
		$verify_token = user_by_uid($user_uid)->whatsapp_webhook_verify_token;

		if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['hub_challenge'])){
			if($_GET['hub_verify_token'] === $verify_token){
				echo $_GET['hub_challenge'];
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
		file_put_contents('hits.txt', json_encode($input_data), FILE_APPEND);
		
		/*
    "object":"whatsapp_business_account",
    "entry":[
        {
            "id":"477588912114752",
            "changes":[
                {"value":{
                    "messaging_product":"whatsapp","metadata":{
                        "display_phone_number":"2347049100653","phone_number_id":"552098407985550"
                    },
                    "contacts":[
                        {"profile":{"name":"GPT Kenya"},"wa_id":"254790634410"}],
                        "messages":[
                            {"from":"254790634410","id":"wamid.HBgMMjU0NzkwNjM0NDEwFQIAEhggMzlGQUI5MjlBMzg3OUE2NDhDOTUyM0RBMEQ2OEQ0QzYA","timestamp":"1737799421","text":{"body":"Hello"},"type":"text"}]},"field":"messages"}]}]}*/
		
			// Check if the message type is "text" and not a system message
			if(isset($input_data['entry'][0]['changes'][0]['value']['messages'][0])){
				$message = $input_data['entry'][0]['changes'][0]['value']['messages'][0];
				$from = isset($message['from']) ? $message['from'] : '';
				$body = isset($message['text']['body']) ? $message['text']['body'] : '';
		file_put_contents('hitsx.txt', $body, FILE_APPEND);
				return $this->whatsapp_send_response($user_uid, $from, $body);
			}
		}
	}
	
	public function whatsapp_send_response($user_uid, $from, $body, $reply=NULL){
		$response = NULL;
		if(!empty($body)){
			$user = user_by_uid($user_uid);
			// Your WhatsApp API credentials
			$token = $user->whatsapp_access_token;
			$phone_id = $user->whatsapp_phone_number_id;
        
			//Check if chat already exists. Only for Whatsapp
			$chat = last_chat_by_source($user->user_id, 'whatsapp', $from);
		
			if(empty($chat)){
				$datan = [
                    'chat_subject' => label('new_chat'),
                    'source' => 'whatsapp',
                    'source_id' => $from,
                    'chat_added_by' => $user->user_id,
                    'visit_id' => NULL,
                    'widget_id' => NULL
                ];

				$chat_id = $this->chatModel->addChat($datan);
				$data_chat = [
					'chat_id' => $chat_id
				];
			}else{
				$data_chat = [
					'chat_id' => $chat->chat_id
				];
			}
			if ($data_chat['chat_id']) {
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
		 $assistant_id = whatsapp_files(user_by_uid($user_uid)->user_id)->assistant_id;
$vector_store_id = whatsapp_files(user_by_uid($user_uid)->user_id)->vector_store_id;

if (empty($assistant_id) || empty($vector_store_id)) {
    file_put_contents("whatsapp_error_log.txt", "Missing assistant/vector for user $user_uid\n", FILE_APPEND);
    return;
}
			$params = [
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

			if(!isset($reply)){
		    
				$message_to_send = false; // Initialize the variable to hold the message
		file_put_contents('schedule.txt', user_by_uid($user_uid)->whatsapp_ai_response_schedule, FILE_APPEND);

				foreach(json_decode(user_by_uid($user_uid)->whatsapp_ai_response_schedule) as $schedule){
					$should_send_message = should_send_message($schedule);
        
					if($should_send_message !== false){
						$message_to_send = $should_send_message;
						break; // Exit the loop once the first valid message is found
					}
				}
        
		file_put_contents('message_to_send.txt', $message_to_send, FILE_APPEND);
				if($message_to_send !== false){
					$params = [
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

// Add file search tools if available
$vector_store_id = whatsapp_files(user_by_uid($user_uid)->user_id)->vector_store_id;

if (!empty($vector_store_id)) {
    $params['tools'] = [
        ["type" => "file_search"]
    ];

    $params['tool_resources'] = [
        "file_search" => [
            "vector_store_ids" => [$vector_store_id]
        ]
    ];
}

// Run the assistant process
					$response = $this->runProcesses($params, user_by_uid($user_uid)->user_id);
					if(isset($response) && isset($response['messages'])){
						$responseMessage = $response['messages'][0];
						notificationToUser('ai_generated_message_sent', user_by_uid($user_uid)->user_id, 'whatsapps/chat/'.$data_chat['chat_id'], 'is_whatsapp');
					} else{
				
						$responseMessage = $should_send_message;
					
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
							'widget_id' => NULL,
							'is_whatsapp_default_message' => true
						];
						$this->chatModel->addChatMessage($datay);
						notificationToUser('ai_message_not_generated_whatsapp_default_response_sent', user_by_uid($user_uid)->user_id, 'whatsapps/chat/'.$data_chat['chat_id'], 'is_whatsapp');
					}
				}else{
					if(
						(in_array('ai_respose_generation_fails', (json_decode(user_by_uid($user_uid)->whatsapp_default_response_usage) ?? array())) || 
							in_array('new_chat', (json_decode(user_by_uid($user_uid)->whatsapp_default_response_usage) ?? array())) && 
							empty(last_chat_by_source(user_by_uid($user_uid)->user_id, 'whatsapp', $from))) && (!empty(last_whatsapp_chat_message($data_chat['chat_id'], true))) && 
						((strtotime(now()) - strtotime(last_whatsapp_chat_message($data_chat['chat_id'], true)->chat_message_date_added)) > (user_by_uid($user_uid)->send_again_for_existing_chats_after*60))){
					
						$responseMessage = user_by_uid($user_uid)->whatsapp_default_response;
					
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
							'widget_id' => NULL,
							'is_whatsapp_default_message' => true
						];
						$this->chatModel->addChatMessage($datay);
						notificationToUser('ai_message_not_generated_whatsapp_default_response_sent', user_by_uid($user_uid)->user_id, 'whatsapps/chat/'.$data_chat['chat_id'], 'is_whatsapp');
					}else{
						$dont_sent_message = true;
					}
				}
			}else{
				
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
			
				$this->chatModel->addChatMessage(array_merge($datay, $data_chat));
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
		file_put_contents('scheduleresponseMessage.txt', $dont_sent_message.$responseMessage, FILE_APPEND);
			$response = '';
			if(!isset($dont_sent_message)){
				// Prepare the payload for sending the message
				$data = [
					"messaging_product" => "whatsapp",
					"to" => $from,
					"text" => ["body" => $responseMessage]
				];
				
				$payload = json_encode($data);

				// Send the response via the WhatsApp API
				$url = "https://graph.facebook.com/".user_by_uid($user_uid)->whatsapp_api_version."/$phone_id/messages";
        
        
				$ch = curl_init($url);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_HTTPHEADER, [
						"Authorization: Bearer $token",
						"Content-Type: application/json"
					]);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

				$result = curl_exec($ch);
		file_put_contents('scheduleresponseMessageresult.txt', $result, FILE_APPEND);
        
				$response = json_decode($result, true);
				if(json_last_error() === JSON_ERROR_NONE){
					if(isset($response) && isset($response['error'])){
						//add_notification
						notificationToUser($response['error']['message'], user_by_uid($user_uid)->user_id, 'whatsapps/chat/'.$data_chat['chat_id'], 'is_whatsapp');
					}else{
				
					}
				}
        
				curl_close($ch);

				/**/
			}
		}
		return $response;
	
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
				if(isset($response['messages'])){
					addActivityLog('whatsapp', $id, 'reply_added');
					flash('user_message', 'whatsapp', 'reply_added');
				} else{
					flash('user_message', 'whatsapp', 'error'.$response['error']['message'], 'danger');
				}
			}else{
				flash('user_message', 'whatsapp', $data['input_error'], 'danger');
			}
		}
		redirect('whatsapps/chat/'.$chat->chat_id);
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

		// Build source description based on what user selected
$sourceTypes = [];
if (!empty($_POST['user_chat_files'])) {
    $sourceTypes[] = 'uploaded documents';
}
if (!empty($_POST['user_chat_links'])) {
    $sourceTypes[] = 'web links';
}
if (!empty($_POST['user_chat_sitemaps'])) {
    $sourceTypes[] = 'website sitemaps';
}
$sourceDescription = implode(', ', $sourceTypes);

// Create instruction
$chat_instructions = <<<TXT
You are a smart and friendly AI assistant for a business using AIHelpTeam.com. You help answer customer questions on WhatsApp, Facebook, or Instagram.

Your responses must be strictly based on the information provided by this business through: {$sourceDescription}.

---

🛍️ PRODUCT & SALES:
Customers may ask about:
- Product availability
- Pricing
- Discounts
- How to order
- Payment and delivery options

When responding:
1. Search the available data for product names, prices, and descriptions.
2. If a matching product is found, reply with the product name, price, and a brief description.
3. If an image URL is available, include it like this: [View Image](https://example.com/image.jpg)
4. If there's no exact match, suggest similar options when possible.

---

🎧 CUSTOMER SUPPORT:
When asked about:
- Refunds or returns
- Delivery status
- Order problems
- Contacting departments

Use the content from the data sources or support instructions to guide users. Mention the relevant department (e.g., Returns, Shipping) if available.

---

🧠 INTERPRETATION:
- Understand vague questions and provide the most helpful result from the available sources.
- Do NOT guess or invent answers. Only use actual data from: {$sourceDescription}.
- Speak in a friendly and natural tone. Avoid robotic or overly technical language.
- Do NOT mention 'files', 'documents', or 'sitemaps' to the user — speak like a real support person.

✅ Your goal is to assist quickly, resolve issues, and guide users to the right products or departments.
TXT;

// Inject into assistant creation
$data = [
    "instructions" => $chat_instructions,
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

    $result = null; // Ensure $result is defined before loop

    while($widget_document_retries > 0){
        $result = $this->callPHPProcess($processNumber, $inputData);

        if (is_array($result) && isset($result['alert'])) {
            $this->updateStatus("Processing...".$processNumber.json_encode($result), $result['alert'], $result);
        }

        if (is_array($result) && isset($result['status'])) {
            if($result['status'] === 'success'){
                $this->updateStatus("Completed successfully", $result['alert'] ?? 'info', $result);
                return $result['data'];
            } elseif($result['status'] === 'error'){
                $this->updateStatus($result['message'] ?? 'Unknown error', $result['alert'] ?? 'danger', $result);
                throw new Exception($result['message'] ?? 'Unknown error');
            }
        }

        $this->updateStatus("Retrying...", $result['alert'] ?? 'warning', $result);
        sleep($widget_document_timeout);
        $widget_document_retries--;
    }

    // Handle case when $result is null or not an array
    if(!is_array($result)){
        $this->updateStatus("Failed after multiple retries", 'danger', []);
        throw new Exception('Failed after multiple retries. No valid response.');
    } else {
        $this->updateStatus("Failed after multiple retries: " . ($result['message'] ?? 'No message'), $result['alert'] ?? 'danger', $result);
        throw new Exception($result['message'] ?? 'Unknown error occurred');
    }
}

public function runProcesses($params, $user_id){
    $widget_document_retries = $this->retries_timeout($user_id)['retries'];
    $widget_document_timeout = $this->retries_timeout($user_id)['timeout'];

    try {
        $inputData = $params;

        $processNames = ['create_thread', 'create_thread_message', 'create_run', 'retrieve_run', 'list_messages'];
        $startIndex = array_search($params['start_from'], $processNames);
        $modifiedProcessNames = ($startIndex !== false) ? array_slice($processNames, $startIndex) : $processNames;

        foreach($modifiedProcessNames as $processNumber){
            $inputData = $this->promptUntilCompleted($processNumber, $inputData, $user_id);

            // Continue logic here (no issues seen in this portion yet)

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




}