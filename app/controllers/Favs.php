<?php
    
    
    class Favs extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            $this->handleRequest(function($isApi) {
                $favs = favs(user_id());
                $data = ['favs' => $favs];
    
                if ($isApi) {
                    $this->jsonResponse($data);
                } else {
                    $this->view('favs/index', $data);
                }
            });
        }

        public function add()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Use sanitizeAndValidateData to handle all POST sanitization and validation
                $data = $this->sanitizeAndValidateData($_POST, [
                    'chat_assistant_id' => ['required' => true]
                ], $isApi, 'assistants/grid');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['fav_added_by'] = user_id();

                // Save faq if validation passes
                if ($id = $this->favModel->addFav(($data)) {
                    $this->handleSuccess($isApi, 'fav', $id, referrer_without_urlroot(referrer()), 'chat_assistant_added_to_favourites');
                } else {
                    $this->handleOperationError($isApi, 'fav', 'add', referrer_without_urlroot(referrer()), 'adding_chat_assistant_to_favourites_failed');
                }
            } else {
                $this->handleInvalidMethod($isApi, referrer_without_urlroot(referrer()));
            }
        });
    }

       
        public function remove($id)
        {
            $this->handleRequest(function($isApi) use ($id) {
                $fav = fav($id);
    
                if (empty($fav) || $fav->fav_added_by != user_id()) {
                    return $this->handleNotFound($isApi);
                }
    
                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    if ($this->favModel->deleteFav($id)) {
                        return $this->handleSuccess($isApi, 'fav', $id, referrer_without_urlroot(referrer()), 'chat_assistant_removed_from_favourites');
                    } else {
                        $this->handleOperationError($isApi, 'fav', 'delete', referrer_without_urlroot(referrer()), 'removing_chat_assistant_from_favourites_failed');
                    }
                } else {
                    $this->handleInvalidMethod($isApi, referrer_without_urlroot(referrer()));
                }
            });
        }
        
        
    }
