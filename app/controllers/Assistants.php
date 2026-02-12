<?php

class Assistants extends Controller
{
    public function __construct()
    {
        $this->checkLoggedIn(); // Ensure user is logged in
        require APPROOT . '/views/inc/load_models.php';
    }

    public function index()
    {
        $this->handleRequest(function($isApi) {
            $data = [
                'assistants' => chat_assistants(1)
            ];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('assistants/grid', $data);
            }
        });
    }

    public function my_assistants()
    {
        $this->handleRequest(function($isApi) {
            $data = [
                'assistants' => chat_assistants(user_id())
            ];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('assistants/grid', $data);
            }
        });
    }
    
    public function search_assistant()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $query = trim($_POST['query']);
                $data = [
                    'assistants' => $this->assistantModel->searchChatAssistants($query)
                ];

                if ($isApi) {
                    $this->jsonResponse($data);
                } else {
	                if ($data['assistants']) {
	                    foreach ($data['assistants'] as $assistant) {
	                        $attributes = assistant_attributes($assistant->chat_assistant_id, user_id());
	                        echo '<a href="' . URLROOT . '/assistants/show/' . $assistant->chat_assistant_id . '" class="list-group-item list-group-item-action border-' . $attributes->border . ' mb-3 assistant-box">' . $assistant->chat_assistant_name . '<p class="text-muted">' . $assistant->chat_assistant_profession . '</p></a>';
	                    }
	                } else {
	                    echo '<p class="list-group-item border-1">' . no_records('chat_assistants') . '</p>';
	                }
                }
            } else {
                $this->handleInvalidMethod($isApi, null, 'assistants');
            }
        });
    }

    public function chat_assistant($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $assistant = chat_assistant($id);
            if (empty($assistant) || ($assistant->chat_assistant_added_by != 1 && $assistant->chat_assistant_added_by != user_id())) {
                return $this->handleNotFound($isApi);
            }

            $data = ['assistant' => $assistant];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                redirect('chats/assistant/' . $id);
            }
        });
    }

    public function add()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'chat_assistant_name' => ['required' => true],
                    'chat_assistant_profession' => ['required' => true],
                    'chat_assistant_prompt' => ['required' => true],
                    'chat_assistant_status_id' => ['required' => false]
                ], $isApi, 'assistants/add');

                if ($data === false) {
                    return;
                }

                // Handle file upload for chat_assistant_logo
                $data['chat_assistant_logo'] = $this->handleFileUpload('chat_assistant_logo', 'media', APPROOT . MEDIA_FOLDER, true);

                // Save assistant if validation passes
                if ($id = $this->assistantModel->addChatAssistant($data)) {
                    $this->handleSuccess($isApi, 'assistant', $id, 'assistants/show/' . $id, 'assistant_added');
                } else {
                    $this->handleOperationError($isApi, 'assistant', 'add', 'assistants/add');
                }
            } else {
                $this->handleInvalidMethod($isApi, null, 'assistants/add');
            }
        });
    }

    public function edit($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $assistant = chat_assistant($id);
            if (empty($assistant) || ($assistant->chat_assistant_added_by != user_id() && !isSuperAdmin())) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'chat_assistant_name' => ['required' => true],
                    'chat_assistant_profession' => ['required' => true],
                    'chat_assistant_prompt' => ['required' => true],
                    'chat_assistant_status_id' => ['required' => false]
                ], $isApi, 'assistants/edit');

                if ($data === false) {
                    return;
                }

                $data['chat_assistant_id'] = $id;

                if ($this->assistantModel->updateChatAssistant($data)) {
                    $this->handleSuccess($isApi, 'assistant', $id, 'assistants/show/' . $id, 'assistant_updated');
                } else {
                    $this->handleOperationError($isApi, 'assistant', 'update', 'assistants/edit/' . $id);
                }
            } else {
                $this->view('assistants/edit', ['assistant' => $assistant]);
            }
        });
    }

    public function show($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $assistant = chat_assistant($id);
            if (empty($assistant) || ($assistant->chat_assistant_added_by != 1 && $assistant->chat_assistant_added_by != user_id())) {
                return $this->handleNotFound($isApi);
            }

            $data = ['assistant' => $assistant];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('assistants/show', $data);
            }
        });
    }

    public function activate($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $assistant = chat_assistant($id);
            if (empty($assistant) || ($assistant->chat_assistant_added_by != user_id() && !isSuperAdmin())) {
                return $this->handleNotFound($isApi);
            }

            if ($id == 1) {
                $this->handleOperationError($isApi, 'assistant', 'activate', 'assistants/show/' . $id);
            } else {
                $data = ['chat_assistant_status_id' => 1, 'chat_assistant_id' => $id];
                if ($this->assistantModel->updateChatAssistantStatus($data)) {
                    $this->handleSuccess($isApi, 'assistant', $id, 'assistants/show/' . $id, 'assistant_activated');
                } else {
                    $this->handleOperationError($isApi, 'assistant', 'activate', 'assistants/show/' . $id);
                }
            }
        });
    }

    public function deactivate($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $assistant = chat_assistant($id);
            if (empty($assistant) || ($assistant->chat_assistant_added_by != user_id() && !isSuperAdmin())) {
                return $this->handleNotFound($isApi);
            }

            if ($id == 1) {
                $this->handleOperationError($isApi, 'assistant', 'deactivate', 'assistants/show/' . $id);
            } else {
                $data = ['chat_assistant_status_id' => 3, 'chat_assistant_id' => $id];
                if ($this->assistantModel->updateChatAssistantStatus($data)) {
                    $this->handleSuccess($isApi, 'assistant', $id, 'assistants/show/' . $id, 'assistant_deactivated');
                } else {
                    $this->handleOperationError($isApi, 'assistant', 'deactivate', 'assistants/show/' . $id);
                }
            }
        });
    }

    public function delete($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $assistant = chat_assistant($id);
            if (empty($assistant) || ($assistant->chat_assistant_added_by != user_id() && !isSuperAdmin())) {
                return $this->handleNotFound($isApi);
            }

            if ($assistant->chat_assistant_added_by == 1) {
                $this->handleOperationError($isApi, 'assistant', 'delete', 'assistants/show/' . $id, 'inbuilt_chat_assistant_cannot_be_deleted');
            } elseif ($this->assistantModel->deleteChatAssistant($id)) {
                $this->handleSuccess($isApi, 'assistant', $id, 'assistants', 'assistant_deleted');
            } else {
                $this->handleOperationError($isApi, 'assistant', 'delete', 'assistants/show/' . $id);
            }
        });
    }
}
