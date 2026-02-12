<?php
    
    
    class Links extends Controller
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
	            $data = ['chat_links' => chat_links(user_id())];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('links/index', $data);
	            }
	        });
        }
        
        public function submit()
{
    $this->handleRequest(function($isApi) {
    	
		$this->hasReachedMax('chat_links');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = sanitize_post();
            $url = cleanString($_POST['chat_link']);

            if (!validate_url($url)) {
                $data['input_error'] = "invalid_url";
            } elseif (chat_link_exists($url, user_id())) {
                $data['input_error'] = 'chat_link_already_exists';
            }

            if (empty($data['input_error'])) {
                $content = @file_get_contents($url);
                if ($content !== false) {
                    $file_name = time() . uid(5) . '.txt';
                    $file_path = APPROOT . DIRECTORY_SEPARATOR . MEDIA_FOLDER . DIRECTORY_SEPARATOR . $file_name;

                    if (file_put_contents($file_path, $content) !== false) {
                        $data = [
                            'chat_file' => $file_name,
                            'chat_file_size' => filesize($file_path),
                            'chat_link' => $url
                        ];

                        if ($id = $this->chatfileModel->addChatFile($data)) {
                            $this->updateUserChatLimits($id);
                            $this->handleSuccess($isApi, 'file', $id, 'links', 'link_submitted');
                        } else {
                            $this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'links', 'submitting_link_failed');
                        }
                    } else {
                        $this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'links', 'submitting_link_failed');
                    }
                } else {
                    $this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'links', 'submitting_link_failed');
                }
            } else {
                $this->handleOperationError($isApi, 'file', 'uploaded_for_chat', 'links', 'uploading_file_for_chatting_failed');
            }
        }else{
			$this->handleInvalidMethod($isApi, 'links');
		}
    });
}

