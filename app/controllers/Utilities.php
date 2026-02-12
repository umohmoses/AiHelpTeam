<?php
    
    
    class Utilities extends Controller
    {
        public function __construct()
        {
            $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            redirect('dashboards');
        }
        
        public function logs()
{
	$this->checkSuperAdmin();
    $this->handleRequest(function($isApi) {
        $data = ['activity_logs' => out_activities()];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('utilities/logs', $data);
        }
    });
}

        public function backup()
{
	$this->checkSuperAdmin();
    $this->handleRequest(function($isApi) {
    	$all_tables = $this->utilityModel->getAllTables();
        $data = [
            'all_tables' => $all_tables
        ];	
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'all_tables' => isset($_POST["table"]) ? $_POST["table"] : $all_tables
            ];

            if ($file_name = $this->utilityModel->backupDatabase($data)) {
                // Trigger file download
                force_download($file_name, $file_name);

                if ($isApi) {
                    $this->jsonResponse(['message' => 'backup_downloaded_successfully']);
                }
            } else {
                $this->handleOperationError($isApi, 'utilities', 'backup', 'utilities/backup', 'backup_failed');
            }
        }else{
			$this->handleInvalidMethod($isApi, null, 'utilities/backup', $data);
		}
    });
}

public function backup_settings()
{
	$this->checkSuperAdmin();
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = sanitize_post();
            $data = [
                'backup_database_automatically' => trim($_POST['backup_database_automatically']),
                'backup_database_automatically_after' => trim($_POST['backup_database_automatically_after']) . ' ' . trim($_POST['backup_database_automatically_after_duration_type']),
                'delete_database_backups_older_than' => trim($_POST['delete_database_backups_older_than'])
            ];

            $insertSuccess = true;
            foreach ($data as $key => $value) {
                $optionData = [
                    'option_name' => $key,
                    'option_value' => $value
                ];
                if (!$this->settingModel->updateOptions($optionData)) {
                    $insertSuccess = false;
                }
            }

            if ($insertSuccess) {
                $this->handleSuccess($isApi, 'settings', null, 'utilities/backup', 'backup_settings_updated');
            } else {
                $this->handleOperationError($isApi, 'settings', 'update', 'utilities/backup', 'backup_settings_update_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'utilities/backup_settings');
        }
    });
}

public function delete_db_backup()
{
	$this->checkSuperAdmin();
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['backup'])) {
            $backupFilePath = APPROOT . DATABASE_FOLDER . $_GET['backup'];

            if (unlink($backupFilePath)) {
                $this->handleSuccess($isApi, 'settings', null, 'utilities/backup', 'database_backup_deleted');
            } else {
                $this->handleOperationError($isApi, 'settings', 'update', 'utilities/backup', 'database_delete_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'utilities/backup');
        }
    });
}

public function download_db_backup()
{
    $this->handleRequest(function($isApi) {
        if (!isSuperAdmin()) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['backup'])) {
            $backupFilePath = APPROOT . DATABASE_FOLDER . $_GET['backup'];

            if (force_download($_GET['backup'], $backupFilePath)) {
                $this->handleSuccess($isApi, 'settings', null, 'utilities/backup', 'database_backup_downloaded');
            } else {
                $this->handleOperationError($isApi, 'settings', 'update', 'utilities/backup', 'database_backup_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'utilities/download_db_backup');
        }
    });
}

        
        public function custom_errors()
{
    $this->handleRequest(function($isApi) {
    	
        $data = ['custom_errors' => view_custom_errors()];

        if ($isApi) {
            $this->jsonResponse($data);
        } else {
            $this->view('utilities/custom_errors', $data);
        }
    });
}

        
    }
