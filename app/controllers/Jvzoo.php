<?php
    
class Jvzoo extends Controller
{
    public function __construct()
    {
        require APPROOT . '/views/inc/load_models.php';
    }
    
        public function test_listener()
        {
        	$data = $_POST;
            // Save POST data to a file
            $this->savePostDataToFile($data);
            // identify the response from jvzoo
            
            // get user from the email.
            
            // get subscription details
        }
        public function ipn_listener()
        {
            $secret_key = 'uCFLtfH8vnH49Vf3ceN7';

        	$data = $_POST;
            // Save POST data to a file
            $this->savePostDataToFile($data);
            
            // Verify the JVZoo signature
            $signature = $data['cverify'];
            unset($data['cverify']);
            ksort($data);
            
            $calculated_signature = sha1(http_build_query($data) . $secret_key);
            // log calculated signature
            $this->savePostDataToFile(["calculated_sign" => $calculated_signature]);
            // if ($signature !== $calculated_signature) {
            //     // Invalid notification, ignore it
            //     http_response_code(400);
            //     exit('Invalid signature');
            // }
            
            // get user from the email.
            $name = $data['ccustname'] ?? "Guest User";
            $email = $data['ccustemail'] ?? null;
            $country = $data['ccustcc'] ?? null;
            $state = $data['ccuststate'] ?? null;
            $product_title = $data['cprodtitle'] ?? null;
            $product_id = $data['cproditem'] ?? null;
            $amount = $data['ctransamount'] ?? null;
            $transaction_id = $data['ctransreceipt'] ?? null;
            $trxType = $data['ctransaction'] ?? null;
            
            // only continue if the transaction type is sale or renewed 
            if ($trxType !== 'BILL' && $trxType !== 'SALE') {
                http_response_code(400);
                exit('Payment not processed');
            }
            // get subscription details
            $user = $this->getUserDetails($email, $name);
            // $this->savePostDataToFile(["user" => $user]);
            $userId = $user->user_id;
            
            // exist if user doen't exist
            if ($userId == null ) {
                $this->savePostDataToFile(["status" => "invalid user "]);
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'User not found',
                ]);
                exit;
            }
            // get package
            $packageId = 4; // change later
            $packageType = 'monthly';
            $packageCost = package_cost($packageId, $packageType);
            if ($amount != $packageCost) {
                $this->savePostDataToFile(["status" => "Invalid package cost", "expected" => $packageCost, "received" => $amount]);
                // http_response_code(400);
                // echo json_encode([
                //     'status' => 'error',
                //     'message' => 'Invalid package cost',
                // ]);
                // exit;
            }
        
            // build subscription data
            $subscription_data = [
                'subscription_cost' => $packageCost,
                'subscription_uid' => uid(), // Generates a unique subscription ID
                'transaction_id' => $transaction_id,
                'payment_option_id' => payment_option_slug('paypal_standard')->payment_option_id,
                'subscription_added_by' => $userId,
                'transaction_reference' => null,
                'package_id' => $packageId,
                'package_duration' => package_duration($packageId, $packageType)[0],
                'package_duration_type' => package_duration($packageId, $packageType)[1],
                'subscription_items' => json_encode(package($packageId))
            ];
            
            if ($subscription_id = $this->subscriptionModel->addSubscriptionPayment($subscription_data)) {
        
                // Handle affiliate commissions if applicable
                if (affiliate_accepted($subscription_id)) {
                    $affiliate_data = [
                        'user_id' => user(subscription($subscription_id)->user_id)->referred_by,
                        'affiliate_rule_id' => getOption('affiliate_rule_id'),
                        'affiliate_commission_rate' => getOption('affiliate_commission_rate'),
                        'subscription_id' => $subscription_id
                    ];
                    $this->affiliateModel->addAffiliate($affiliate_data);
                }
        
                // Auto-approve and update balances
                if (getOption('approve_subscription_automatically') && payment_option($subscription_data['payment_option_id'])->payment_option_online == 1) {
                    $balance_data = [
                        'user_id' => $userId,
                        'user_remaining_words' => add_user_remaining_balances($userId, $subscription_id, 'words'),
                        'user_remaining_chat_assistants' => add_user_remaining_balances($userId, $subscription_id, 'chat_assistants'),
                        'user_remaining_trained_models' => add_user_remaining_balances($userId, $subscription_id, 'trained_models'),
                        'user_remaining_chat_files' => add_user_remaining_balances($userId, $subscription_id, 'chat_files'),
                        'user_remaining_chat_links' => add_user_remaining_balances($userId, $subscription_id, 'chat_links'),
                        'user_remaining_chat_sitemaps' => add_user_remaining_balances($userId, $subscription_id, 'chat_sitemaps')
                    ];
        
                    foreach (package_types() as $type) {
                        $out_type = 'user_remaining_' . $type;
                        $history_data = [
                            'user_id' => $userId,
                            'type' => $type,
                            'transaction_type' => 'in',
                            'package_id' => $packageId,
                            'old' => (int)user($userId)->$out_type,
                            'current' => $balance_data[$out_type],
                            'user_package_history_comment' => json_encode(package($packageId)),
                            'user_package_history_added_by' => $userId
                        ];
                        $this->userModel->addUserPackageHistory($history_data);
                    }
                    $this->userModel->editUserRemaining($balance_data);
                }
        
                // Notify user and log activity
                sendEmail('SubscriptionPaid', user($userId)->email, 'subscriptions', $subscription_id, $userId);
                notificationToUser('subscription_paid', 1, 'subscriptions/show/' . $subscription_id);
                addActivityLog('subscription', $subscription_id, 'paypal_standard_payment_added');
        
                $this->savePostDataToFile(["success" => "Payment was successful"]);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Your subscription has been successfully activated!',
                    'subscription_id' => $subscription_id
                ]);
                exit;
            }
            echo json_encode([
                'status' => 'error',
                'message' => 'There was an issue processing your payment. Please try again later.',
            ]);
            exit;
        }
    
    function getUserDetails($email, $name = null)
    {
        if($email == null)
        {
            return [];
        }
        // search user by email,  if it doesn't exist, create new user
        $user = $this->userModel->findUserByEmail($email);
        if($user == false){
            // create new user details
            $nameParts = explode(' ', $name ?? '');
            $firstname = $nameParts[0] ?? 'Guest';
            $lastname = isset($nameParts[1]) ? $nameParts[1] : '';
    
            // Create new user details
            $userData = [
                'user_uid' => uid(), 
                'role_id' => 2, 
                'firstname' => $firstname,
                'lastname' => $lastname,
                'username' => strtolower($firstname . '.' . $lastname . random_int(1000, 9999)), 
                'email' => $email,
                'password' => password_hash('123456789', PASSWORD_BCRYPT), 
                'date_added' => now(), 
                'last_ip' => ip_address(), 
            ];
            
            $userId = $this->userModel->addUser($userData);
            $user = $this->userModel->findUserByEmail($email);
            sendEmail('CreateAccount', $email, 'users', $userId);
        }
        // 
        return $user;
    }
    
    private function savePostDataToFile($data)
    {
        // Set the file path and name
        $filePath = APPROOT . '/logs/jvzoo.txt';
        $currentDate = date('Y-m-d H:i:s');
        
        // Prepare data to log
        $logData = [
            'date' => $currentDate,
            'data' => $data
        ];
    
        // Convert data to JSON string
        $jsonData = json_encode($logData, JSON_PRETTY_PRINT);
    
        // Append the log data to the file
        file_put_contents($filePath, $jsonData . "\n\n", FILE_APPEND);
    }
}