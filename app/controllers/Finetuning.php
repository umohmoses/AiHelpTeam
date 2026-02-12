<?php
    
    
    class Finetuning extends Controller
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
	            $finetunes = finetune_files(user_id());
	            $data = ['finetunes' => $finetunes];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('finetuning/index', $data);
	            }
	        });
        }
        
        public function files()
        {
            $this->hasReachedMax('trained_models');
            $this->view('finetuning/files');
        }
        
        public function upload()
{
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        	
        	// Handle file upload for finetune file
            $file = $this->handleFileUpload('file', 'media', APPROOT . MEDIA_FOLDER, true);
            if ($file) {
                $data = [
                    'finetune_file' => $file,
                    'finetune_file_size' => filesize(APPROOT . MEDIA_FOLDER . $file)
                ];
                $file_id = $this->finetuneModel->addFineTuneFile($data);
                
                echo json_encode(array(
                    "file_id" => $file_id,
                    "finetune_file" => URLROOT . '/app' . MEDIA_FOLDER . $file,
                    "status" => true,
                    "message" => label('file_uploaded_successfully')
                ));
            } else {
                echo json_encode(array(
                    "file_id" => false,
                    "finetune_file" => false,
                    "status" => false,
                    "message" => label('failed_to_upload_file')
                ));
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'upload');
        }
    });
}

public function upload_for_finetuning($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $finetune_file = finetune_file($id);
        
        if (empty($finetune_file) || $finetune_file->finetune_file_added_by != user_id()) {
            return $this->handleNotFound($isApi);
        }

        $this->hasReachedMax('trained_models');

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (is_null($finetune_file->finetune_file_output_id)) {
                $response = ai_upload_finetune_file(URLROOT . '/app' . MEDIA_FOLDER . $finetune_file->finetune_file);

                if (!empty($response) && $response['status'] == 'error') {
                    $this->handleOperationError($isApi, 'finetuning', 'upload_for_finetuning', 'finetuning/show/' . $id, $response['message']);
                }

                $datax = [
                    'finetune_id' => $id,
                    'finetune_file_output_id' => $response['file_id'],
                    'finetune_file_output_filename' => $response['filename'],
                    'finetune_file_output_size' => $response['bytes'],
                    'finetune_file_output_status' => $response['file_status']
                ];

                if ($this->finetuneModel->updateFineTuneFileOutput($datax)) {
                    $this->updateUserModelTokens($response);
                    $this->handleSuccess($isApi, 'finetune', $id, 'finetuning/show/' . $id, 'file_uploaded_for_finetuning');
                } else {
                	$this->handleOperationError($isApi, 'finetune', 'upload_for_finetuning', 'finetuning/show/' . $id, 'uploading_file_for_finetuning_failed');
                }
            } else {
                $this->handleOperationError($isApi, 'finetune', 'upload_for_finetuning', 'finetuning/show/' . $id, 'file_already_uploaded');
            }
        }
    });
}

