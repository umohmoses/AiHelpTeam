<?php

define('TEMP_DIR', '/home/aihelpteam/tmp'); // ✅ Define the temp directory constant

class Scommerces extends Controller{
	public function __construct(){
		//$this->checkLoggedIn();
		require APPROOT . '/views/inc/load_models.php';
	}

	public function index(){
		$input = json_decode(file_get_contents('php://input'), true);
		file_put_contents(time() . uid() . "WWWWWWWWWWWWWWWWWWWWWWWWWWWWW.txt", print_r($input, true));
    
		// Extract the text (action) and number
		$string = $input['action'] ?? null;
		$added_by = $input['added_by'] ?? null;
    
		//preg_match('/^([A-Z]+)(\d+)$/', $string, $matches);
		preg_match('/^([A-Z]+)(\d+)?$/', $string, $matches);
		$action = $matches[1] ?? null;
		$value = $matches[2] ?? null;
    
		$cart = view_cart($added_by);
		$order = view_order($value);

		$data = [
			'success' => false,
			'force_fail' => true,
			'action' => $action,
			'value' => $value,
			'social_network' => 'whatsapp',
			'cart' => $cart,
		];
		file_put_contents(time() . uid() . "action.txt", print_r($input, true));
		file_put_contents(time() . uid() . "actionXX.txt", print_r($data, true));

		switch($action){
			case 'CART':
			$data['success'] = true;
			$data['items'] = $cart['items'];
			$data['cart_total'] = number_format($cart['cart_total'], 2);
			break;

			case 'CHECKOUT':
			$success = true;
			/*$fields = ['firstname', 'lastname', 'email', 'phone', 'address'];
			foreach ($fields as $field) {
			if (empty($cart->cart->$field)) {
			$update = $this->catalogModel->updateCCartColumn($field, $value, $cart['cart']->ccart_id);
			if (!$update) {
			$success = false;
			break;
			}
			}
			}*/

			file_put_contents(time() . uid() . "paymentDataOne.txt", print_r($success.$cart['cart']->cpayment_link_uid, true));
			if($success && empty($cart['cart']->cpayment_link_uid)){
				$paymentData = [
					'ccart_id' => $cart['cart']->ccart_id,
					'currency' => getOption('default_currency'),
					'amount' => $cart['cart_total'],
				];
				file_put_contents(time() . uid() . "paymentDataOne.txt", print_r($paymentData, true));

				$pl = $this->add_payment_link($paymentData);
				if($pl){
					file_put_contents(time() . uid() . "paymentDataResult.txt", print_r($pl, true));
                	
					$update = $this->catalogModel->updateCCartColumn('cpayment_link_uid', $pl['cpayment_link_uid'], $cart['cart']->ccart_id);
                    
					file_put_contents(time() . uid() . "paymentDataResultpaymentDataResultpaymentDataResult.txt", print_r($pl['cpayment_link_uid'].' - '.$cart['cart']->ccart_id, true));

					$data['success'] = $update ? true : false;
					$data['message'] = $update
					? 'checkout_details_collected_and_payment_link_generated'
					: 'adding_payment_link_failed';
					$data['payment_link'] = $update
					? URLROOT . '/scommerces/pay/' . $pl['cpayment_link_uid']
					: false;
				}
			}
			break;

			case 'PAY':
			if($cart['cart']->cpayment_link_uid){
				$data['success'] = true;
				$data['payment_link'] = URLROOT . '/scommerces/pay/' . $cart['cart']->cpayment_link_uid;
				$data['message'] = 'payment_link_generated';
			}
			break;

			case 'COLLECTIONS':
			$data['success'] = true;
			/*foreach ($this->catalogModel->getCollections() as $collection) {
			$data['collection_no'] = $collection['collection_no'];
			$data['collection_name'] = $collection['collection_name'];
			}*/
			break;

			case 'BUY':
			$citem = citem_by_no($value);
			$quantity = 1;
			$input = [
				'citem_id' => $citem->citem_id,
				'ccart_item_quantity' => $quantity
			];
			if(empty($cart['items'])){
				$new = [
					'ccart_no' => generate_otp(4),
					'ccart_added_by' => $added_by
				];
				$cart_id = $this->catalogModel->addCcart($new);
			}
			
			$input['ccart_id'] = $cart_id ?? $cart['cart']->ccart_id;
			file_put_contents(time() . uid() . "ggggggggggggggggggggggggggggggggggggggggD.txt", print_r($input, true));
			if($this->catalogModel->getCCartItem($input['ccart_id'], $input['citem_id'])){
				$data['success'] = $this->catalogModel->updateCcartItem($input);
			}else{
				$data['success'] = $this->catalogModel->addCcartItem($input);
			}
			// ✅ Vectorize all social products for the user
$this->vectorizeSocialProducts($added_by);

			break;

			case 'UPDATE':
			$citem = citem_by_no($value);
			$quantity = 1;
			$input = [
				'ccart_id' => $cart['cart']->ccart_id,
				'citem_id' => $citem->citem_id,
				'ccart_item_quantity' => $quantity
			];
			$data['success'] = $this->catalogModel->updateCcartItem($input);
			break;

			case 'REMOVE':
			$citem = citem_by_no($value);
			$input = [
				'ccart_id' => $cart['cart']->ccart_id,
				'citem_id' => $citem->citem_id
			];
			$data['success'] = $this->catalogModel->removeCcartItem($input);
			break;

			case 'ITEM':
			$citem = citem_by_no($value);
			$data['success'] = (bool) $citem;
			if($data['success']){
				$data['item'] = $citem;
			}
			break;

			case 'COLLECTION':
			$collection = collection_by_no($value);
			$data['success'] = (bool) $collection;
			if($data['success']){
				$data['collection'] = $collection;
			}
			break;

			case 'ORDER':
			$data['success'] = (bool) $order;
			if($data['success']){
				$data['order'] = $order;
			}
			break;

			default:
			// Let AI assist or do nothing
            
			//$data['status'] = 'requires_action';
            
            
			break;
		}
		file_put_contents(time() . uid() . "send_post_to_scommercehhhhhhhhh.txt", print_r($data, true));

		//header('Content-Type: application/json');
		echo json_encode($data);
		//exit;
	}


