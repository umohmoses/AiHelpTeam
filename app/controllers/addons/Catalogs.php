<?php

class Catalogs extends Controller
{
    public function __construct()
    {
        //$this->checkLoggedIn();
        require APPROOT . '/views/inc/load_models.php';
    }

    public function index()
    {
        $this->handleRequest(function($isApi) {
            $citems = citems(user_id());
            $data = ['citems' => $citems];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/items/index', $data);
            }
        });
    }

    public function shop($user_uid = null)
    {
        $this->handleRequest(function($isApi) use ($user_uid) {
            $citems = citems();
            $data = ['citems' => $citems, 'user' => user_by_uid($user_uid)];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/items/shop', $data);
            }
        });
    }
    public function settings()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            	
                for($i = 0; $i < count($_POST['cshort_code']); $i++){
                    $data = [
                        'cshort_code_description' => $_POST['cshort_code_description'][$i],
                        'cshort_code_id' => $_POST['cshort_code_id'][$i]
                    ];
                    $iu = $this->catalogModel->updateCShortCode($data);
                }
                if ($iu) {
                    $this->handleSuccess($isApi, 'setting', null, 'catalogs/settings', 'settings_updated');
                } else {
                    $this->handleOperationError($isApi, 'setting', 'update', 'catalogs/settings');
                }
            } else {
                $this->view('addons/catalogs/settings');
            }
        });
    }

    public function payment_settings()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            	
            	foreach($_POST as $g => $d){
            		if ($g == 'paypal_pro') {
		                $_POST[$g]['paypal_pro_endpoint'] = 'https://api-3t.sandbox.paypal.com/nvp';
		                $_POST[$g]['paypal_pro_url'] = 'https://www.sandbox.paypal.com/webscr&cmd=_express-checkout&token=';
		            }elseif ($g == 'paystack') {
		                $_POST[$g]['paystack_url'] = 'https://api.paystack.co/transaction/initialize';
		                $_POST[$g]['paystack_verification_url'] = 'https://api.paystack.co/transaction/verify/';
		            }
				}
            	foreach($_POST as $gateway_name => $gateway_details){
            		if($gateway_name == 'cemail_template'){
            			for($i = 0; $i < count($gateway_details); $i++){
			            	$data = [
			            		'cemail_template_id' => $gateway_details[$i]['cemail_template_id'],
			            		'cemail_subject' => $gateway_details[$i]['cemail_subject'],
			            		'cemail_message' => $gateway_details[$i]['cemail_message']
			            	];
			            	$iu = $this->catalogModel->updateCEmailTemplates($data);
						}
					}else{
					    $status = $gateway_name.'_status';
		            	$data = [
		            		'cpayment_option' => $gateway_name,
		            		'cpayment_settings_data' => json_encode($gateway_details),
		            		'cpayment_settings_added_by' => user_id(),
		            		'cpayment_option_status_id' => $_POST[$status] ?? null
		            	];
		            	if($this->catalogModel->getCPaymentSettings($data)){
							$this->catalogModel->updateCPaymentOption($data);
    		            	$dataC = [
    		            		'default_currency' => $_POST['default_currency'],
    		            		'user_id' => user_id()
    		            	];
							$this->userModel->editUserCurrency($dataC);
							$iu = $this->catalogModel->updateCPaymentSettings($data);
						}else{
							$iu = $this->catalogModel->addCPaymentSettings($data);
						}
					}
				}

                if ($iu) {
                    $this->handleSuccess($isApi, 'setting', null, 'catalogs/payment_settings', 'payment_settings_updated');
                } else {
                    $this->handleOperationError($isApi, 'setting', 'update', 'catalogs/payment_settings');
                }
            } else {
                $this->view('addons/catalogs/payment_settings');
            }
        });
    }
    
    
        
        public function email_templates()
        {
            $this->view('addons/catalogs/email_templates/index', []);
        }
        
        public function email_template($id = NULL)
        {
            $email_template = $this->catalogModel->getCemailTemplateById($id);
            if (empty($email_template)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'cemail_template_id' => $id,
                    'cemail_subject' => cleanString($_POST['email_subject']),
                    'cemail_message' => cleanString($_POST['email_message'], 'ignore_tags')
                ];
                if (empty($data['cemail_subject'])) {
                    $data['input_error'][] = 'please_enter_template_subject';
                }
                if (empty($data['cemail_message'])) {
                    $data['input_error'][] = 'please_enter_template_message';
                }
                if (empty($data['input_error'])) {
                    if ($this->catalogModel->updateCEmailTemplate($data)) {
                        addActivityLog('user', user_id(), 'email_template_updated');
                        flash('user_message', 'settings', 'email_template_updated');
                    } else {
                        flash('user_message', 'settings', 'email_template_update_failed', 'danger');
                    }
                    redirect('catalogs/email_template/' . $id);
                    die();
                } else {
                    $this->view('addons/catalogs/email_templates/edit', $data);
                }
            }
            $data = [
                'email_template' => $email_template
            ];
            $this->view('addons/catalogs/email_templates/edit', $data);
        }

    public function collection_items($id = null)
    {
        	if(isset($_GET['offset'])){
				$citems = collection_items($id, $_GET['offset']);
			}else{
				$citems = collection_items($id);
			}
            
			// Return JSON response
			header('Content-Type: application/json');
			echo json_encode($citems);
    }

    public function add()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Use sanitizeAndValidateData to handle all POST sanitization and validation
                $data = $this->sanitizeAndValidateData($_POST, [
                    'citem_name' => ['required' => true],
                    'citem_quantity' => ['required' => true],
                    'citem_cost' => ['required' => true],
                    'collection_id' => ['required' => false],
                    'citem_description' => ['required' => true, 'sanitize' => 'ignore_tags'],
                    'citem_status_id' => ['required' => false]
                ], $isApi, 'addons/catalogs/items/add');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                // Handle file upload for featured_image
                $data['citem_image'] = $this->handleFileUpload('citem_image', 'media', APPROOT . MEDIA_FOLDER, true);
                $data['citem_no'] = generate_otp(4);
                
                // Save post if validation passes
                if ($id = $this->catalogModel->addCitem($data)) {
                    $this->handleSuccess($isApi, 'item', $id, 'catalogs/item/' . $id, 'item_added');
                } else {
                    $this->handleOperationError($isApi, 'item', 'add', 'catalogs/add');
                }
            } else {
                $this->handleInvalidMethod($isApi, null, 'addons/catalogs/items/add', ['citem' => null]);
            }
        });
    }

    public function edit($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $citem = citem($id);
            if (empty($citem)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'citem_name' => ['required' => true],
                    'citem_quantity' => ['required' => true],
                    'citem_cost' => ['required' => true],
                    'collection_id' => ['required' => false],
                    'citem_description' => ['required' => true, 'sanitize' => 'ignore_tags'],
                    'citem_status_id' => ['required' => false]
                ], $isApi, 'addons/catalogs/items/edit');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['citem_id'] = $id;

                if ($this->catalogModel->updateCitem($data)) {
                    $this->handleSuccess($isApi, 'item', $id, 'catalogs/item/' . $id, 'item_updated');
                } else {
                    $this->handleOperationError($isApi, 'item', 'update', 'catalogs');
                }
            } else {
                $this->view('addons/catalogs/items/edit', ['citem' => $citem]);
            }
        });
    }

    public function update_image($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $citem = citem($id);
            if (empty($citem)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data['citem_image'] = $this->handleFileUpload('citem_image', 'media', APPROOT . MEDIA_FOLDER, true);
                if ($data['citem_image'] === false) {
				    // Handle error when the file upload fails
				    $data['input_error'][] = 'file_upload_failed';
				}

                $data['citem_id'] = $id;

                if ($this->catalogModel->updateImage($data)) {
                    unlinkUploads('media', $citem->citem_image);
                   $this->handleSuccess($isApi, 'citem', $id, 'catalogs/item/' . $id, 'image_updated');
                } else {
                    $this->handleOperationError($isApi, 'citem', 'update_image', 'catalogs/items');
                }
            } else {
                $this->handleInvalidMethod($isApi, true, 'addons/catalogs/items/show', $data);
            }
        });
    }

    public function item($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $citem = citem($id);
            if (empty($citem) || $citem->citem_added_by != user_id()) {
                return $this->handleNotFound($isApi);
            }

            $data = ['citem' => $citem];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/items/show', $data);
            }
        });
    }

    public function item_in_json($id = NULL)
    {
            $citem = citem($id);
            // Return JSON response
			header('Content-Type: application/json');
			$citem->citem_image_link = URLROOT . DIRECTORY_SEPARATOR . 'app' . MEDIA_FOLDER . $citem->citem_image;
			echo json_encode($citem);
    }

    public function delete($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $citem = citem($id);
            if (empty($citem) || $citem->citem_added_by != user_id()) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                if ($this->catalogModel->deleteCitem($id)) {
                    unlinkUploads('media', $citem->citem_image);
                    $this->handleSuccess($isApi, 'item', $id, 'catalogs', 'item_deleted');
                } else {
                    $this->handleOperationError($isApi, 'item', 'delete', 'catalogs/item/' . $id);
                }
            } else {
                $this->handleInvalidMethod($isApi, 'catalogs');
            }
        });
    }

    // Category-related methods...

    public function collections()
    {
        $this->handleRequest(function($isApi) {
            $collections = $this->catalogModel->getCollections();
            $data = ['collections' => $collections];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/collections/index', $data);
            }
        });
    }

    public function collection($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $collection = $this->catalogModel->getCollectionById($id);
            if (empty($collection) || $collection->collection_added_by != user_id()) {
                return $this->handleNotFound($isApi);
            }

            $data = ['collection' => $collection];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/collections/show', $data);
            }
        });
    }

    public function add_collection()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'collection_name' => ['required' => true],
                    'collection_status_id' => ['required' => false]
                ], $isApi, 'addons/catalogs/collections/add');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }
                $data['collection_no'] = generate_otp(4);

                if ($id = $this->catalogModel->addCollection($data)) {
                    $this->handleSuccess($isApi, 'collection', $id, 'catalogs/collection/' . $id, 'collection_added');
                } else {
                    $this->handleOperationError($isApi, 'collection', 'add', 'addons/catalogs/collections/add');
                }
            } else {
                $this->handleInvalidMethod($isApi, null, 'addons/catalogs/collections/add', ['collection' => null]);
            }
        });
    }

    public function edit_collection($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $collection = $this->catalogModel->getCollectionById($id);
            if (empty($collection) || $collection->collection_added_by != user_id()) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'collection_name' => ['required' => true],
                    'collection_status_id' => ['required' => false]
                ], $isApi, 'addons/catalogs/collections/edit');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['collection_id'] = $id;

                if ($this->catalogModel->updateCollection($data)) {
                    $this->handleSuccess($isApi, 'collection', $id, 'catalogs/collection/' . $id, 'collection_updated');
                } else {
                    $this->handleOperationError($isApi, 'collection', 'update', 'catalogs/collection/' . $id);
                }
            } else {
            	$this->view('addons/catalogs/collections/edit', ['collection' => $collection]);
            }
        });
    }

    public function delete_collection($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $collection = collection($id);
            if (empty($collection) || $collection->collection_added_by != user_id()) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                if ($this->catalogModel->deleteCollection($id)) {
                    $this->handleSuccess($isApi, 'collection', $id, 'catalogs/collections', 'collection_deleted');
                } else {
                    $this->handleOperationError($isApi, 'collection', 'delete', 'collections/show/' . $id);
                }
            } else {
                $this->handleInvalidMethod($isApi, 'catalogs/collections');
            }
        });
    }
    
    // DEPARTMENTS

    public function departments()
    {
        $this->handleRequest(function($isApi) {
            $departments = $this->catalogModel->getDepartments(user_id());
            $data = ['departments' => $departments];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/departments/index', $data);
            }
        });
    }

    public function department($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $department = $this->catalogModel->getdepartmentById($id);
            if (empty($department)) {
                return $this->handleNotFound($isApi);
            }

            $data = ['department' => $department];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/departments/show', $data);
            }
        });
    }

    public function add_department()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'cdepartment_name' => ['required' => true],
                    'cdepartment_phone' => ['required' => true],
                    'cdepartment_email' => ['required' => true],
                    'cdepartment_description' => ['required' => false]
                ], $isApi, 'addons/catalogs/departments/add');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                if ($id = $this->catalogModel->addDepartment($data)) {
                    $this->handleSuccess($isApi, 'department', $id, 'catalogs/department/' . $id, 'department_added');
                } else {
                    $this->handleOperationError($isApi, 'department', 'add', 'addons/catalogs/departments/add');
                }
            } else {
                $this->handleInvalidMethod($isApi, null, 'addons/catalogs/departments/add', ['department' => null]);
            }
        });
    }

    public function edit_department($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $department = $this->catalogModel->getdepartmentById($id);
            if (empty($department)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'cdepartment_name' => ['required' => true],
                    'cdepartment_phone' => ['required' => true],
                    'cdepartment_email' => ['required' => true],
                    'cdepartment_description' => ['required' => false]
                ], $isApi, 'addons/catalogs/departments/edit');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['cdepartment_id'] = $id;

                if ($this->catalogModel->updatedepartment($data)) {
                    $this->handleSuccess($isApi, 'department', $id, 'catalogs/department/' . $id, 'department_updated');
                } else {
                    $this->handleOperationError($isApi, 'department', 'update', 'catalogs/department/' . $id);
                }
            } else {
            	$this->view('addons/catalogs/departments/edit', ['department' => $department]);
            }
        });
    }

    public function delete_department($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $department = $this->catalogModel->getDepartmentById($id);
            if (empty($department)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                if ($this->catalogModel->deleteDepartment($id)) {
                    $this->handleSuccess($isApi, 'department', $id, 'catalogs/departments', 'department_deleted');
                } else {
                    $this->handleOperationError($isApi, 'department', 'delete', 'departments/show/' . $id);
                }
            } else {
                $this->handleInvalidMethod($isApi, 'catalogs/departments');
            }
        });
    }
    
    public function send_to_department($name = NULL)
    {
        $this->handleRequest(function($isApi) use ($name) {
            $department = $this->catalogModel->getDepartmentByName($name);
            if (empty($department)) {
                return $this->handleNotFound($isApi);
            }
            
			// Read raw POST data
			$rawData = file_get_contents("php://input");

			// Decode JSON into an associative array
			$data = json_decode($rawData, true);

			// Check if the data was received correctly
			if (json_last_error() === JSON_ERROR_NONE) {
			    $department_name = $data['department_name'] ?? null;
			    $chat_id = $data['chat_id'] ?? null;
			    
			    $email_subject = "Email sent by AI";
			    
			    $user_query = $this->chatModel->getLastChatMessageByChatId($chat_id);
			    
			    $send_email = sendCustomEmail($department->cdepartment_email, $email_subject, $user_query->chat_message);
			    $department_contact_status = '';
			    if($send_email){
					$department_contact_status = 'User query via email successfully. ';
				}
			    
			    if(is_addon_activated('whatsapp_business_ai_chat')){
			    	//$send_whatsapp = whatsapp_send_response($user_uid, $from, $body, $reply=NULL);
			    	
				    // Your WhatsApp API credentials
				    $user = user(chat($chat_id)->chat_added_by);
					$token = $user->whatsapp_access_token;
					$phone_id = $user->whatsapp_phone_number_id; // The ID associated with your phone number
				
					// Prepare the payload for sending the message
					$dataw = [
						"messaging_product" => "whatsapp",
						"to" => $department->cdepartment_phone,
						"text" => ["body" => $user_query->chat_message]
					];

					$payload = json_encode($dataw);

					// Send the response via the WhatsApp API
					$url = "https://graph.facebook.com/".$user->whatsapp_api_version."/$phone_id/messages";
	        
	        
					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_POST, true);
					curl_setopt($ch, CURLOPT_HTTPHEADER, [
							"Authorization: Bearer $token",
							"Content-Type: application/json"
						]);
					curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

					$result = curl_exec($ch);
	        
					$response = json_decode($result, true);
									
					if(json_last_error() === JSON_ERROR_NONE){
						if(isset($response) && isset($response['error'])){
							//add_notification
							notificationToUser($response['error']['message'], $user->user_id, 'whatsapps/chat/'.$chat_id, 'is_whatsapp');
						}else{
							$department_contact_status .= ' User query sent via whatsapp successfully.';
						    // Now you can process the data
						    // For example, insert into DB, send an email, etc.
						    echo json_encode([
						        'status' => 'success',
						        'message' => $department_contact_status,
						        'user_query' => $user_query->chat_message
						    ]);
						}
	        
						curl_close($ch);
					}
				}
			} else {
			    // Handle JSON parsing error
			    http_response_code(400);
			    echo json_encode([
			        'status' => 'error',
			        'message' => 'Invalid JSON received.'
			    ]);
			}
        });
	}
    
    //ORDERS
    public function orders()
    {
        $this->handleRequest(function($isApi) {
            $corders = $this->catalogModel->getCorders(user_id());
            $data = ['corders' => $corders];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/orders/index', $data);
            }
        });
    }

    public function order($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $order = $this->catalogModel->getCorderById($id);
            if (empty($order)) {
                return $this->handleNotFound($isApi);
            }

            $data = ['order' => $order];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('addons/catalogs/orders/show', $data);
            }
        });
    }
    
    public function order_by_transaction_id($transaction_id = null)
    {
        $corder = $this->catalogModel->getCorderByTransactionId($transaction_id);
        $corder_items = $this->catalogModel->getOrderItems($corder->corder_id);
        
        $items = array();
		$items['order_number'] = $corder->corder_id;
		
		foreach($corder_items as $item) {
		    // Store each item in a sub-array
		    $items['items'][] = array(
		        'item_name' => $item->citem_name,
		        'quantity' => $item->corder_item_quantity,
		        'unit_cost' => $item->corder_item_cost,
		        'total_cost' => $item->corder_item_cost * $item->corder_item_quantity
		    );
		}

		// Return JSON response
		header('Content-Type: application/json');
		echo json_encode($items);
    }
    

    public function check_payment_status() {
		    // Example PHP code to handle the request
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		    // Get the payment reference from the request
		    $data = json_decode(file_get_contents('php://input'), true);
		    $transaction_reference = $data['transaction_reference'];
		    $ccart_id = $data['ccart_id'];
		    
		    // Here, you'd check the payment status from your payment provider or database
		    $paymentStatus = $this->catalogModel->getCorderByTransactionReference($transaction_reference); // This is just an example function
		    //$paymentStatus = true; // This is just an example function
		    if(!empty($paymentStatus) && !empty($paymentStatus->transaction_id)){
		    	
		    	//Update Payment Link Status
		    	$pl = [
		    		'cpayment_link_status_id' => true,
		    		'cpayment_link_uid' => $transaction_reference
		    	];
		    	$this->catalogModel->updateCPaymentLink($pl);
		    	
		    	$ccart = $this->catalogModel->getCCartById($ccart_id);
		    	
		    	$source = [
		    		'source' => $ccart->source,
		    		'source_id' => $ccart->source_id,
		    		'corder_id' => $paymentStatus->corder_id
		    	];
		    	$this->catalogModel->updateOrderSource($source);
		    	
		    	//Delete cart items
		    	$delete = [
		    		'ccart_id' => $ccart_id
		    	];
		    	$this->catalogModel->deleteCcart($delete);
		    	$ccart_items = $this->catalogModel->getCCartItems($ccart_id);
		    	$count = ((array)$ccart_items);
		    	for($i = 0; $i < count($count); $i++){
			    	$delete['citem_id'] = $count[$i]->citem_id;
			    	$this->catalogModel->removeCcartItem($delete);
				}
				
				//Notify the buyer
				// Initialize cURL session
				$ch = curl_init();

				// Set the URL to send the GET request to
				$url = '';
				if($ccart->source == 'whatsapp'){
					$url = URLROOT.'/whatsapps/message_payload_items/'.user($paymentStatus->corder_added_by)->user_uid.'/'.$ccart->source_id.'/ORDER'.$paymentStatus->corder_no;
				}elseif($ccart->source == 'instagrams'){
					$url = URLROOT.'/instagrams/message_payload/'.user($paymentStatus->corder_added_by)->user_uid.'/'.$ccart->source_id.'/ORDER'.$paymentStatus->corder_no;
				}
				curl_setopt($ch, CURLOPT_URL, $url);

				// Set cURL options
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // To get the response as a string
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // To follow redirects if any

				// Execute cURL request
				$response = curl_exec($ch);

				// Check if there was an error
				if(curl_errno($ch)) {
				    echo 'cURL error: ' . curl_error($ch);
				} else {
				    // Output the response
				    echo $response;
				}

				// Close cURL session
				curl_close($ch);
		    	
				$dt = [
					'status' => true,
					'transaction_id' => $paymentStatus->transaction_id
					//'transaction_id' => 'transaction_reference'
				];
			}else{
				$dt = [
					'status' => false,
					'transaction_id' => null
				];
			}

		    // Send a JSON response back
		    echo json_encode($dt);
		    //echo json_encode(['status' => 'failure']);
		}
	}
    
    public function place_order() {
        header('Content-Type: application/json');

        $json = file_get_contents('php://input');
        $order_data = json_decode($json, true);

        if (!$order_data) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            return;
        }
        
        $totalCost = 0;

	    foreach ($order_data['items'] as $item) {
	        $totalCost += $item['quantity'] * $item['price'];
	    }
        
        $data = [
        	'corder_added_by' => $order_data['user_id'],
	        'firstname' => $order_data['firstname'],
	        'lastname' => $order_data['lastname'],
	        'phone' => $order_data['phone'],
	        'email' => $order_data['email'],
	        'address' => $order_data['address'],
	        'corder_cost' => $totalCost,
	        'cpayment_option' => $order_data['cpayment_option'],
	        'items' => $order_data['items'],
	        
            'credit_card' => $order_data['credit_card'],
            'cvv' => $order_data['cvv'],
            'expiration_month' => $order_data['expiration_month'],
            'expiration_year' => $order_data['expiration_year'],
            
            'corder_no' => generate_otp(4),
            
            'public_key' => json_decode(cpayment_settings('flutterwave', $order_data['user_id'])->cpayment_settings_data)->flutterwave_public_key,
		    'customer[email]' => $order_data['email'],
		    'customer[name]' => $order_data['firstname'].' '.$order_data['lastname'],
		    'tx_ref' => uid(),
		    'amount' => $totalCost,
		    'currency' => getOption('default_currency'),
		    'meta[source]' => 'docs-html-test',
		    
		    'cpayment_link_uid' => $order_data['cpayment_link_uid']
        ];

        if (empty($data['items'])) {
            echo json_encode(['success' => false, 'message' => 'No items in order']);
            return;
        }
        
        $po = [
	        'cpayment_option' => $data['cpayment_option'],
	        'cpayment_settings_added_by' => $data['corder_added_by']
        ];
        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
        
        $orderData = [
	        'cpayment_data' => $getCPaymentSettings,
	        'email' => $data['email'],
	        'corder_cost' => $data['corder_cost'],
	        'corder_added_by' => $data['corder_added_by']
	    ];
        
        $cpayment_option = 'c'.$po['cpayment_option'];
        $payment = $this->$cpayment_option(array_merge($orderData, $data));
                
        if($payment['status'] && isset($payment['transaction_id'])){
        	
        	$this->post_order_details($data, $payment);
        	
        	/* else {
	            echo json_encode(['success' => false, 'message' => 'Failed to place order']);
	        }*/
		}elseif($payment['status'] && !isset($payment['transaction_id']) && isset($payment['payment_url'])){
        	$data['transaction_id'] = null;
        	$data['transaction_reference'] = $payment['transaction_reference'];
	        $orderId = $this->catalogModel->addOrder($data);
	        for($i = 0; $i < count($data['items']); $i++){
	        	$items = [
			        'citem_order_id' => $orderId,
			        'citem_id' => $data['items'][$i]['id'],
			        'citem_name' => $data['items'][$i]['name'],
			        'corder_item_quantity' => $data['items'][$i]['quantity'],
			        'citem_quantity' => $data['items'][$i]['quantity'],
			        'corder_item_cost' => $data['items'][$i]['price'],
		        ];
				
	            $this->catalogModel->addOrderItem($items);
		        $this->catalogModel->removeStockItem($items);
			}
			echo json_encode(['success' => false, 'payment_url' => $payment['payment_url'], 'transaction_reference' => $payment['transaction_reference'] ?? null]);
		}else{
			echo json_encode(['success' => false, 'message' => $payment['message']]);
		}
    }
    
    public function post_order_details($data, $payment){
    	$data['transaction_id'] = $payment['transaction_id'];
    	$data['transaction_reference'] = null;
        $orderId = $this->catalogModel->addOrder($data);
        
        if ($orderId) {
	        for($i = 0; $i < count($data['items']); $i++){
	        	$items = [
			        'citem_order_id' => $orderId,
			        'citem_id' => $data['items'][$i]['id'],
			        'citem_name' => $data['items'][$i]['name'],
			        'corder_item_quantity' => $data['items'][$i]['quantity'],
			        'corder_item_cost' => $data['items'][$i]['price'],
		        ];
				
	            $this->catalogModel->addOrderItem($items);
	            $this->catalogModel->removeStockItem($items);
			}
			
		    	//Update Payment Link Status
		    	$pl = [
		    		'cpayment_link_status_id' => true,
		    		'cpayment_link_uid' => $data['cpayment_link_uid']
		    	];
		    	$this->catalogModel->updateCPaymentLink($pl);
		    	
		    	$cpayment_link = $this->catalogModel->getCPaymentLinkByUid($data['cpayment_link_uid']);
		    	
		    	//Delete cart items
		    	$delete = [
		    		'ccart_id' => $cpayment_link->ccart_id
		    	];
		    	$this->catalogModel->deleteCcart($delete);
		    	$ccart_items = $this->catalogModel->getCCartItems($cpayment_link->ccart_id);
		    	$count = ((array)$ccart_items);
		    	for($i = 0; $i < count($count); $i++){
			    	$delete['citem_id'] = $count[$i]->citem_id;
			    	$this->catalogModel->removeCcartItem($delete);
				}
				
				$order = $this->catalogModel->getCorderById($orderId);
				$message = "Order ".$order->corder_no." has been placed successfully.";
				
				//notification to account owner
                sendEmail('OrderPlacedForAdmin', $order->email, 'catalogs', $orderId);
                $this->sendWhatsapp($order, $message);
                
				//notification to buyer
                sendEmail('OrderPlaced', $order->email, 'catalogs', $paymentStatus->corder_id);
                $this->sendWhatsapp($order, $message, 'buyer');
                $this->fulfill_order($paymentStatus->corder_id, $order->corder_added_by);
                
				
			
            echo json_encode(['success' => true, 'order_id' => $orderId, 'transaction_id' => $payment['transaction_id']]);
        }
	}
	
	public function sendWhatsapp($order, $message, $buyer = null){
	    if(is_addon_activated('whatsapp_business_ai_chat')){
			    	//$send_whatsapp = whatsapp_send_response($user_uid, $from, $body, $reply=NULL);
			    	
				    // Your WhatsApp API credentials
				    $user = user($order->corder_added_by);
					$token = $user->whatsapp_access_token;
					$phone_id = $user->whatsapp_phone_number_id; // The ID associated with your phone number
				
					// Prepare the payload for sending the message
					$dataw = [
						"messaging_product" => "whatsapp",
						"to" => isset($buyer) ? $user->phone : $user->calling_code.$user->phone,
						"text" => ["body" => $message]
					];

					$payload = json_encode($dataw);

					// Send the response via the WhatsApp API
					$url = "https://graph.facebook.com/".$user->whatsapp_api_version."/$phone_id/messages";
	        
	        
					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_POST, true);
					curl_setopt($ch, CURLOPT_HTTPHEADER, [
							"Authorization: Bearer $token",
							"Content-Type: application/json"
						]);
					curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

					$result = curl_exec($ch);
	        
					$response = json_decode($result, true);
									
					if(json_last_error() === JSON_ERROR_NONE){
						if(isset($response) && isset($response['error'])){
							//add_notification
							notificationToUser($response['error']['message'], $user->user_id, 'catalogs/orders', 'is_whatsapp');
						}else{
							$message = ' User query sent via whatsapp successfully.';
						    // Now you can process the data
						    // For example, insert into DB, send an email, etc.
						    echo json_encode([
						        'status' => 'success',
						        'message' => $message
						    ]);
						}
	        
						curl_close($ch);
					}
				}
	}

    public function fulfill_order($id = NULL, $user_id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $corder = $this->catalogModel->getCorderById($id);
            if (empty($corder)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            	$data = [
            		'corder_fulfilled_by' => user_id() ?? $user_id,
            		'corder_status_id' => 2,
            		'corder_id' => $id
            	];
                if ($this->catalogModel->fulfillOrder($data)) {
                sendEmail('OrderFulfilled', $corder->email, 'catalogs', $id);
                    $this->handleSuccess($isApi, 'order', $id, 'catalogs/order/'.$id, 'order_fulfilled');
                } else {
                    $this->handleOperationError($isApi, 'order', 'fulfill', 'catalogs/order/' . $id);
                }
            } else {
                $this->handleInvalidMethod($isApi, 'catalogs/orders');
            }
        });
    }

    public function cancel_order($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $order = $this->catalogModel->getCorderById($id);
            if (empty($order)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'corder_cancel_reason' => ['required' => true]
                ], $isApi, 'addons/catalogs/orders/cancel');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

            	$data['corder_cancelled_by'] = user_id();
            	$data['corder_status_id'] =3;
                $data['corder_id'] = $id;

                if ($this->catalogModel->cancelOrder($data)) {
                	sendEmail('OrderCancelled', $order->email, 'catalogs', $id);
                    $this->handleSuccess($isApi, 'order', $id, 'catalogs/order/' . $id, 'order_cancelled');
                } else {
                    $this->handleOperationError($isApi, 'order', 'cancel', 'catalogs/order/' . $id);
                }
            } else {
            	$this->view('addons/catalogs/orders/cancel', ['order' => $order]);
            }
        });
    }
    
    //Payments
    public function choosen($id = NULL)
        {
            if ($id == 0) {
                unset($id);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                if (isset($_POST['payment_option'])) {
                    $datax = [
                        'corder_cost' => $_POST['corder_cost'],
                        'payment_option_id' => payment_option_slug(cleanString($_POST['payment_option']))->payment_option_id
                    ];
                    
                    //$_SESSION['custom'] = user_id() . '|' . $datax['corder_cost'];
                    
                    if ($_POST['payment_option'] == "stripe") {
                    	$po = [
					        'cpayment_option' => 'stripe',
					        'cpayment_settings_added_by' => user_id()
				        ];
				        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
				        
			            $stripe_settings = json_decode($getCPaymentSettings->cpayment_settings_data);
                    	
                        $datay = [
                            'stripe_settings' => $stripe_settings
                        ];
                        $this->view('addons/catalogs/gateways/stripe', $data = array_merge($datax, $datay));
                    } elseif (in_array($_POST['payment_option'], array("flutterwave", "paystack"))) {
                        $getPaymentSettings = str_replace("_", "", "get" . ucfirst($_POST['payment_option']) . "Settings");
                        $live_enabled = $_POST['payment_option'] . "_live_enabled";
                        $out_live_enabled = $this->settingModel->getOptions($live_enabled);
                        $payment_settings = $this->settingModel->$getPaymentSettings($out_live_enabled->option_value);
                        $datay = [
                            $live_enabled => $out_live_enabled,
                            $_POST['payment_option'] . '_settings' => $payment_settings,
                        ];
                        $this->view('addons/catalogs/gateways/pmt', $data = array_merge($datax, $datay));
                    } elseif (in_array($_POST['payment_option'], array("paypal_pro"))) {
                        $getPaymentSettings = str_replace("_", "", "get" . ucfirst($_POST['payment_option']) . "Settings");
                        $live_enabled = $_POST['payment_option'] . "_live_enabled";
                        $out_live_enabled = $this->settingModel->getOptions($live_enabled);
                        $payment_settings = $this->settingModel->$getPaymentSettings($out_live_enabled->option_value);
                        $datay = [
                            $live_enabled => $out_live_enabled,
                            $_POST['payment_option'] . '_settings' => $payment_settings,
                        ];
                        $this->view('addons/catalogs/gateways/pmt_form', $data = array_merge($datax, $datay));
                    }/* elseif ($_POST['payment_option'] == "flutterwave") {
                        $this->view('addons/catalogs/gateways/flutterwave', $datax);
                    }*/
                }
            }
        }
        
        public function cpaystack($data)
        {
        	$paystack_settings = json_decode($data['cpayment_data']->cpayment_settings_data);

            $curl = curl_init();
            
            $email = $data['email'];
            $amount = $data['corder_cost'] * 100;  //the amount in kobo. This value is actually NGN 300

// url to go to after payment
            $callback_url = URLROOT . '/catalogs/cpaystack_callback/'.$data['cpayment_data']->cpayment_settings_added_by;
            
            curl_setopt_array($curl, array(
                CURLOPT_URL => $paystack_settings->paystack_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode([
                    'amount' => $amount,
                    'email' => $email,
                    'callback_url' => $callback_url
                ]),
                CURLOPT_HTTPHEADER => [
                    "authorization: Bearer " . $paystack_settings->paystack_secret_key, //replace this with your own secret key
                    "content-type: application/json",
                    "cache-control: no-cache"
                ],
            ));
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            if ($err) {
                // there was an error contacting the Paystack API
                die('Curl returned error: ' . $err);
            }
            
            $tranx = json_decode($response, true);
            
            
            if (!$tranx['status']) {
                // there was an error from the API
                $return = [
	                'status' => false,
	                'message' => json_encode($tranx['message'])
	            ];
            }else{
				$return = [
	                'status' => true,
	                'payment_url' => $tranx['data']['authorization_url'],
	                'transaction_reference' => $tranx['data']['reference'],
	            ];
			}
			return $return;            
        }
        
        public function cpaystack_callback($user_id)
        {
        	$po = [
		        'cpayment_option' => 'paystack',
		        'cpayment_settings_added_by' => $user_id
	        ];
	        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
	        
            $paystack_settings = json_decode($getCPaymentSettings->cpayment_settings_data);
 //var_dump($paystack_settings);
            $curl = curl_init();
            $reference = $_GET['reference'] ?? '';
            if (!$reference) {
                die('No reference supplied');
            }
            
            $paystack_secret_key = $paystack_settings->paystack_secret_key;
            
            curl_setopt_array($curl, array(
                CURLOPT_URL => $paystack_settings->paystack_verification_url . rawurlencode($reference),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    "accept: application/json",
                    "authorization: Bearer $paystack_secret_key",
                    "cache-control: no-cache"
                ],
            ));
            
            $response = curl_exec($curl);
            
            //var_dump($response);
            
            $err = curl_error($curl);
            
            if ($err) {
				$out = [
                    'status' => false,
                    'message' => $err
                ];
            }else{
            
            $tranx = json_decode($response);
            
            if (!$tranx->status) {
                // there was an error from the API
                die('API returned error: ' . $tranx->message);
            }
            
			if (session_status() == PHP_SESSION_NONE) {
			    session_start();  // Start the session if it's not already started
			}
            if ('success' == $tranx->data->status) {
            	
            	$paymentStatus = $this->catalogModel->getCorderByTransactionReference($reference);
            	
            	if(!empty($paymentStatus) && is_null($paymentStatus->transaction_id) && ($tranx->data->amount / 100) == $paymentStatus->corder_cost){
					//Update order transaction ID
					$data = [
						'transaction_id' => $tranx->data->id,
						'corder_id' => $paymentStatus->corder_id
					];
					if($this->catalogModel->updateOrder($data)){
						$out = [
		                    'status' => true,
		                    'transaction_id' => $tranx->data->id
		                ];
					}else{
						$out = [
		                    'status' => false,
		                    'message' => 'order_could_not_be_updated'
		                ];
					}
					
				}else{
					$out = [
	                    'status' => false,
	                    'message' => 'transaction_reference_could_not_be_found_or_order_completed.'
	                ];
				}
            } else {
                $out = [
                    'status' => false,
                    'message' => json_encode($response)
                ];
            }
		}
            
            if(empty($out['message'])){
				
				$order = $this->catalogModel->getCorderById($paymentStatus->corder_id);
				
				$user = user($order->corder_added_by);
				
				$message = "Order ".$order->corder_no." has been placed successfully.";
				
				//notification to account owner
                sendEmail('OrderPlacedForAdmin', $user->email, 'catalogs', $paymentStatus->corder_id);
                $this->sendWhatsapp($order, $message);
                
				//notification to buyer
                sendEmail('OrderPlaced', $order->email, 'catalogs', $paymentStatus->corder_id);
                $this->sendWhatsapp($order, $message, 'buyer');
                $this->fulfill_order($paymentStatus->corder_id, $order->corder_added_by);
                
                
				echo 'Order completed successfully. You can close this window.';
			}
            return $out;
        }
        
        public function cflutterwave($data)
        {
        	$flutterwave_settings = json_decode($data['cpayment_data']->cpayment_settings_data);
			// Flutterwave API endpoint
			$url = 'https://api.flutterwave.com/v3/payments';
			
			$callback_url = URLROOT . '/catalogs/cflutterwave_success/'.$data['cpayment_data']->cpayment_settings_added_by;

			// Prepare POST data
			$data = [
			    //'public_key' => $flutterwave_settings->flutterwave_public_key,
			    'customer' => [
				    'email' => $data['email'],
				    'name' => $data['firstname'].' '.$data['lastname']
			    ],
			    'tx_ref' => uid(),
			    'amount' => $data['corder_cost'],
			    'currency' => getOption('default_currency'),
			    'redirect_url' => $callback_url
			];
			// Initialize cURL session
			$ch = curl_init();

			// Set cURL options
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, true);               // Set the method to POST
			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); // Encode the data to send
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);    // Get the response as a string
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);   // Disable SSL verification (recommended for testing)
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "authorization: Bearer " . $flutterwave_settings->flutterwave_secret_key,
                    "Content-Type: application/json"
                ]);  
			// Execute cURL request and capture the response
			$response = curl_exec($ch);
			$err = curl_error($ch);
            
            if ($err) {
                // there was an error contacting the Paystack API
                die('Curl returned error: ' . $err);
                $return = [
	                'status' => false,
	                'message' => 'Curl returned error: ' . $err
	            ];
            }
            
            $tranx = json_decode($response, true);
            //$tranx = ($response);            
            
            if (!isset($tranx['status'])) {
                // there was an error from the API
                $return = [
	                'status' => false,
	                'message' => $tranx['error_id'].' - '.$tranx['message']
	            ];
            }else{
				$return = [
	                'status' => true,
	                'payment_url' => $tranx['data']['link'],
	                'transaction_reference' => $data['tx_ref'],
	            ];
			}
			return $return;            
        }

        public function cflutterwave_success($user_id)
        {
            $po = [
		        'cpayment_option' => 'flutterwave',
		        'cpayment_settings_added_by' => $user_id
	        ];
	        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
	        
            $flutterwave_settings = json_decode($getCPaymentSettings->cpayment_settings_data);
            
            $txid = $_GET['transaction_id'];
            
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://api.flutterwave.com/v3/transactions/$txid/verify",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                    "Authorization: Bearer " . $flutterwave_settings->flutterwave_secret_key
                ),
            ));
            
            $response = curl_exec($curl);
            
            curl_close($curl);
            
            $res = json_decode($response);
            
            if ($res->status == 'success') {
            	
            	$reference = $_GET['tx_ref'];
            	
            	$paymentStatus = $this->catalogModel->getCorderByTransactionReference($reference);
            	
            	if(!empty($paymentStatus) && is_null($paymentStatus->transaction_id) && $res->data->charged_amount == $paymentStatus->corder_cost){
					//Update order transaction ID
					$data = [
						'transaction_id' => $res->data->id,
						'corder_id' => $paymentStatus->corder_id
					];
					if($this->catalogModel->updateOrder($data)){
						$out = [
		                    'status' => true,
		                    'transaction_id' => $res->data->id
		                ];
					}else{
						$out = [
		                    'status' => false,
		                    'message' => 'order_could_not_be_updated'
		                ];
					}
					
				}else{
					$out = [
	                    'status' => false,
	                    'message' => 'transaction_reference_could_not_be_found_or_order_completed.'
	                ];
				}
            } else {
                $out = [
                    'status' => false,
                    'message' => json_encode($response)
                ];
            }
            
            if(empty($out['message'])){
				echo 'Order completed successfully. You can close this window.';
			}
            return $out;
        }
        
        public function cpaypal_pro($input)
        {
            $po = [
		        'cpayment_option' => 'paypal_pro',
		        'cpayment_settings_added_by' => $input['corder_added_by']
	        ];
	        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
	        
            $paypal_settings = json_decode($getCPaymentSettings->cpayment_settings_data);
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $data = [
                    'firstname' => cleanString($input['firstname']),
                    'lastname' => cleanString($input['lastname']),
                    'email' => cleanString($input['email']),
                    'phone' => cleanString($input['phone']),
                    'card_number' => cleanString(str_replace(" ", "", $input['credit_card'])),
                    'cvv' => cleanString($input['cvv']),
                    'expiration_month' => cleanString($input['expiration_month']),
                    'expiration_year' => cleanString($input['expiration_year'])
                ];
                require_once APPROOT . '/third_party/paypal/PaypalPro.php';
                $paypal = new PaypalPro;
                $paypalParams = array(
                    'paymentAction' => 'Sale',
                    'amount' => $input['corder_cost'],
                    'currencyCode' => getOption('default_currency'),
                    'creditCardType' => '',
                    'creditCardNumber' => $data['card_number'],
                    'expMonth' => $data['expiration_month'],
                    'expYear' => $data['expiration_year'],
                    'cvv' => $data['cvv'],
                    'firstName' => $data['firstname'],
                    'lastName' => $data['lastname'],
                    'city' => '',
                    'zip' => '',
                    'countryCode' => '',
                );
                $configOptions = array(
                    'apiUsername' => $paypal_settings->paypal_pro_username,
                    'apiPassword' => $paypal_settings->paypal_pro_password,
                    'apiSignature' => $paypal_settings->paypal_pro_signature,
                    'apiEndpoint' => $paypal_settings->paypal_pro_endpoint,
                    'subject' => '',
                    'authToken' => '',
                    'authSignature' => '',
                    'authTimestamp' => '',
                    'useProxy' => FALSE,
                    'proxyHost' => '127.0.0.1',
                    'proxyPort' => 808,
                    'paypalURL' => $paypal_settings->paypal_pro_url,
                    'version' => '65.1',
                    'ackSuccess' => 'SUCCESS',
                    'ackSuccessWarning' => 'SUCCESSWITHWARNING',
                );
                $response = $paypal->paypalCall($paypalParams, $configOptions);
                $paymentStatus = strtoupper($response["ACK"]);
                if ($paymentStatus == "SUCCESS" && $response['AMT']) {
                    $out = [
                        'status' => true,
                        'transaction_id' => $response['TRANSACTIONID']
                    ];
                } else {
                    $out = [
                        'status' => false,
                        'message' => json_encode($response['L_LONGMESSAGE0'])
                    ];
                }
			}
                return $out;
        }
        
        public function cstripe(){
		$explode = explode("|", $_SESSION['custom']);
            $po = [
		        'cpayment_option' => 'stripe',
		        'cpayment_settings_added_by' => $explode[0]
	        ];
	        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
	        
            $stripe_settings = json_decode($getCPaymentSettings->cpayment_settings_data);
            
		require_once APPROOT . '/third_party/stripe/vendor/autoload.php';
	        
		\Stripe\Stripe::setApiKey($stripe_settings->stripe_secret_key);
			
		header('Content-Type: application/json');
			
		$jsonStr = file_get_contents('php://input');
		$jsonObj = json_decode($jsonStr);
		
		$explode = explode("|", $_SESSION['custom']);
			
		$accepted_currencies_array = array_map('trim', explode(',', payment_option_slug('stripe')->payment_option_zero_decimal_currencies));
		if(in_array(getOption('default_currency'), $accepted_currencies_array)){
			$amount_in_cents = $explode[1];
		} else{
			$amount_in_cents = (float)$explode[1] * 100;
		}

		try{ 
			// Create PaymentIntent with amount, currency and description
			$paymentIntent = \Stripe\PaymentIntent::create([ 
					'amount' => $amount_in_cents,
					'currency' => getOption('default_currency'), 
					'description' => company(1)->company_name, 
					'automatic_payment_methods' => ['enabled' => true]
				]);
			    
			$output = [ 
				'paymentIntentId' => $paymentIntent->id, 
				'clientSecret' => $paymentIntent->client_secret 
			];
			    
			echo json_encode($output); 
		} catch(Error $e){
			http_response_code(500); 
			echo json_encode(['error' => $e->getMessage()]); 
		}
	}
	
	public function cstripe_customer(){
		$explode = explode("|", $_SESSION['custom']);
            $po = [
		        'cpayment_option' => 'stripe',
		        'cpayment_settings_added_by' => $explode[0]
	        ];
	        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
	        
            $stripe_settings = json_decode($getCPaymentSettings->cpayment_settings_data);
            
		require_once APPROOT . '/third_party/stripe/vendor/autoload.php';
	        
		\Stripe\Stripe::setApiKey($stripe_settings->stripe_secret_key);
			
		header('Content-Type: application/json');
			
		$jsonStr = file_get_contents('php://input');
		$jsonObj = json_decode($jsonStr);
			
		$payment_intent_id = !empty($jsonObj->payment_intent_id)?$jsonObj->payment_intent_id:''; 
		$fullname = !empty($jsonObj->fullname)?$jsonObj->fullname:''; 
		$email = !empty($jsonObj->email)?$jsonObj->email:''; 
			    
		// Add new customer fullname and email to stripe 
		try{   
			$customer = \Stripe\Customer::create(array(  
					'name' => $fullname,  
					'email' => $email 
				));  
		}catch(Exception $e){   
			$error = $e->getMessage();
		} 
			    
		if(empty($error) && !empty($customer)){
			try{
				// Attach Customer Data with PaymentIntent using customer ID
				\Stripe\PaymentIntent::update($payment_intent_id, [
						'customer' => $customer->id 
					]);
			} catch(Exception $e){  
				$error = $e->getMessage();
			}
			$output = [
				'customer_id' => $customer->id 
			];
			echo json_encode($output); 

		}else{ 
			http_response_code(500);
			echo json_encode(['error' => $error]); 
		}
	}
        
	public function cstripe_payment_success(){
		$explode = explode("|", $_SESSION['custom']);
            $po = [
		        'cpayment_option' => 'stripe',
		        'cpayment_settings_added_by' => $explode[0]
	        ];
	        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
	        
            $stripe_settings = json_decode($getCPaymentSettings->cpayment_settings_data);
            
		require_once APPROOT . '/third_party/stripe/vendor/autoload.php';
	        
		\Stripe\Stripe::setApiKey($stripe_settings->stripe_secret_key);
			
		header('Content-Type: application/json');
			
		$jsonStr = file_get_contents('php://input');
		$jsonObj = json_decode($jsonStr);
			
		$payment = !empty($jsonObj->payment_intent)?$jsonObj->payment_intent:''; 
		$customer_id = !empty($jsonObj->customer_id)?$jsonObj->customer_id:''; 
		
		// Retrieve customer information from stripe
		try{
			$customerData = \Stripe\Customer::retrieve($customer_id);  
		}catch(Exception $e){ 
			$error = $e->getMessage(); 
		}
		if(empty($error)){
			// If transaction was successful
			if(!empty($payment) && $payment->status == 'succeeded'){
				$output = [ 
					'transaction_id' => $transaction_id
				];
				echo json_encode($output); 
			}else{ 
				http_response_code(500); 
				echo json_encode(['error' => 'Transaction has been failed!']); 
			} 
		}else{ 
			http_response_code(500);
			echo json_encode(['error' => $error]); 
		}
	}
        
	public function cstripe_payment_status(){
		$explode = explode("|", $_SESSION['custom']);
            $po = [
		        'cpayment_option' => 'stripe',
		        'cpayment_settings_added_by' => $explode[0]
	        ];
	        $getCPaymentSettings = $this->catalogModel->getCPaymentSettings($po);
	        
            $stripe_settings = json_decode($getCPaymentSettings->cpayment_settings_data);
            
		require_once APPROOT . '/third_party/stripe/vendor/autoload.php';
	        
		\Stripe\Stripe::setApiKey($stripe_settings->stripe_secret_key);
		
		$json = file_get_contents('php://input');
		$_POST = json_decode($json, true);

		// Get the parameters from the URL
		$payment_intent_id = $_POST['payment_intent_id'] ?? null;

		//if($customer_id && $payment_intent_id && $client_secret && $redirect_status){
		if($payment_intent_id){
			try{
				// Retrieve the PaymentIntent to confirm its status
				$payment_intent = \Stripe\PaymentIntent::retrieve($payment_intent_id);
				        
				// Check if the payment was successful
				if($payment_intent->status == 'succeeded'){
					$accepted_currencies_array = array_map('trim', explode(',', payment_option_slug('stripe')->payment_option_zero_decimal_currencies));
					if(in_array(getOption('default_currency'), $accepted_currencies_array)){
						$amount = $payment_intent->amount;
					} else{
						$amount = $payment_intent->amount / 100;
					}
					$currency = $payment_intent->currency;
					
					$payment = [
	                    'status' => true,
	                    'transaction_id' => $payment_intent_id
		            ];
					
					$this->post_order_details($_POST, $payment);
			        
                    $out = [
                        'status' => true,
                        'transaction_id' => $payment_intent->id
                    ];
                } else {
                    $out = [
                        'status' => false,
                        'message' => json_encode($payment_intent)
                    ];
                }
			} catch(\Stripe\Exception\ApiErrorException $e){
				$out = [
                    'status' => false,
                    'message' => $e->getMessage()
                ];
			}
		} else{
			$out = [
                'status' => false,
                'message' => 'missing_required_parameters'
            ];
		}
                //return $out;
                
                echo json_encode($out);
    }




    
        
}