private function updateUserChatLimits($chat_file_id)
{
    $userId = user_id();
    $user = user($userId);
    
    $dataw = [
        'user_id' => $userId,
        'user_remaining_words' => (int)$user->user_remaining_words,
        'user_remaining_chat_assistants' => (int)$user->user_remaining_chat_assistants,
        'user_remaining_trained_models' => (int)$user->user_remaining_trained_models,
        'user_remaining_chat_files' => (int)$user->user_remaining_chat_files,
        'user_remaining_chat_links' => ($user->user_remaining_chat_links > 0) ? (int)$user->user_remaining_chat_links - 1 : -1,
        'user_remaining_chat_sitemaps' => (int)$user->user_remaining_chat_sitemaps
    ];
    
    $dataz = [
        'user_id' => $userId,
        'type' => 'chat_links',
        'transaction_type' => 'out',
        'package_id' => NULL,
        'openai_template_id' => NULL,
        'old' => ($dataw['user_remaining_chat_links'] === -1) ? -1 : $dataw['user_remaining_chat_links'] + 1,
        'current' => $dataw['user_remaining_chat_links'],
        'user_package_history_comment' => 'Chat Link: ' . $chat_file_id,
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

        $this->hasReachedMax('chat_links');

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (empty($data['input_error'])) {
                if (is_null($chat_file->chat_file_output_id)) {
                    $response = ai_upload_assistant_file(URLROOT . '/app' . MEDIA_FOLDER . $chat_file->chat_file);
                    
                    if (!empty($response) && $response['status'] === 'error') {
                        $data['input_error'] = $response['message'];
                    }
                } else {
                    $data['input_error'] = "link_already_uploaded";
                }

                if (empty($data['input_error'])) {
                    $datax = [
                        'chat_file_id' => $id,
                        'chat_file_output_id' => $response['file_id'],
                        'chat_file_output_filename' => $response['filename'],
                        'chat_file_output_size' => $response['bytes'],
                        'chat_file_output_status' => $response['file_status']
                    ];

                    if ($this->chatfileModel->updateChatFileOutput($datax)) {
                        addActivityLog('link', $id, 'link_uploaded_for_chatting');
                        $this->handleSuccess($isApi, 'link', $id, 'links/show/' . $id, 'link_uploaded_for_chatting');
                    } else {
                        $this->handleOperationError($isApi, 'link', 'uploaded_for_chat', 'links/show/' . $id, 'uploading_link_for_chatting_failed');
                    }
                } else {
                    $this->handleOperationError($isApi, 'link', 'uploaded_for_chat', 'links/show/' . $id, $data['input_error']);
                }
            } else {
                $this->handleOperationError($isApi, 'link', 'uploaded_for_chat', 'links/show/' . $id, $data['input_error']);
            }
        } else {
            $this->handleInvalidMethod($isApi, 'links');
        }
    });
}
        
        public function show($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
		        $chat_link = chat_file($id);
		        
		        if (empty($chat_link)) {
		            return $this->handleNotFound($isApi);
		        }

		        $this->checkOwner(user_id(), $chat_link->chat_file_added_by);
	            
	            $data = [
	                'chat_link' => $chat_link
	            ];
	            
	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('links/show', $data);
	            }
	        });
        }
        
        public function chat_link($id = NULL)
        {
            $chat_link = chat_file($id);
            if (empty($chat_link) || $chat_link->chat_file_added_by != user_id()) {
                redirect(404);
                die();
            }
            redirect('chats/link/' . $id);
            die();
        }
        
        public function delete($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $chat_link = chat_file($id);

        if (empty($chat_link) || $chat_link->chat_file_added_by != user_id()) {
            redirect(404);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $_GET = sanitize_get();

            if ($this->chatfileModel->deleteChatFile($id)) {
                unlinkUploads('media', $chat_link->chat_file);
                
                if (!empty($chat_link->chat_file_output_id)) {
                    ai_delete_file($chat_link->chat_file_output_id);
                }
                $this->handleSuccess($isApi, 'file', $id, 'links', 'link_deleted');
            } else {
                $this->handleOperationError($isApi, 'file', 'delete', 'links', 'link_delete_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, 'links');
        }
    });
}

        
        public function sitemaps()
        {
	        $this->handleRequest(function($isApi) {
	            $data = ['sitemaps' => sitemaps(user_id())];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('links/sitemaps', $data);
	            }
	        });
        }
        public function add_sitemap()
{
    $this->handleRequest(function($isApi) {
    	
        $this->hasReachedMax('chat_sitemaps');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = sanitize_post();
            $url = cleanString($_POST['chat_link']);
            
            var_dump(($url));
            var_dump(validate_xml_sitemap($url));

            if (!validate_url($url)) {
                $data['input_error'] = "invalid_url";
            } elseif (!validate_xml_sitemap($url)) {
                $data['input_error'] = "invalid_sitemap_url";
            } elseif (chat_link_exists($url, user_id())) {
                $data['input_error'] = 'chat_sitemap_already_exists';
            }

            if (empty($data['input_error'])) {
                $data = [
                    'chat_file' => $url,
                    'chat_file_size' => NULL,
                    'chat_link' => $url,
                    'is_sitemap' => 1
                ];

                if ($chat_file_id = $this->chatfileModel->addChatFile($data)) {
                    foreach (sitemap_urls($url) as $link) {
                        $content = @file_get_contents($link->loc);
                        if ($content !== false) {
                            $file_name = time() . uid(5) . '.txt';
                            $file_path = APPROOT . DIRECTORY_SEPARATOR . MEDIA_FOLDER . DIRECTORY_SEPARATOR . $file_name;
                            file_put_contents($file_path, $content);
                            
                            $dataX = [
                                'chat_file_id' => $chat_file_id,
                                'chat_sitemap_link' => $link->loc,
                                'chat_sitemap_file_name' => $file_name,
                                'chat_sitemap_link_size' => filesize($file_path)
                            ];
                            $this->chatfileModel->addChatSitemapLink($dataX);
                        } else {
                            $data['input_error'] = "link_content_could_not_be_read";
                        }
                    }
                    $this->updateUserSubscription();
                	//$this->handleSuccess($isApi, 'sitemap', $chat_file_id, 'links/sitemaps', 'sitemap_submitted');
                } else {
                	//$this->handleOperationError($isApi, 'file', 'add_sitemap', 'links/sitemaps', 'submitting_sitemap_failed');
                }
            } else {
                //$this->handleOperationError($isApi, 'file', 'add_sitemap', 'links/sitemaps', $data['input_error']);
            }
        } else {
            //$this->handleInvalidMethod($isApi, 'links/sitemaps');
        }
    });
}

