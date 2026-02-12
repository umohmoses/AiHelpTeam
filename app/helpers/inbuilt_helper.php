<?php

function inbuilt_departments($id){
    $model = new Catalog;
    $departments = array();
    foreach($model->getDepartments($id) as $dept){
        $departments[] = $dept->cdepartment_name;
    }
    return $departments;
}

function inbuilt_short_code_without_number(){
    $model = new Catalog;
    /*$short_code_without_number = array_map(function($scode) {
        return $scode->cshort_code . ' - ' . $scode->cshort_code_description;
    }, $model->getCShortCodes(0));
    // Optionally, you can join them with commas, if needed:
    //$short_code_without_number = implode(', ', $short_code_without_number);*/

    foreach($model->getCShortCodes(1) as $scode){
        $short_code_without_number[] = $scode->cshort_code;
    }
    return $short_code_without_number;
}

function inbuilt_short_code_with_number(){
    $model = new Catalog;
    $short_code_with_number = array_map(function($scode) {
        return $scode->cshort_code . ' - ' . $scode->cshort_code_description;
    }, $model->getCShortCodes(0));
    // Optionally, you can join them with commas, if needed:
    $short_code_with_number = implode(', ', $short_code_with_number);
    return $short_code_with_number;
}

function inbuilt_catalog_codes(){
    $catalog_codes = [
        'CATALOG' => 'A list of all items',
        'COLLECTIONS' => 'A list of all available collections / categories',
        'COLLECTION1234' => 'A list of all items under a certain collection. The number varies with each collection'
    ];
}

function handle_tool_calls($inputData, $user_id, $from){
    file_put_contents(time() . uid() . "ZZZZZZZZZZZZ562.txt", print_r($inputData, true));
$tools = json_decode($inputData['tool_calls']);
    file_put_contents(time() . uid() . "ZZZZZZZZZZZZ562tools.txt", print_r($tools, true));
$tool_name = $tools->tool_name;
$tool_args = $tools->tool_args ?? '';
    file_put_contents(time() . uid() . "ZZZZZZZZZZZZ562tool_name.txt", print_r($tool_name, true));

$tool_args_items = explode(":", $tool_args);
    file_put_contents(time() . uid() . "ZZZZZZZZZZZZ562tool_args.txt", print_r($tool_args_items, true));

if ($tool_name == 'social_commerce') {
// Initialize cURL session
$ch = curl_init();

// Set the URL for the request
$url = URLROOT."/scommerces";

// Define POST data (usually an associative array)
/*$data = array(
'key1' => 'value1',
'key2' => 'value2'
);*/
$data =	[
'action' => $tool_args_items[1],
'added_by' => $from,
//'added_by' => $inputData['added_by']
];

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

// Check if there was an error with the cURL request
if ($response === false) {
$out = [
    'success' => false,
    'status' => 'failed',
    'tool_name' => $tool_name,
    'message' => 'cURL Error: ' . curl_error($ch)
];
} else {
$out = [
    'success' => true,
    'status' => 'success',
    'tool_name' => $tool_name,
    'action' => $tool_args_items[0],
    'added_by' => $tool_args_items[1],
    $response
];
/*
if ($response['success']) {
    if($response['action'] == ''){

    }
}*/

$out = $response;

}

// Close the cURL session
curl_close($ch);

}elseif($tool_name == 'departments') {
    $model = new Catalog;
	$department = $model->getDepartmentByName($tool_args_items[1]);
	$subject = "User Enquiry – Request for Support";
	$message = "
<p>Dear <strong>Support Team</strong>,</p>

<p>Please see below an enquiry received from a user that requires your assistance:</p>

<hr style=\"border: none; border-top: 1px solid #ccc;\" />

<p><strong>User Name:</strong> [Full Name]<br>
<strong>Email:</strong> [User's Email Address]<br>
<strong>Date Received:</strong> [Date]</p>

<p><strong>Enquiry:</strong></p>
<blockquote style=\"margin: 10px 0; padding-left: 15px; border-left: 3px solid #ccc; color: #555;\">
“[Insert the user's enquiry or message here]”
</blockquote>

<hr style=\"border: none; border-top: 1px solid #ccc;\" />

<p>Kindly review and advise on the next steps or provide the necessary support. Let me know if you need any additional context or if you'd like me to follow up with the user directly.</p>

<p>Thank you for your assistance.</p>

<p>Best regards,<br>
[Your Full Name]<br>
[Your Department/Team]<br>
[Your Contact Information]</p>
";

	
	$send = sendCustomEmail($department->cdepartment_email, $subject, $message);
	
	if($send){
		$out = [
		    'success' => true,
		    'status' => $send,
		    'tool_name' => $tool_name, //department_name
		    'department' => $tool_args_items[1] //TheBunker Customer Care
	    ];
	}else{
		$out = [
		    'success' => false,
		    'status' => 'failed',
		    'tool_name' => $tool_name, //department_name
		    'email_sent_to' => $department->cdepartment_email,
		    'department' => $tool_args_items[1] //TheBunker Customer Care
	    ];
		
	}
}/*elseif($tool_name == 'load_catalog') {
if(strpos($tool_args_items[1], 'COLLECTIONS') !== false){
$json_string = $this->message_payload_collections(user($user_id)->user_uid, $from, $tool_args_items[1]);
}else{
$json_string = $this->message_payload_items(user($user_id)->user_uid, $from, $tool_args_items[1]);
}

file_put_contents(time() . uid() . "replymsgMMMMMMMMMMMMMMMMTTTTTTTTTTTTTTTT.txt", print_r($json_string, true));
//$data = json_decode($json_string, true);
$message_id = $json_string['messages'][0]['id'] ?? null;
if($message_id){
$out = [
    'success' => true,
    'status' => 'success',
    'action' => $tool_args_items[0],
    'added_by' => $tool_args_items[1],
    $json_string
];
}else{
$out = [
    'success' => false,
    'status' => 'failed'
];
}
}*/

return $out;
}

