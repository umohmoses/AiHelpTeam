<?php
    
    
    class Servers extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
{
    $this->handleRequest(function($isApi) {
        $aiFilesResponse = ai_files();
        $data = [
            'ai_files' => ($aiFilesResponse['status'] === 'success') ? $aiFilesResponse['data'] : []
        ];
        
        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('servers/index', $data);
        }
    });
}


public function delete($file_id = NULL)
{
    $this->handleRequest(function($isApi) use ($file_id) {
        $file = ai_retrieve_finetune_file($file_id);
        if (empty($file)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $_GET = sanitize_get();
            $deleteResponse = ai_delete_file($file_id);

            if ($deleteResponse['status'] === 'success') {
                $this->handleSuccess($isApi, 'server', $file_id, 'servers', 'file_deleted');
            } elseif ($deleteResponse['status'] === 'error') {
                $this->handleOperationError($isApi, 'server', 'delete', 'servers', $deleteResponse['message']);
            } else {
                $this->handleOperationError($isApi, 'server', 'delete', 'servers', 'file_delete_failed');
            }
        } else {
            $this->handleOperationError($isApi, 'server', 'delete', 'servers');
        }
    });
}

        public function models()
{
    $this->handleRequest(function($isApi) {
        $modelsResponse = openai_models();
        
        $data = [
            'models' => $modelsResponse
        ];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('servers/models', $data);
        }
    });
}

        public function add_model()
{
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Use sanitizeAndValidateData to handle all POST sanitization and validation
            $data = $this->sanitizeAndValidateData($_POST, [
                'openai_model' => ['required' => true],
                'openai_model_type' => ['required' => true],
                'openai_model_usage_type' => ['required' => true],
                'openai_model_description' => ['required' => false, 'sanitize' => 'ignore_tags'],
                'openai_model_tokens' => ['required' => true]
            ], $isApi, 'servers/add_model');

            if ($data === false) {
                return; // If data has errors, they are handled by handleValidationError.
            }

            // Check for existing model
            if (openai_model_by_model($data['openai_model'])) {
                $this->handleOperationError($isApi, 'models', 'add_model', 'servers/add_model', 'model_already_exists');
                return;
            }

            // Set model status
            $data['openai_model_status_id'] = 1; // Default status

            // Save model if validation passes
            if ($id = $this->openaiModel->addModel($data)) {
                $this->handleSuccess($isApi, 'models', $id, 'servers/show_model/' . $id, 'model_added');
            } else {
                $this->handleOperationError($isApi, 'models', 'add_model', 'servers/add_model', 'adding_model_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, null, 'servers/add_model', ['model' => null]);
        }
    });
}

        
        public function edit_model($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $model = openai_model_by_id($id);
        if (empty($model)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Use sanitizeAndValidateData to handle all POST sanitization and validation
            $data = $this->sanitizeAndValidateData($_POST, [
                'openai_model' => ['required' => true],
                'openai_model_type' => ['required' => true],
                'openai_model_usage_type' => ['required' => true],
                'openai_model_description' => ['required' => false, 'sanitize' => 'ignore_tags'],
                'openai_model_tokens' => ['required' => true]
            ], $isApi, 'servers/edit_model');

            if ($data === false) {
                return; // If data has errors, they are handled by handleValidationError.
            }

            // Prepare data for update
            $data['openai_model_id'] = $id;
            $data['openai_model_usage_type'] = json_encode($_POST['openai_model_usage_type'] ?? NULL);
            
            // Update model if validation passes
            if ($this->openaiModel->updateModel($data)) {
                $this->handleSuccess($isApi, 'models', $id, 'servers/show_model/' . $id, 'model_updated');
            } else {
                $this->handleOperationError($isApi, 'models', 'edit_model', 'servers/edit_model', 'model_update_failed');
            }
        } else {
            // Prepare data for view if not a POST request
            $data = ['model' => $model];
            $this->view('servers/edit_model', $data);
        }
    });
}

public function show_model($id = NULL)
{
	$this->checkSuperAdmin();
	
    $this->handleRequest(function($isApi) use ($id) {
    	
        $model = openai_model_by_id($id);
        if (empty($model)) {
            return $this->handleNotFound($isApi);
        }

        $data = [
            'model' => $model
        ];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('servers/show_model', $data);
        }
    });
}

        
        public function delete_model($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $model = openai_model_by_id($id);
        if (empty($model)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $_GET = sanitize_get();

            if ($this->openaiModel->deleteOpenAiModel($id)) {
                $this->handleSuccess($isApi, 'models', $id, 'servers/models', 'model_deleted');
            } else {
                $this->handleOperationError($isApi, 'models', 'delete_model', 'servers/show_model/' . $id, 'model_delete_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, null, 'servers/models');
        }
    });
}
        
        
    }