private function updateUserSubscription()
{
    $userId = user_id();
    $dataw = [
        'user_id' => $userId,
        'user_remaining_words' => (int)user($userId)->user_remaining_words,
        'user_remaining_chat_assistants' => (int)user($userId)->user_remaining_chat_assistants,
        'user_remaining_trained_models' => (int)user($userId)->user_remaining_trained_models,
        'user_remaining_chat_files' => (int)user($userId)->user_remaining_chat_files,
        'user_remaining_chat_links' => (int)user($userId)->user_remaining_chat_links,
        'user_remaining_chat_sitemaps' => (user($userId)->user_remaining_chat_sitemaps > 0) ? (int)user($userId)->user_remaining_chat_sitemaps - 1 : -1
    ];

    $dataz = [
        'user_id' => $userId,
        'type' => 'chat_sitemaps',
        'transaction_type' => 'out',
        'package_id' => NULL,
        'openai_template_id' => NULL,
        'old' => ($dataw['user_remaining_chat_sitemaps'] == -1) ? -1 : $dataw['user_remaining_chat_sitemaps'] + 1,
        'current' => $dataw['user_remaining_chat_sitemaps'],
        'user_package_history_comment' => 'Chat Sitemap: ' . $chat_file_id,
        'user_package_history_added_by' => $userId
    ];

    $this->userModel->addUserPackageHistory($dataz);
    $this->userModel->editUserRemaining($dataw);
}
        
        
        public function upload_sitemap()
{
    $this->handleRequest(function($isApi) {
        $subscription = has_valid_subscription(user_id());
        $result = ["chat_file_id" => false, "chat_file" => false, "status" => false];
        
        $this->hasReachedMax('chat_sitemaps');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		    if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
		        if ($_FILES['file']['type'] === 'text/xml') {
		            $tempFilePath = $_FILES['file']['tmp_name'];

		            if (validate_xml_sitemap($tempFilePath)) {
		                $this->processValidSitemap($result, $tempFilePath);
		            } else {
		                $result['message'] = label('xml_sitemap_is_not_valid');
		            }
		        } else {
		            $result['message'] = label('only_xml_files_are_allowed');
		        }
		    } else {
		        $result['message'] = label('error_uploading_file');
		    }
        } else {
            $result['message'] = label('invalid_request_method');
        }

        echo json_encode($result);
    });
}
protected function processValidSitemap($result, $tempFilePath)
{
    $target_dir = APPROOT . MEDIA_FOLDER;
    $fileName = fileExists($target_dir, trim($_FILES['file']['name']));

    if (move_uploaded_file($tempFilePath, $target_dir . $fileName)) {
        $data = [
            'chat_file' => $fileName,
            'chat_file_size' => filesize($target_dir . $fileName),
            'chat_link' => $fileName,
            'is_sitemap' => 1
        ];

        if ($chat_file_id = $this->chatfileModel->addChatFile($data)) {
            $this->handleSitemapLinks($chat_file_id, $fileName, $result);
        } else {
            $result['message'] = label('submitting_sitemap_failed');
        }
    } else {
        $result['message'] = label('failed_to_upload');
    }
}
protected function handleSitemapLinks($chat_file_id, $fileName, $result)
{
    foreach (sitemap_urls(URLROOT . '/app/uploads/media/' . $fileName) as $link) {
        $content = @file_get_contents($link->loc);
        
        if ($content !== false) {
            $file_name = time() . uid(5) . '.txt';
            $file_path = APPROOT . DIRECTORY_SEPARATOR . MEDIA_FOLDER . DIRECTORY_SEPARATOR . $file_name;
            file_put_contents($file_path, $content);
            
            $dataX = [
                'chat_file_id' => $chat_file_id,
                'chat_sitemap_link' => $link->loc,
                'chat_sitemap_file_name' => $file_name,
                'chat_sitemap_link_size' => filesize($file_path)
            ];
            $this->chatfileModel->addChatSitemapLink($dataX);
        } else {
            $result['message'] = label('link_content_could_not_be_read');
        }
    }

    addActivityLog('sitemap', $chat_file_id, 'sitemap_submitted');
    $result['chat_file_id'] = $chat_file_id;
    $result['chat_file'] = URLROOT . '/app' . MEDIA_FOLDER . $file_name;
    $result['status'] = true;
    $result['message'] = label('sitemap_submitted');
}

        
        public function sitemap($id = NULL)
        {
	        $this->handleRequest(function($isApi) use ($id) {
	            $chat_link = chat_file($id);
		        
		        if (empty($chat_link)) {
		            return $this->handleNotFound($isApi);
		        }

		        $this->checkOwner(user_id(), $chat_link->chat_file_added_by);

	            $data = ['chat_link' => $chat_link];
	            
	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('links/sitemap', $data);
	            }
	        });
        }
        
        
        public function upload_sitemap_for_chat($chat_file_id = NULL)
{
    $this->handleRequest(function($isApi) use ($chat_file_id) {
        $chat_link = chat_file($chat_file_id);
        
        if (empty($chat_link)) {
            return $this->handleNotFound($isApi);
        }

		$this->checkOwner(user_id(), $chat_link->chat_file_added_by);
		
		$this->hasReachedMax('chat_sitemaps');

        if (empty($_POST['chat_sitemap_link'])) {
	        $data['input_error'] = 'select_links_to_upload_for_chat';
	    }
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processSitemapUpload($data, $chat_file_id, $chat_link);
        }

        redirect('links/sitemap/' . $chat_file_id);
        die();
    });
}

