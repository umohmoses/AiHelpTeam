<?php
    
    
    class Files extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            $this->checkSubscription();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
	        $this->handleRequest(function($isApi) {
	            $data = ['chat_files' => chat_files(user_id())];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('files/index', $data);
	            }
	        });
        }
        
        public function upload()
        {
        	$this->hasReachedMax('chat_files');
        	
            $this->view('files/upload');
        }
        
        public function upload_file()
{
    $this->handleRequest(function($isApi) {
    	
		$this->hasReachedMax('chat_files');
        $result = [];
        $fileError = $_FILES['file']['error'];
        
        if ($fileError[0] === UPLOAD_ERR_OK) {
            $target_dir = APPROOT . MEDIA_FOLDER;
            $file_ids = [];

            for ($i = 0; $i < count($_FILES['file']['name']); $i++) {
                $file = fileExists(APPROOT . MEDIA_FOLDER, trim($_FILES['file']['name'][$i]));

                if (move_uploaded_file($_FILES['file']['tmp_name'][$i], $target_dir . $file)) {
                    $data = [
                        'chat_file' => $file,
                        'chat_file_size' => filesize($target_dir . $file),
                        'chat_link' => NULL
                    ];
                    $file_id = $this->chatfileModel->addChatFile($data);
                    $file_ids[] = $file_id;

                    $this->updateUserFileQuota(user_id(), $file_id);
                    $result[] = [
                        "chat_file_id" => $file_id,
                        "chat_file" => URLROOT . '/app' . MEDIA_FOLDER . $file,
                        "status" => true,
                        "message" => label('file_uploaded_successfully')
                    ];
                } else {
                    $result[] = [
                        "chat_file_id" => false,
                        "chat_file" => false,
                        "status" => false,
                        "message" => label('failed_to_upload_file')
                    ];
                }
            }

            if ($_POST['upload_for_chat']) {
                foreach ($file_ids as $file_for_chat) {
                    $response = ai_upload_assistant_file(URLROOT . '/app' . MEDIA_FOLDER . chat_file($file_for_chat)->chat_file);
                    if ($response['status'] === 'success') {
                        $datax = [
                            'chat_file_id' => $file_for_chat,
                            'chat_file_output_id' => $response['file_id'],
                            'chat_file_output_filename' => $response['filename'],
                            'chat_file_output_size' => $response['bytes'],
                            'chat_file_output_status' => $response['file_status']
                        ];
                        $this->chatfileModel->updateChatFileOutput($datax);
                    }
                }
            }
        } else {
            $result[] = [
                "chat_file_id" => false,
                "chat_file" => false,
                "status" => false,
                "message" => label($fileError[0])
            ];
        }

        echo json_encode($result);
    });
}

private function updateUserFileQuota($userId, $fileId)
{
    $user = user($userId);
    
    $dataw = [
        'user_id' => $userId,
        'user_remaining_words' => (int)$user->user_remaining_words,
        'user_remaining_chat_assistants' => (int)$user->user_remaining_chat_assistants,
        'user_remaining_trained_models' => (int)$user->user_remaining_trained_models,
        'user_remaining_chat_files' => ($user->user_remaining_chat_files > 0) ? (int)$user->user_remaining_chat_files - 1 : -1,
        'user_remaining_chat_links' => (int)$user->user_remaining_chat_links,
        'user_remaining_chat_sitemaps' => (int)$user->user_remaining_chat_sitemaps
    ];

    $dataz = [
        'user_id' => $userId,
        'type' => 'chat_files',
        'transaction_type' => 'out',
        'package_id' => NULL,
        'openai_template_id' => NULL,
        'old' => $dataw['user_remaining_chat_files'] + 1,
        'current' => $dataw['user_remaining_chat_files'],
        'user_package_history_comment' => 'Chat File: ' . $fileId,
        'user_package_history_added_by' => $userId
    ];

    $this->userModel->addUserPackageHistory($dataz);
    $this->userModel->editUserRemaining($dataw);
}

        public function upload_for_chat($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $chat_file = chat_file($id);
        
        if (empty($chat_file)) {
            return $this->handleNotFound($isApi);
        }

        $this->checkOwner(user_id(), $chat_file->chat_file_added_by);

        $this->hasReachedMax('chat_files');

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $data = ['chat_file_id' => $id];

            if (is_null($chat_file->chat_file_output_id)) {
                $response = ai_upload_assistant_file(URLROOT . '/app' . MEDIA_FOLDER . $chat_file->chat_file);

                if (!empty($response) && $response['status'] === 'error') {
                    $data['input_error'] = $response['message'];
                }
            } else {
                $data['input_error'] = "file_already_uploaded";
            }

            if (empty($data['input_error']) && isset($response)) {
                $datax = [
                    'chat_file_id' => $id,
                    'chat_file_output_id' => $response['file_id'],
                    'chat_file_output_filename' => $response['filename'],
                    'chat_file_output_size' => $response['bytes'],
                    'chat_file_output_status' => $response['file_status']
                ];

                if ($this->chatfileModel->updateChatFileOutput($datax)) {
                    $this->handleSuccess($isApi, 'file', $id, 'files/show/' . $id, 'file_uploaded_for_chatting');
                } else {
                    $this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'files/show/' . $id, 'uploading_file_for_chatting_failed');
                }
            } else {
                $this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'files/show/' . $id, $data['input_error']);
            }
        }else{
			$this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'files/show/' . $id);
		}
    });
}
        
        public function show($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
	            $chat_file = chat_file($id);
	            if (empty($chat_file)) {
	                return $this->handleNotFound($isApi);
	            }
	            
	            $this->checkOwner(user_id(), $chat_file->chat_file_added_by);

	            $data = ['chat_file' => $chat_file];
	            
	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('files/show', $data);
	            }
	        });
        }
        
        public function chat_file($id = NULL)
        {
            $chat_file = chat_file($id);
            if (empty($chat_file) || $chat_file->chat_file_added_by != user_id()) {
                redirect(404);
                die();
            }
            redirect('chats/file/' . $id);
            die();
        }
        
        public function delete($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $chat_file = chat_file($id);

        if (empty($chat_file)) {
            return $this->handleNotFound($isApi);
        }
        
        $this->checkOwner(user_id(), $chat_file->chat_file_added_by);

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $_GET = sanitize_get();

            if ($this->chatfileModel->deleteChatFile($id)) {
                unlinkUploads('media', $chat_file->chat_file);

                if (!empty($chat_file->chat_file_output_id)) {
                    ai_delete_file($chat_file->chat_file_output_id);
                }
                $this->handleSuccess($isApi, 'file', $id, 'files', 'file_deleted');
            } else {
                $this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'files', 'file_delete_failed');
            }
        }else{
			$this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'files');
		}
    });
}
        
        
    }