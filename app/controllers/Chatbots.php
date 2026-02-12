<?php
    
    
    class Chatbots extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index(){
        
        }
        
        public function chatbot_options()
{
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = sanitize_post();
            
            if (!isset($_POST['chatbot_option'])) {
                $this->handleOperationError($isApi, 'chatbots', 'chatbot_options', 'chatbots/chatbot_options', 'chatbot_option_required');
            }
            
            $dataW = isset($_POST['widget_id']) ? ['widget_id' => $_POST['widget_id']] : [];

            switch ($_POST['chatbot_option']) {
                case 'chat_assistants':
                    $data = [
                        'chat_assistants' => chat_assistants(1),
                        'my_assistants' => chat_assistants(user_id()),
                        'fav' => false,
                        'new_widget' => $_POST['new_widget'] ?? null
                    ];
                    $view = isset($_POST['source']) ? 'chatbots/chat_assistants_widget' : 'chatbots/chat_assistants';
                    break;

                case 'favourite_chat_assistants':
                    $data = [
                        'chat_assistants' => selected_chat_assistants(favs_array(user_id()), 1),
                        'my_assistants' => selected_chat_assistants(favs_array(user_id()), user_id()),
                        'fav' => true,
                        'new_widget' => $_POST['new_widget'] ?? null
                    ];
                    $view = isset($_POST['source']) ? 'chatbots/chat_assistants_widget' : 'chatbots/chat_assistants';
                    break;

                case 'trained_model':
                    $data = [
                        'finetune_files' => finetune_files(user_id()),
                        'new_widget' => $_POST['new_widget'] ?? null
                    ];
                    $view = 'chatbots/trained_model';
                    break;

                case 'chat_files':
                    $data = [
                        'chat_files' => chat_files(user_id()),
                        'new_widget' => $_POST['new_widget'] ?? null
                    ];
                    $view = 'chatbots/chat_files';
                    break;

                case 'chat_links':
                    $data = [
                        'chat_links' => chat_links(user_id()),
                        'new_widget' => $_POST['new_widget'] ?? null
                    ];
                    $view = 'chatbots/chat_links';
                    break;

                case 'chat_sitemaps':
                    $data = [
                        'chat_sitemaps' => chat_sitemaps(user_id()),
                        'new_widget' => $_POST['new_widget'] ?? null
                    ];
                    $view = 'chatbots/chat_sitemaps';
                    break;

                default:
                    return; // Handle unexpected options as needed.
            }
				if ($isApi) {
	                $this->jsonResponse(array_merge($data, $dataW));
	            }else{
					$this->view($view, array_merge($data, $dataW));
				}
        }
    });
}

        
        
        public function chats()
        {
        	$this->handleRequest(function($isApi) {
	            $chats = chats(user_id());
	            $data = ['chats' => $chats];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('chatbots/chats', $data);
	            }
	        });
        }
        
        public function chat($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $chat = chat($id);
        if (empty($chat)) {
            return $this->handleNotFound($isApi);
        }
        
        $this->checkOwner(user_id(), $chat->chat_added_by);

        $data = [
            'chat_messages' => chat_messages($id)
        ];
        if ($isApi) {
            $this->jsonResponse($data);
        } else {
        	$this->view('chatbots/chat', $data);
		}
    });
}

    public function delete($id = null)
    {
        $this->handleRequest(function($isApi) use ($id) {
             $chat = chat($id);
        if (empty($chat)) {
            return $this->handleNotFound($isApi);
        }
        
        $this->checkOwner(user_id(), $chat->chat_added_by);

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                if ($this->chatModel->deleteChat($id)) {
                    $this->chatModel->deleteChatMessages($id);
                    return $this->handleSuccess($isApi, 'chat', $id, 'chatbots/chats', 'chat_deleted');
                } else {
                    $this->handleOperationError($isApi, 'chat', 'delete', 'chatbots/chats');
                }
            } else {
                $this->handleInvalidMethod($isApi, 'chatbots/chats');
            }
        });
    }

        
        
    }