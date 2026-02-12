<?php
    
    
    class Pmt_razorpay extends Controller
    {
        public function __construct()
        {
	        // Check if user is logged in
	        $this->checkLoggedIn();
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            //Nothing
        }
        
		public function razorpay_submit(){
			$razorpay_live_enabled = $this->settingModel->getOptions('razorpay_live_enabled');
			$razorpay_settings = $this->settingModel->getRazorpaySettings($razorpay_live_enabled->option_value);
            
			header('Access-Control-Allow-Origin:*');
			header('Access-Control-Allow-Methods:POST,GET,PUT,PATCH,DELETE');
			header("Content-Type: application/json");
			header("Accept: application/json");
			header('Access-Control-Allow-Headers:Access-Control-Allow-Origin,Access-Control-Allow-Methods,Content-Type');

			if(isset($_POST['action']) && $_POST['action']='payOrder'){

				// Set transaction details
				$order_id = uniqid(); 

				$billing_name=$_POST['billing_name'];
				$billing_mobile=$_POST['billing_mobile'];
				$billing_email=$_POST['billing_email'];
				$shipping_name=$_POST['shipping_name'];
				$shipping_mobile=$_POST['shipping_mobile'];
				$shipping_email=$_POST['shipping_email'];
				$paymentOption=$_POST['paymentOption'];
				$payAmount=$_POST['payAmount'];

				$postdata=array(
					"amount"=>$payAmount*100,
					"currency"=> getOption('default_currency'),
					"receipt"=> "",
					"notes" =>array(
						"notes_key_1"=> "",
						"notes_key_2"=> ""
					)
				);
				$curl = curl_init();

				curl_setopt_array($curl, array(
						CURLOPT_URL => $razorpay_settings->razorpay_url.'/orders',
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => '',
						CURLOPT_MAXREDIRS => 10,
						CURLOPT_TIMEOUT => 0,
						CURLOPT_FOLLOWLOCATION => true,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => 'POST',
						CURLOPT_POSTFIELDS =>json_encode($postdata),
						CURLOPT_HTTPHEADER => array(
							'Content-Type: application/json',
							'Authorization: '."Basic ".base64_encode($razorpay_settings->razorpay_key_id.":".$razorpay_settings->razorpay_key_secret)
						),
					));

				$response = curl_exec($curl);
				curl_close($curl);
				$orderRes= json_decode($response);
 
				if(isset($orderRes->id)){
 
					$rpay_order_id=$orderRes->id;
 
					$dataArr=array(
						'amount'=>$payAmount,
						'description'=>"Pay bill of Rs. ".$payAmount,
						'rpay_order_id'=>$rpay_order_id,
						'name'=>$billing_name,
						'email'=>$billing_email,
						'mobile'=>$billing_mobile
					);
					echo json_encode(['res'=>'success','order_number'=>$order_id,'userData'=>$dataArr,'razorpay_key'=>$razorpay_settings->razorpay_key_id]); exit;
				}else{
					echo json_encode(['res'=>'error','order_id'=>$order_id,'info'=>$orderRes->error->description]); exit;
				}
			}else{
				echo json_encode(['res'=>'error']); exit;
			}
		}  

        
        public function razorpay_success()
        {
            $razorpay_live_enabled = $this->settingModel->getOptions('razorpay_live_enabled');
            $razorpay_settings = $this->settingModel->getRazorpaySettings($razorpay_live_enabled->option_value);
            
            $payment_id = $_GET['rp_payment_id'];
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $razorpay_settings->razorpay_url.'/payments/'.$payment_id);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json',
			'Authorization: '."Basic ".base64_encode($razorpay_settings->razorpay_key_id.":".$razorpay_settings->razorpay_key_secret)));
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);// this should be set to true in production
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($ch);
            if (curl_errno($ch)) {
                return curl_error($ch);
            }
            curl_close($ch);
            $response = json_decode($responseData);
            
            $explode = explode("|", $_SESSION['custom']);
            
            if (!empty($response->id) && $response->status == 'captured' && $response->amount == package_cost($explode[1], $explode[2])) {
                $data = [
                    'subscription_cost' => $response->amount,
                    'subscription_uid' => uid(),
                    'transaction_id' => $response->id,
                    'payment_option_id' => payment_option_slug('razorpay')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => $response->order_id,
                    'package_id' => $explode[1],
                    'package_duration' => package_duration($explode[1], $explode[2])[0],
                    'package_duration_type' => package_duration($explode[1], $explode[2])[1],
                    'subscription_items' => json_encode(package($explode[1]))
                ];
                if (empty($data['input_error'])) {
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
                        addActivityLog('subscription', $subscription_id, 'razorpay_payment_added');
                        flash('user_message', 'subscriptions', 'razorpay_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_razorpay_payment_failed', 'danger');
                    }
                }
            } else {
                flash('user_message', 'subscriptions', $response->error->description, 'danger');
            }
            redirect('subscriptions');
            die();
        }
        
        
		public function razorpay_failed(){
			flash('user_message', 'subscriptions', 'adding_razorpay_payment_failed', 'danger');
			redirect('subscriptions');
            die();
		}  
    }
