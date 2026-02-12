<?php
class Addons extends Controller {
public function __construct(){
	$this->checkLoggedIn();
    $this->checkSuperAdmin();
	require APPROOT.'/views/inc/load_models.php';
}

public function index(){
	$data = [
		'addons' => addons()
	];
	$this->view('addons/index', $data);
}

public function add()
{
    $this->handleRequest(function($isApi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle file upload
            $zipfileName = trim($_FILES['zipfile']['name']);
            $fileText = str_replace('.zip', '.txt', $zipfileName);
            $addonName = str_replace('.txt', '', $fileText);

            if (!addon_by_name($addonName)) {
                $zipfilePath = APPROOT . UPDATES_FOLDER . $zipfileName;

                if (move_uploaded_file($_FILES['zipfile']['tmp_name'], $zipfilePath)) {
                    $zip = new ZipArchive;
                    $res = $zip->open($zipfilePath);
                    
                    if ($res === TRUE) {
                        if ($zip->locateName('app/uploads/updates/' . $fileText)) {
                            $zip->extractTo(SYSTEMROOT);
                            $zip->close();

                            if ($file = fopen(APPROOT . UPDATES_FOLDER . $fileText, 'r')) {
                                while (!feof($file)) {
                                    $line = fgets($file);
                                    $exp = explode('|', $line);
                                    list($addon_name, $addon_description, $is_premium, $addon_uninstall_rules) = $exp;

                                    $data = [
                                        'addon_name' => $addon_name,
                                        'addon_description' => $addon_description,
                                        'is_premium' => $is_premium,
                                        'addon_uninstall_rules' => $addon_uninstall_rules
                                    ];
                                    $this->addonModel->addAddon($data);
                                }
                                fclose($file);
                            }
                            addActivityLog('user', user_id(), 'addon_uploaded');
                            $this->handleSuccess($isApi, 'addon', null, 'addons', 'addon_uploaded');
                        } else {
                            $this->handleOperationError($isApi, 'addon', 'upload', 'addons', 'addon_upload_failed');
                        }
                    } else {
                        $this->handleOperationError($isApi, 'addon', 'upload', 'addons', 'invalid_addon_file');
                    }
                } else {
                    $this->handleOperationError($isApi, 'addon', 'upload', 'addons', 'file_upload_failed');
                }
            } else {
                $this->handleOperationError($isApi, 'addon', 'already_installed', 'addons', 'addon_already_installed');
            }
        }else{
			$this->handleInvalidMethod($isApi, true, 'addons');
		}
    });
}


public function activate($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $addon = addon($id);
        if (empty($addon)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $data = [
                'addon_id' => $id,
                'addon_status_id' => 1
            ];
            
            if ($this->addonModel->updateAddonStatus($data)) {
                $this->handleSuccess($isApi, 'addon', $id, 'addons', 'addon_activated');
            } else {
                $this->handleOperationError($isApi, 'addon', 'activate', 'addons', 'addon_activation_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'addons');
        }
    });
}

public function deactivate($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $addon = addon($id);
        if (empty($addon)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $data = [
                'addon_id' => $id,
                'addon_status_id' => 0
            ];
            
            if ($this->addonModel->updateAddonStatus($data)) {
                $this->handleSuccess($isApi, 'addon', $id, 'addons', 'addon_deactivated');
            } else {
                $this->handleOperationError($isApi, 'addon', 'deactivate', 'addons', 'addon_deactivation_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'addons');
        }
    });
}

public function uninstall($id = NULL)
{
    $this->handleRequest(function($isApi) use ($id) {
        $addon = addon($id);
        if (empty($addon)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            foreach (json_decode($addon->addon_uninstall_rules)->folders as $row) {
                $out = str_replace(['APPROOT', 'SYSTEMROOT'], [APPROOT, SYSTEMROOT], $row);
                if (is_dir($out)) {
                    foreach (glob($out . '/*') as $file) {
                        unlink($file);
                    }
                    rmdir($out);
                } else {
                    unlink($out);
                }
            }

            if ($this->addonModel->deleteAddon($id)) {
                addActivityLog('addon', $id, 'addon_uninstalled');
                $this->handleSuccess($isApi, 'addon', $id, 'addons', 'addon_uninstalled');
            } else {
                $this->handleOperationError($isApi, 'addon', 'uninstall', 'addons', 'addon_uninstallation_failed');
            }
        } else {
            $this->handleInvalidMethod($isApi, true, 'addons');
        }
    });
}

public function settings($id = NULL)
{
        $addon = addon($id);
        if (empty($addon)) {
            redirect(404);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        	$insert = false;
            foreach ($_POST as $keys => $options) {
                $data = [
                    'option_name' => $keys,
                    'option_value' => $options
                ];
                if (!empty($this->settingModel->getOptions($keys))) {
                    $insert = $this->settingModel->updateOptions($data);
                }
            }
                if ($insert) {
	                $datay = [
						'instagram_webhook_listener' => cleanString($_POST['instagram_webhook_listener']),
						'instagram_webhook_verify_token' => cleanString($_POST['instagram_webhook_verify_token']),
						'instagram_api_version' => cleanString($_POST['instagram_api_version']),
						'user_id' => user_id()
					];
					$this->userModel->updateInstagramWebhooks($datay);
                	
                    addActivityLog('user', user_id(), 'addon_settings_updated');
                    flash('user_message', 'settings', 'addon_settings_updated');
                } else {
                    flash('user_message', 'settings', 'addon_settings_update_failed', 'danger');
                }
                redirect('addons/settings/'.$id);
                die();
            }
            $data = [
                'addon' => $addon,
                'user' => user(user_id())
            ];
            $this->view('addons/settings', $data);
            
}








}
