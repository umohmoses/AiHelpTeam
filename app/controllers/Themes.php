<?php
    
    
    class Themes extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            $this->checkSuperAdmin();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
        	$this->handleRequest(function($isApi) {
	            $themes = themes();
	            $data = ['themes' => $themes];

	            if ($isApi) {
	                $this->jsonResponse($data);
	            } else {
	                $this->view('themes/index', $data);
	            }
	        });
        }
        
        public function status($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $theme = theme($id);
            if (empty($theme)) {
                return $this->handleNotFound($isApi);
            }

            $data = [
                'option_name' => 'active_theme',
                'option_value' => $theme->theme
            ];

            // Attempt to update the theme options
            if ($this->settingModel->updateOptions($data)) {
                addActivityLog('theme', $id, 'theme_activated');
                $this->handleSuccess($isApi, 'theme', $id, 'themes', 'theme_activated');
            } else {
                $this->handleOperationError($isApi, 'themes', 'activate', 'themes', 'theme_activation_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'themes');
        }
    });
}
        
        
    }















