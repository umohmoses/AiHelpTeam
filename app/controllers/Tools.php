<?php
    
    #[AllowDynamicProperties]
    class Tools extends Controller
    {
        public function __construct()
        {
	        // Check if user is logged in
	        $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
	        $this->handleRequest(function($isApi) {
	            $tools = tools(user_id());
	            $data = ['tools' => $tools];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('tools/index', $data);
	            }
	        });
        }
        
        public function add()
{
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and validate input
            $data = $this->sanitizeAndValidateData($_POST, [
                'tool_name' => ['required' => true],
                'tool_description' => ['required' => true],
                'tool_message' => ['required' => true],
                'tool_endpoint_url' => ['required' => true],
                'tool_endpoint_authorization' => ['required' => true],
                'tool_endpoint_method' => ['required' => true],
                'tool_endpoint_content_type' => ['required' => true],
                'tool_field_label' => ['required' => false],
                'tool_field_name' => ['required' => false],
                'tool_field_placeholder' => ['required' => false],
                'tool_field_type' => ['required' => false],
                'tool_field_required' => ['required' => false],
                'tool_field_options_text' => ['required' => false],
                'tool_field_options_value' => ['required' => false],
                'tool_property' => ['required' => false],
                'tool_property_type' => ['required' => false],
                'tool_property_required' => ['required' => false],
                'tool_property_description' => ['required' => false],
                'tool_property_enum' => ['required' => false]

            ], $isApi, 'tools/add');

            if ($data === false) {
                return; // Validation errors handled by handleValidationError
            }

            // Additional validation
            if (!openai_function_name_valid($data['tool_name'])) {
                $data['input_error'] = 'tool_name_must_be_a-z_A-Z_0-9_or_contain_underscores_and_dashes_with_a_maximum_length_of_64';
            }
            if (!empty(tool_exists($data['tool_name'], user_id()))) {
                $data['input_error'] = 'tool_name_already_exists';
            }
            
			if (empty($data['input_error'])) {
	            // Save tool if validation passes
	            if ($id = $this->toolModel->addTool($data)) {
	                // Insert tool fields
	                foreach ($data['tool_field_name'] as $index => $field_name) {
	                    $field_label = $data['tool_field_label'][$index];
	                    $field_placeholder = $data['tool_field_placeholder'][$index];
	                    $field_type = $data['tool_field_type'][$index];
	                    $field_required = isset($data['tool_field_required'][$index]) ? 1 : 0;

	                    // Handle options for types that need them
	                    $optionsArray = [];
	                    if (in_array($field_type, ['radio', 'checkbox', 'select'])) {
	                        foreach ($data['tool_field_options_text'] as $optIndex => $optionText) {
	                            $optionsArray[] = [
	                                'value' => $data['tool_field_options_value'][$optIndex],
	                                'text' => $optionText
	                            ];
	                        }
	                    }

	                    $optionsJson = !empty($optionsArray) ? json_encode($optionsArray) : null;

	                    $fields = [
	                        'tool_id' => $id,
	                        'tool_field_name' => item_slug($field_name),
	                        'tool_field_label' => $field_label,
	                        'tool_field_placeholder' => $field_placeholder,
	                        'tool_field_type' => $field_type,
	                        'tool_field_required' => $field_required,
	                        'tool_field_options' => $optionsJson
	                    ];

	                    // Check for required fields before adding
	                    if (!empty($fields['tool_field_label']) && 
	                        !empty($fields['tool_field_placeholder']) && 
	                        !empty($fields['tool_field_type'])) {
	                        $this->toolModel->addToolField($fields);
	                    }
	                }


					for ($i=0; $i < count($data['tool_property']); $i++) { 
						$property = [
							'tool_property' => $data['tool_property'][$i],
							'tool_property_type' => $data['tool_property_type'][$i],
							'tool_property_description' => $data['tool_property_description'][$i],
							'tool_property_enum' => $data['tool_property_enum'][$i],
							'tool_property_required' => isset($data['tool_property_required'][$i]) ? 1 : 0
						];
						
	                    // Check for required property before adding
	                    if (!empty($property['tool_property']) && 
	                        !empty($property['tool_property_type'])) {
	                        $this->toolModel->addToolProperty($property);
	                    }
	                }
	                
	                $this->handleSuccess($isApi, 'tool', $id, 'tools/edit/' . $id, 'tool_added');
	            } else {
	                $this->handleOperationError($isApi, 'tool', 'add', 'tools/add');
	            }
            }else{
				$this->handleOperationError($isApi, 'tool', 'add', 'tools/add', $data['input_error']);
			}
        } else {
            $this->handleInvalidMethod($isApi, null, 'tools/add');
        }
    });
}
  
        public function edit($id = NULL)
        {
            $tool = tool($id);
            if (empty($tool)) {
                redirect(404);
                die();
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
				    "tool_id" => $id,
				    "tool_name" => cleanString($_POST['tool_name']),
				    "tool_description" => cleanString($_POST['tool_description']),
				    "tool_message" => cleanString($_POST['tool_message']),
				    "tool_endpoint_url" => cleanString($_POST['tool_endpoint_url']),
				    "tool_endpoint_authorization" => cleanString($_POST['tool_endpoint_authorization']),
				    "tool_endpoint_method" => cleanString($_POST['tool_endpoint_method']),
				    "tool_endpoint_content_type" => cleanString($_POST['tool_endpoint_content_type']),
				    "tool_field_label" => $_POST['tool_field_label'],
				    "tool_field_name" => $_POST['tool_field_name'],
				    "tool_field_placeholder" => $_POST['tool_field_placeholder'],
				    "tool_field_type" => $_POST['tool_field_type'],
				    "tool_field_required" => $_POST['tool_field_required'],
				    "tool_field_options_text" => $_POST['tool_field_options_text'] ?? null,
				    "tool_field_options_value" => $_POST['tool_field_options_value'] ?? null,
					'tool_property' => $_POST['tool_property'],
					'tool_property_type' => $_POST['tool_property_type'],
					'tool_property_required' => $_POST['tool_property_required'],
					'tool_property_description' => $_POST['tool_property_description'],
					'tool_property_enum' => $_POST['tool_property_enum'],
				    'tool' => $tool
				];
                if (empty($data['tool_name'])) {
                    $data['input_error'][] = 'please_enter_tool_name';
                }
                if (!openai_function_name_valid($data['tool_name'])) {
                    $data['input_error'][] = 'tool_name_must_be_a-z_A-Z_0-9_or_contain_underscores_and_dashes_with_a_maximum_length_of_64';
                }
                if (empty($data['tool_description'])) {
                    $data['input_error'][] = 'please_enter_tool_description';
                }
                if (empty($data['input_error'])) {
                    if ($this->toolModel->updateTool($data)) {
                    	
					    // Loop through the data and insert each row
					    foreach ($data['tool_field_name'] as $index => $field_name) {
						    $field_label = $data['tool_field_label'][$index];
					        $field_placeholder = $data['tool_field_placeholder'][$index];
					        $field_type = $data['tool_field_type'][$index];
    						$field_required = (isset($data['tool_field_required'][$index])) ? 1 : 0;
    						
						    // Handle options for types that need them
					        $optionsArray = [];
					        if (in_array($field_type, ['radio', 'checkbox', 'select'])) {
					            foreach ($data['tool_field_options_text'] as $optIndex => $optionText) {
					                $optionsArray[] = [
					                    'value' => $data['tool_field_options_value'][$optIndex],
					                    'text' => $optionText
					                ];
					            }
					        }
					        
					        $optionsJson = !empty($optionsArray) ? json_encode($optionsArray) : null;
						        
	        				$fields = [
                                'tool_field_id' => isset($_POST['tool_field_id'][$index]) ? cleanString($_POST['tool_field_id'][$index]) : NULL,
	        					'tool_id' => $id,
					            'tool_field_name' => item_slug($field_name),
					            'tool_field_label' => $field_label,
					            'tool_field_placeholder' => $field_placeholder,
					            'tool_field_type' => $field_type,
					            'tool_field_required' => $field_required,
					            'tool_field_options' => $optionsJson
					        ];
					        
					        // Check for required fields before adding
						    if (!empty($fields['tool_field_label']) && 
						        !empty($fields['tool_field_placeholder']) && 
						        !empty($fields['tool_field_type'])) {
                                if (empty($fields['tool_field_id'])) {
                                    $this->toolModel->addToolField($fields);
                                } else {
                                    $this->toolModel->updateToolField($fields);
                                }
                            }
						}
						for ($i=0; $i < count($data['tool_property']); $i++) { 
							$property = [
                                'tool_property_id' => isset($_POST['tool_property_id'][$i]) ? cleanString($_POST['tool_property_id'][$i]) : NULL,
	        					'tool_id' => $id,
								'tool_property' => $data['tool_property'][$i],
								'tool_property_type' => $data['tool_property_type'][$i],
								'tool_property_description' => $data['tool_property_description'][$i],
								'tool_property_enum' => $data['tool_property_enum'][$i],
								'tool_property_required' => isset($data['tool_property_required'][$i]) ? 1 : 0
							];
							
							// Check for required property before adding
							if (!empty($property['tool_property']) && 
								!empty($property['tool_property_type'])) {
									if (empty($property['tool_property_id'])) {
										$this->toolModel->addToolProperty($property);
									}else{
										$this->toolModel->updateToolProperty($property);
									}
							}
						}
                        addActivityLog('tool', $id, 'tool_updated');
                        flash('user_message', 'tools', 'tool_updated');
                    } else {
                        flash('user_message', 'tools', 'updating_tool_failed', 'danger');
                    }
                    redirect('tools/edit/' . $id);
                    die();
                }
                $this->view('tools/edit', $data);
            }
            $data = [
                'tool' => $tool
            ];
            $this->view('tools/edit', $data);
        }
        
        public function delete($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
	            $tool = tool($id);

	            if (empty($tool)) {
	                return $this->handleNotFound($isApi);
	            }

	            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	                if ($this->toolModel->deleteTool($id)) {
	                    return $this->handleSuccess($isApi, 'tool', $id, 'tools', 'tool_deleted');
	                } else {
	                    $this->handleOperationError($isApi, 'tool', 'delete', 'tools');
	                }
	            } else {
	                $this->handleInvalidMethod($isApi, 'tools');
	            }
	        });
        }
        
        public function delete_field($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
	            $tool_field = tool_field($id);

	            if (empty($tool_field)) {
	                return $this->handleNotFound($isApi);
	            }

	            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	                if ($this->toolModel->deleteToolField($id)) {
	                    return $this->handleSuccess($isApi, 'tool_field', $tool_field->tool_id, 'tools/edit/' . $tool_field->tool_id, 'tool_updated');
	                } else {
	                    $this->handleOperationError($isApi, 'tool_field', 'delete_field', 'tools/edit/' . $tool_field->tool_id, 'updating_tool_failed');
	                }
	            } else {
	                $this->handleInvalidMethod($isApi, 'tools/edit/' . $tool_field->tool_id);
	            }
	        });
        }
        
        public function delete_field_option($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
	            $tool_field = tool_field($id);

	            if (empty($tool_field) || !isset($_GET['option'])) {
	                return $this->handleNotFound($isApi);
	            }

	            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
					// Decode JSON to PHP array
					$array = json_decode($tool_field->tool_field_options, true);
					// Loop through the array and find the item to delete
					foreach ($array as $key => $item) {
					    if ($key === (int)$_GET['option']) {
					        unset($array[$key]); // Remove the item
					        break; // Exit the loop after deleting
					    }
					}
					// Optionally, reindex the array
					$array = array_values($array);
					// Encode back to JSON if needed
					$json = json_encode($array);
		            
		            $data = [
		                'tool_field_id' => $field_id,
		                'tool_field_options' => $json ?? NULL
		            ];
            
	                if ($this->toolModel->updateToolFieldOption($data)) {
	                    return $this->handleSuccess($isApi, 'tool_field', $tool_field->tool_id, 'tools/edit/' . $tool_field->tool_id, 'tool_updated');
	                } else {
	                    $this->handleOperationError($isApi, 'tool_field', 'delete_field_option', 'tools/edit/' . $tool_field->tool_id, 'updating_tool_failed');
	                }
	            } else {
	                $this->handleInvalidMethod($isApi, 'tools/edit/' . $tool_field->tool_id);
	            }
	        });
        }
        
        public function delete_property($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
	            $tool_property = tool_property($id);

	            if (empty($tool_property)) {
	                return $this->handleNotFound($isApi);
	            }

	            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	                if ($this->toolModel->deleteToolproperty($id)) {
	                    return $this->handleSuccess($isApi, 'tool_property', $tool_property->tool_id, 'tools/edit/' . $tool_property->tool_id, 'tool_updated');
	                } else {
	                    $this->handleOperationError($isApi, 'tool_property', 'delete_property', 'tools/edit/' . $tool_property->tool_id, 'updating_tool_failed');
	                }
	            } else {
	                $this->handleInvalidMethod($isApi, 'tools/edit/' . $tool_property->tool_id);
	            }
	        });
        }
        
        
    }
