<?php
    
    
    class Listeners extends Controller
    {
        public function __construct()
        {
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            redirect('dashboards');
        }
        
        public function paypal_ipn_listener()
        {
            $paypal_standard_live_enabled = $this->settingModel->getOptions('paypal_standard_live_enabled');
            $paypal_standard_settings = $this->settingModel->getPaypalStandardSettings($paypal_standard_live_enabled->option_value);
            
            file_put_contents('paypal_standard.txt', json_encode($_POST), FILE_APPEND);
            
            /*mc_gross=0.10&protection_eligibility=Eligible&address_status=confirmed&payer_id=YJ69BTQ3KKCGS&address_street=Muusini%2C+Kibwezi&
            payment_date=23%3A51%3A10+Jan+15%2C+2025+PST&payment_status=Completed&charset=windows-1252&address_zip=&
            first_name=nixon&mc_fee=0.10&address_country_code=KE&address_name=nixon+musembi&notify_version=3.9&
            subscr_id=I-4S18VX4HP618&custom=9%7C4%7C&payer_status=verified&business=swiftcafe005%40gmail.com&
            address_country=Kenya&address_city=Kibwezi&verify_sign=AYjz-4Pmpjou.5yQx17uXwJcJIKjAUp4wgDImUbSj75A2j9lpOY7PMuZ&
            payer_email=nixonmbondo%40gmail.com&txn_id=5UL69170K94617319&payment_type=instant&last_name=musembi&address_state=makueni&
            receiver_email=swiftcafe005%40gmail.com&payment_fee=0.10&receiver_id=YN8JAMJY8VAT6&txn_type=subscr_payment&mc_currency=USD&
            residence_country=KE&transaction_subject=&payment_gross=0.10&ipn_track_id=f381294cc9408*/
            
            $explode = explode("|", $_POST['custom']);
            if (isset($_POST['txn_id']) && !empty($_POST['txn_id']) && 
            ((float)$_POST['mc_gross'] == (float)package_cost($explode[1], $explode[2])) && 
            !subscription_payment_by_transaction_id($_POST['txn_id'])) {
                $data = [
                    'subscription_cost' => $_POST['mc_gross'],
                    'subscription_uid' => uid(),
                    'transaction_id' => $_POST['txn_id'],
                    'payment_option_id' => payment_option_slug('paypal_standard')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => NULL,
                    'package_id' => $explode[1],
                    'package_duration' => package_duration($explode[1], $explode[2])[0],
                    'package_duration_type' => package_duration($explode[1], $explode[2])[1],
                    'subscription_items' => json_encode(package($explode[1]))
                ];
                if ($subscription_id = $this->subscriptionModel->addSubscriptionPayment($data)) {
                    if (affiliate_accepted($subscription_id)) {
                        $dataA = [
                            'user_id' => user(subscription($subscription_id)->user_id)->referred_by,
                            'affiliate_rule_id' => getOption('affiliate_rule_id'),
                            'affiliate_commission_rate' => getOption('affiliate_commission_rate'),
                            'subscription_id' => $subscription_id
                        ];
                        $this->affiliateModel->addAffiliate($dataA);
                    }
                    if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                        $dataw = [
                            'user_id' => $explode[0],
                            'user_remaining_words' => add_user_remaining_balances($explode[0], $subscription_id, 'words'),
                            'user_remaining_chat_assistants' => add_user_remaining_balances($explode[0], $subscription_id, 'chat_assistants'),
                            'user_remaining_trained_models' => add_user_remaining_balances($explode[0], $subscription_id, 'trained_models'),
                            'user_remaining_chat_files' => add_user_remaining_balances($explode[0], $subscription_id, 'chat_files'),
                            'user_remaining_chat_links' => add_user_remaining_balances($explode[0], $subscription_id, 'chat_links'),
                            'user_remaining_chat_sitemaps' => add_user_remaining_balances($explode[0], $subscription_id, 'chat_sitemaps')
                        ];
                        foreach (package_types() as $type) {
                            $out_type = 'user_remaining_' . $type;
                            $dataz = [
                                'user_id' => $explode[0],
                                'type' => $type,
                                'transaction_type' => 'in',
                                'package_id' => $explode[1],
                                'old' => (int)user($explode[0])->$out_type,
                                'current' => $dataw[$out_type],
                                'user_package_history_comment' => json_encode(package($explode[1])),
                                'user_package_history_added_by' => $explode[0]
                            ];
                            $this->userModel->addUserPackageHistory($dataz);
                        }
                        $this->userModel->editUserRemaining($dataw);
                    }
                    sendEmail('SubscriptionPaid', user($explode[0])->email, 'subscriptions', $subscription_id, $explode[0]);
                    notificationToUser('subscription_paid', 1, 'subscriptions/show/' . $subscription_id);
                    addActivityLog('subscription', $subscription_id, 'paypal_standard_payment_added');
                }
            }
        }
        
        public function tap_listener()
        {
        	
        }
        
    }