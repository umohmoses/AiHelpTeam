<?php
    
    
    class Cronjobs extends Controller
    {
        public function __construct()
        {
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            if (isset($_GET['option']) && ($_GET['option']) == "run_cronjob") {
                if (strtotime("- " . getOption('backup_database_automatically_after')) > strtotime(getOption('last_database_backup'))) {
                    if (getOption('backup_database_automatically') == '1') {
                        $tables_in_db = 'Tables_in_' . DB_NAME;
                        $all_tables = $this->utilityModel->getAllTables();
                        $data = [
                            'all_tables' => $all_tables
                        ];
                        $tables = array();
                        foreach ($data['all_tables'] as $table) {
                            $tables[] = $table->$tables_in_db;
                        }
                        $data = [
                            'all_tables' => $tables
                        ];
                        $this->utilityModel->backupDatabase($data);
                    }
                    //Last Backup
                    $data = [
                        'option_name' => 'last_database_backup',
                        'option_value' => now()
                    ];
                    $this->settingModel->updateOptions($data);
                }

//Delete backups
                $dir = APPROOT . DATABASE_FOLDER;
                if (is_dir($dir)) {
                    if ($dh = opendir($dir)) {
                        while (($file = readdir($dh)) !== false) {
                            if (($file == '.') || ($file == '..')) {
                                //Ignore them
                            } else {
                                $delete_database_backups_older_than = $this->settingModel->getOptions('delete_database_backups_older_than');
                                if ($delete_database_backups_older_than->option_value != 0) {
                                    if (((strtotime(now()) - strtotime(date("Y-m-d H:i:s", filemtime($dir . $file)))) / 86400) > $delete_database_backups_older_than->option_value) {
                                        unlink($dir . $file);
                                    }
                                }
                            }
                        }
                    }
                }
                
                foreach (subscriptions() as $subscription) {
                    if ($subscription->subscription_end_date < now() && $subscription->subscription_status_id !=4) {
                        $data = [
                            'subscription_id' => $subscription->subscription_id,
                            'subscription_status_id' => 4
                        ];
                        $this->subscriptionModel->updateSubscriptionStatus($data);
                        $this->notificationModel->addNotification('subscription_has_expired', $subscription->user_id, 'subscriptions/show/' . $subscription->subscription_id);
                        if (!getOption('keep_remaining_balances_after_subscription_expiry')) {
                            $datay = [
                                'user_id' => $subscription->user_id,
                                'user_remaining_words' => 0,
                                'user_remaining_chat_assistants' => 0,
                                'user_remaining_trained_models' => 0,
                                'user_remaining_chat_files' => 0,
                                'user_remaining_chat_links' => 0,
                                'user_remaining_chat_sitemaps' => 0
                            ];
                            $this->userModel->editUserRemaining($datay);
                        }
                    }
                }
                
                foreach (open_visits() as $visit) {
                    if (time() - $visit->visit_last_activity > (!empty($visit->widget_id) ? widget($visit->widget_id) : user($visit->visit_added_by))->widget_visit_timeout) {
                        $data = [
                            'visit_id' => $visit->visit_id,
                            'visit_date_ended' => ($widget = !empty($visit->widget_id) ? widget($visit->widget_id) : user($visit->visit_added_by)) ? date("Y-m-d H:i:s", strtotime('-' . $widget->widget_visit_timeout . ' seconds', time())) : NULL
                        ];
                        $this->visitModel->endVisit($data);
                    }
                }
                
                //ig_access_tokens
				$currentTimestamp = time();
				$thirtyDaysAgoTimestamp = strtotime('-30 days');
                foreach (users() as $user) {
                	if(!empty($user->instagram_access_token_date_added) && strtotime($user->instagram_access_token_date_added) < $thirtyDaysAgoTimestamp){
                		//Add Instagram details
                		$exchanged_token = $this->instagram_refresh_access_token($user->instagram_access_token);
						if ($exchanged_token) {
						    $instagram_refresh_access_token = $exchanged_token;  // Update with new token
	                		
		                    $datai = [
		                    	'instagram_user_id' => $user->instagram_user_id,
		                    	'instagram_access_token' => $instagram_refresh_access_token, //new_token
		                    	'user_id' => $user->user_id
		                    ];
		                    $this->userModel->updateInstagramUserId($datai);
						}
					}
                }
                
                $data = [
                    'last_cronjob' => now()
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $this->settingModel->updateOptions($data);
                }
            }
            $this->view('cronjobs/index');
        }
        
        public function instagram_refresh_access_token($long_lived_token){
			// Build the URL to refresh the long-lived token
			$refresh_url = "https://graph.instagram.com/refresh_access_token?grant_type=ig_refresh_token&access_token={$long_lived_token}";

			// Initialize cURL
			$ch = curl_init();

			// Set cURL options
			curl_setopt($ch, CURLOPT_URL, $refresh_url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  // Return the response as a string

			// Execute the cURL request
			$response = curl_exec($ch);

			// Check for errors in the cURL request
			if(curl_errno($ch)) {
			    echo 'Error: ' . curl_error($ch);
			} else {
			    // Decode the JSON response
			    $response_data = json_decode($response, true);

			    // Check if the response contains the refreshed token
			    if (isset($response_data['access_token'])) {
			        return $response_data['access_token'];
			        //echo "Refreshed token: " . $refreshed_token;
			    } else {
			        return false;
			        //echo "Error: Unable to refresh token. Response: " . $response;
			    }
			}

			// Close cURL session
			curl_close($ch);
		}
        
        
    }