private function updateUserModelTokens($response)
{
    $available_trained_models_prepaid = user(user_id())->user_remaining_trained_models;
    $current_tokens = ($available_trained_models_prepaid == -1) ? $available_trained_models_prepaid : ($available_trained_models_prepaid - 1);

    $dataw = [
        'user_id' => user_id(),
        'user_remaining_words' => (int)user(user_id())->user_remaining_words,
        'user_remaining_chat_assistants' => (int)user(user_id())->user_remaining_chat_assistants,
        'user_remaining_trained_models' => (int)$current_tokens,
        'user_remaining_chat_files' => (int)user(user_id())->user_remaining_chat_files,
        'user_remaining_chat_links' => (int)user(user_id())->user_remaining_chat_links,
        'user_remaining_chat_sitemaps' => (int)user(user_id())->user_remaining_chat_sitemaps
    ];

    $dataz = [
        'user_id' => user_id(),
        'type' => 'trained_models',
        'transaction_type' => 'out',
        'package_id' => NULL,
        'openai_template_id' => NULL,
        'old' => (int)$available_trained_models_prepaid,
        'current' => $dataw['user_remaining_trained_models'],
        'user_package_history_comment' => 'Finetune ID: ' . $id,
        'user_package_history_added_by' => user_id()
    ];

    $this->userModel->addUserPackageHistory($dataz);
    $this->userModel->editUserRemaining($dataw);
}

        public function finetune($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $finetune_file = finetune_file($id);
        
        if (empty($finetune_file) || $finetune_file->finetune_file_added_by != user_id()) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!is_null($finetune_file->finetune_file_output_id)) {
                $response = ai_create_finetune_job($finetune_file->finetune_file_output_id);

                if (!empty($response) && $response['status'] == 'error') {
                    $this->handleOperationError($isApi, 'finetuning', 'fimetune', 'finetuning/show/' . $id, $response['message']);
                } else {
                    $datax = [
                        'finetune_id' => $id,
                        'finetune_job_output_id' => $response['finetune_job_id'],
                        'finetune_job_output_status' => $response['finetune_job_status'],
                        'finetune_job_output_model' => $response['finetune_job_model'],
                        'finetune_job_output_tokens' => NULL
                    ];

                    if ($this->finetuneModel->updateFineTuneJobOutput($datax)) {
	                    $this->handleSuccess($isApi, 'finetune', $id, 'finetuning/show/' . $id, 'finetune_job_submitted');
	                } else {
	                	$this->handleOperationError($isApi, 'finetune', 'upload_for_finetuning', 'finetuning/show/' . $id, 'finetune_job_submission_failed');
	                }
                }
            } else {
                $this->handleOperationError($isApi, 'finetune', 'upload_for_finetuning', 'finetuning/show/' . $id, 'file_not_uploaded');
            }
        }
    });
}
        
        public function check_finetune_status($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $finetune_file = finetune_file($id);
        
        if (empty($finetune_file) || $finetune_file->finetune_file_added_by != user_id()) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!is_null($finetune_file->finetune_job_output_id)) {
                $response = ai_retrieve_finetune_job($finetune_file->finetune_job_output_id);

                if (!empty($response) && $response['status'] == 'error') {
                    $this->handleOperationError($isApi, 'finetuning', 'check_finetune_status', 'finetuning/show/' . $id, $response['message']);
                } else {
                    $datax = [
                        'finetune_id' => $id,
                        'finetune_job_output_id' => $response['finetune_job_id'],
                        'finetune_job_output_status' => $response['finetune_job_status'],
                        'finetune_job_output_model' => $response['finetune_job_model'],
                        'finetune_job_output_tokens' => $response['trained_tokens'],
                        'finetune_job_output_model_used' => $response['model']
                    ];

                    if ($this->finetuneModel->updateFineTuneJobOutput($datax)) {
                        $this->handleSuccess($isApi, 'finetune', $id, 'finetuning/show/' . $id, 'finetune_job_status_updated');
                    } else {
                        $this->handleOperationError($isApi, 'finetune', 'check_finetune_status', 'finetuning/show/' . $id, 'finetune_job_update_failed');
                    }
                }
            } else {
                $this->handleOperationError($isApi, 'finetune', 'check_finetune_status', 'finetuning/show/' . $id, 'finetune_job_not_started');
            }
        }
    });
}

    public function show($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $finetune_file = finetune_file($id);
            
            if (empty($finetune_file) || $finetune_file->finetune_file_added_by != user_id()) {
	            return $this->handleNotFound($isApi);
	        }
	        
            $data = ['finetune' => $finetune_file];
            
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('finetuning/show', $data);
            }
        });
    }
        
        public function chat_trained_model($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
	            $finetune_file = finetune_file($id);
	            
	            if (empty($finetune_file) || $finetune_file->finetune_file_added_by != user_id()) {
		            return $this->handleNotFound($isApi);
		        }
	            redirect('chats/trained_model/' . $id);
	            die();
		});
	}
        
        
    }