	public function add_payment_link($input){
		$data =  [
			'cpayment_link_uid'  => uid(15),
			'ccart_id'  => $input['ccart_id'],
			'currency'  => $input['currency'],
			'amount'  => $input['amount']
		];

		if($id = $this->catalogModel->addCPaymentLink($data)){
			$output = [
				'success' => true,
				'cpayment_link_id' => $id,
				'cpayment_link_uid' => $data['cpayment_link_uid']
			];
		} else{
			$output = [
				'success' => false,
				'message' => 'generating_payment_link_failed'
			];
		}

		return $output;
	}

	public function pay($cpayment_link_uid){
		$cpayment_link = $this->catalogModel->getCPaymentLinkByUid($cpayment_link_uid);
		if(empty($cpayment_link)){
			redirect(404);
		}
		if($cpayment_link->cpayment_link_status_id){
			echo "Payment already completed.";
			die();
		}

		$ccart = $this->catalogModel->getCCartById($cpayment_link->ccart_id);
        
		$view_cart = view_cart($ccart->ccart_added_by);
        
		$_SESSION['custom'] = citem($view_cart['items'][0]['id'])->citem_added_by . '|' . $view_cart['cart_total'];
		session_write_close();           // Save session data before redirect
		$data = [
			'ccart' => $view_cart
		];
		$this->view('addons/catalogs/gateways/choose', $data);
	}
private function vectorizeSocialProducts($user_id){
	$items = $this->catalogModel->getCitems($user_id); // Fetch products added by user
	if(empty($items)) return;

	$filePath = TEMP_DIR . '/' . time() . '_products.txt';
	$content = '';
	foreach($items as $item){
		$content .= "Product Name: " . $item->citem_name . "\n";
		$content .= "Price: " . user($user_id)->default_currency.number_format($item->citem_cost, 2) . "\n";
		$content .= "Description: " . strip_tags($item->citem_description) . "\n\n";
	}
	file_put_contents($filePath, $content);

	// Upload the product file and assign to the chatbot
	$fileId = $this->chatModel->uploadChatFile($filePath, $user_id); // Assumes your system has this
	if($fileId){
		$this->chatModel->assignFileToAssistant($fileId, $user_id, 'social_commerce'); // Custom label/tag
	}
}
public function revectorize($user_id){
    $this->vectorizeSocialProducts($user_id);
    echo "✅ Re-vectorization completed for user ID: " . $user_id;
}

}