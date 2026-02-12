<?php
    
    
    class Visits extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
{
    $this->handleRequest(function($isApi) {
        $visits = visits(user_id());
        $data = ['visits' => $visits];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('visits/index', $data);
        }
    });
}

        public function show($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $visit = visit($id);
        
        if (empty($visit) || $visit->visit_added_by != user_id()) {
            return $this->handleNotFound($isApi);
        }
        
        $data = [
            'visit' => $visit
        ];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('visits/show', $data);
        }
    });
}

        
        public function chats($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $visit = visit($id);
        
        if (empty($visit) || $visit->visit_added_by != user_id()) {
            return $this->handleNotFound($isApi);
        }
        
        $data = [
            'chats' => visit_chats($id)
        ];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('visits/chats', $data);
        }
    });
}

        
        public function timelines($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $visit = visit($id);
        
        if (empty($visit) || $visit->visit_added_by != user_id()) {
            return $this->handleNotFound($isApi);
        }
        
        $data = [
            'visit_timelines' => visit_timelines($id)
        ];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('visits/timelines', $data);
        }
    });
}

        
        
    }