<?php
    
    
    class Notifications extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
        	$this->handleRequest(function($isApi) {
	            $notifications = notifications();
	            $data = ['notifications' => $notifications];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('notifications/index', $data);
	            }
	        });
        }
        
        
    }
