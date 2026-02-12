<?php
    function tool_model()
    {
        return new Tool;
    }
    
    function tools($user_id)
    {
        $model = tool_model();
        return $model->getTools($user_id);
    }
    
    function tool($tool_id)
    {
        $model = tool_model();
        return $model->getToolById($tool_id);
    }
    
    function tool_by_name($tool_name)
    {
        $model = tool_model();
        return $model->getToolByName($tool_name);
    }
    
    
    function tool_exists($name)
    {
        $model = tool_model();
        $row = $model->getToolByName($name);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }
    
    function tool_fields($tool_id)
    {
        $model = tool_model();
        $results = $model->getToolFields($tool_id);
        return $results;
    }
    
    function tool_field($tool_field_id)
    {
        $model = tool_model();
        $results = $model->getToolFieldById($tool_field_id);
        return $results;
    }
    
    function tool_properties($tool_id)
    {
        $model = tool_model();
        $results = $model->getToolProperties($tool_id);
        return $results;
    }
    
    function tool_property($tool_property_id)
    {
        $model = tool_model();
        $results = $model->getToolPropertyById($tool_property_id);
        return $results;
    }
    
    
    function tool_form_processor($tool_name, $tool_args = null)
        {
        	$tool = tool_by_name($tool_name);
			$fields = $fields = tool_fields($tool->tool_id);
			$data = [
				'headers' => [
						'authorization' => $tool->tool_endpoint_authorization,
						'content_type' => $tool->tool_endpoint_content_type,
						'endpoint_url' => $tool->tool_endpoint_url,
						'method' => $tool->tool_endpoint_method
					],
		        'form_data' => []
		    ];
		    
		    $data['tool_name'] = $tool_name;
		    $data['tool_args'] = !empty($tool_args) ? str_replace(['{', '}'], '', $tool_args) : null;

		    foreach ($fields as $field) {
		        $field_data = [
		            'label' => $field->tool_field_label,
		            'name' => $field->tool_field_name,
		            'type' => $field->tool_field_type,
		            'placeholder' => $field->tool_field_placeholder,
		            'required' => $field->tool_field_required,
		        ];

		        // Check if options exist and decode them
		        if (!empty($field->tool_field_options)) {
		            $field_data['options'] = json_decode($field->tool_field_options, true);
		        }

		        $data['form_data'][] = $field_data;
		    }

		    return $data;
		}
		
		function tool_field_types()
	    {
	        $model = tool_model();
	        return $model->getToolFieldTypes();
	    }
		
		function tool_property_types()
	    {
	        $model = tool_model();
	        return $model->getToolPropertyTypes();
	    }
	    
	    function generate_tool_text_files($array) {
		    $created_files = [];

		    foreach ($array as $id) {
		        $tool = tool($id);
		        $user = user(user_id());
		        $items = citems($user->user_id);
		        $dept = new Catalog;
		        $departments = $dept->getDepartments($user->user_id);

		        if (!$items) continue;

		        if ($tool->tool_name == 'social_commerce') {
		            $filename = "product_catalog_" . $user->username . ".txt";
		            $filepath = APPROOT . MEDIA_FOLDER . $filename;

		            $file = fopen($filepath, "w");

		            foreach ($items as $item) {
		                $line = "Item: " . $item->citem_name . "\n" .
		                        "Collection: " . (!empty(collection($item->collection_id)) ? collection($item->collection_id)->collection_name : '') . "\n" .
		                        "Quantity: " . $item->citem_quantity . "\n" .
		                        "Price: " . useCurrency() . number_format($item->citem_cost, 2) . "\n" .
		                        "Description: " . $item->citem_description . "\n" .
		                        "---------------------------\n";
		                fwrite($file, $line);
		            }

		            fclose($file);
		            $created_files[] = $filename;
		            $response = ai_upload_assistant_file(URLROOT . '/app' . MEDIA_FOLDER . $filename);
		            $created_file_ids[] = $response['file_id'];

		        } elseif ($tool->tool_name == 'departments') {
		            $filename = "departments_" . $user->username . ".txt";
		            $filepath = APPROOT . MEDIA_FOLDER . $filename;

		            $file = fopen($filepath, "w");

		            foreach ($departments as $department) {
		                $line = "Department: " . $department->cdepartment_name . "\n" .
		                        "Email: " . $department->cdepartment_email . "\n" .
		                        "Phone: " . $department->cdepartment_phone . "\n" .
		                        "Description: " . $department->cdepartment_description . "\n" .
		                        "---------------------------\n";
		                fwrite($file, $line);
		            }

		            fclose($file);
		            $created_files[] = $filename;
		            $response = ai_upload_assistant_file(URLROOT . '/app' . MEDIA_FOLDER . $filename);
		            $created_file_ids[] = $response['file_id'];
		        }
		    }

		    //return !empty($created_files) ? $created_files : false;
		    return !empty($created_file_ids) ? $created_file_ids : false;
		}