private function processSitemapUpload(&$data, $chat_file_id, $chat_link)
{
    if (empty($data['input_error'])) {
        $files = [];

        foreach ($_POST['chat_sitemap_link'] as $chat_sitemap_link) {
            $this->updateSitemapLink($chat_sitemap_link);
            $files['{Website page starts here. Quote source link as : "' . chat_sitemap_link_by_id($chat_sitemap_link)->chat_sitemap_link . '"}'] = chat_sitemap_link_by_id($chat_sitemap_link)->chat_sitemap_file_name;
        }

        $this->cancelUnselectedLinks($chat_file_id);

        if (!empty($chat_link->chat_file_output_id)) {
            unlinkUploads('media', $chat_link->chat_filename);
            ai_delete_file($chat_link->chat_file_output_id);
        }

        $this->uploadMergedFile($data, $files, $chat_file_id);
    } else {
        $this->handleOperationError($isApi, 'sitemap', 'upload_for_chat', 'links/sitemap/'.$chat_file_id, $data['input_error']);
    }
}

private function updateSitemapLink($chat_sitemap_link)
{
    $datax = [
        'chat_sitemap_link_id' => $chat_sitemap_link,
        'chat_sitemap_link_output_id' => now(),
        'chat_sitemap_link_output_status' => 'processed'
    ];
    $this->chatfileModel->updateChatSitemapLinkOutput($datax);
}

private function cancelUnselectedLinks($chat_file_id)
{
    foreach (sitemap_links($chat_file_id) as $link) {
        if (!in_array($link->chat_sitemap_link_id, $_POST['chat_sitemap_link']) && !empty($link->chat_sitemap_link_output_id)) {
            $this->chatfileModel->cancelChatSitemapLink($link->chat_sitemap_link_id);
        }
    }
}

