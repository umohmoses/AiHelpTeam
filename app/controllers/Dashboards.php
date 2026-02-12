<?php
    
    
    class Dashboards extends Controller
    {
        
        public function __construct()
        {
            $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
{
    $this->handleRequest(function($isApi) {
        $view = isSuperAdmin() ? 'dashboards/sindex' : 'dashboards/index';
        $data = [];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view($view, $data);
        }
    });
}

        
        
    }