private function uploadMergedFile(&$data, $files, $chat_file_id)
{
    if ($merged_file = merge_files($files)) {
        $response = ai_upload_assistant_file(URLROOT . '/app' . MEDIA_FOLDER . $merged_file);
        
        if (!empty($response) && $response['status'] === 'error') {
            $data['input_error'] = $response['message'];
        }

        $this->updateChatFileOutput($data, $chat_file_id, $merged_file, $response);
    } else {
        $data['input_error'] = 'error_submitting_sitemap';
    }

    if (empty($data['input_error'])) {
        $this->handleSuccess($isApi, 'sitemap', $id, 'links/sitemaps', 'sitemap_submitted');
    } else {
        $this->handleOperationError($isApi, 'sitemap', 'deleting_sitemap', 'links/sitemaps', $data['input_error']);
    }
}

private function updateChatFileOutput(&$data, $chat_file_id, $merged_file, $response)
{
    $datax = [
        'chat_file_id' => $chat_file_id,
        'chat_filename' => $merged_file,
        'chat_file_output_id' => $response['file_id'],
        'chat_file_output_filename' => $response['filename'],
        'chat_file_output_size' => $response['bytes'],
        'chat_file_output_status' => $response['file_status']
    ];
    $this->chatfileModel->updateChatFileOutput($datax);
}

        public function chat_sitemap($id = NULL)
        {
            $chat_link = chat_file($id);
            if (empty($chat_link) || $chat_link->chat_file_added_by != user_id()) {
                redirect(404);
                die();
            }
            redirect('chats/sitemap/' . $id);
            die();
        }
        
        public function delete_sitemap($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $chat_link = chat_file($id);
        
        if (empty($chat_link)) {
            return $this->handleNotFound($isApi);
        }

        $this->checkOwner(user_id(), $chat_link->chat_file_added_by);

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $_GET = sanitize_get();
            
            if ($this->chatfileModel->deleteChatFile($id)) {
                foreach (sitemap_links($id) as $link) {
                    unlinkUploads('media', $link->chat_sitemap_file_name);
                    
                    if (!empty($link->chat_sitemap_link_output_id)) {
                        ai_delete_file($link->chat_sitemap_link_output_id);
                    }
                    
                    $this->chatfileModel->deleteChatSitemapLink($link->chat_sitemap_link_id);
                }
                $this->handleSuccess($isApi, 'sitemap', $id, 'links/sitemaps', 'sitemap_deleted');
            } else {
                $this->handleOperationError($isApi, 'sitemap', 'deleting_sitemap', 'links/sitemaps', 'sitemap_deleting_failed');
            }
        } else {
            $this->handleOperationError($isApi, 'sitemap', 'deleting_sitemap', 'links/sitemaps');
        }
    });
}

        public function cancel_sitemap_link($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $chat_sitemap_link = chat_sitemap_link_by_id($id);

        if (empty($chat_sitemap_link)) {
            return $this->handleNotFound($isApi);
        }

        $chat_link = chat_file($chat_sitemap_link->chat_file_id);
        $this->checkOwner(user_id(), $chat_link->chat_file_added_by);

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $_GET = sanitize_get();

            if ($this->chatfileModel->cancelChatSitemapLink($id)) {
                if (!empty($chat_sitemap_link->chat_sitemap_link_output_id)) {
                    ai_delete_file($chat_sitemap_link->chat_sitemap_link_output_id);
                }
                $this->handleSuccess($isApi, 'sitemap', $id, 'links/sitemap/' . $chat_link->chat_file_id, 'sitemap_link_cancelled');
            } else {
                $this->handleOperationError($isApi, 'sitemap', 'canceling_sitemap_link', 'links/sitemap/' . $chat_link->chat_file_id, 'sitemap_link_cancelling_failed');
            }
        } else {
            $this->handleOperationError($isApi, 'sitemap', 'canceling_sitemap_link', 'links/sitemap/' . $chat_link->chat_file_id);
        }
    });
}

        
        
    }