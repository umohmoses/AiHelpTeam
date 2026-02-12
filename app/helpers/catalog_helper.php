<?php
    function catalog_model()
    {
        return new Catalog;
    }
    
    function citems($citem_added_by = NULL)
    {
        $model = catalog_model();
        $results = $model->getCitems();
        if ($citem_added_by) {
            $results = $model->getCitems($citem_added_by);
        }
        return $results;
    }
    
    function collection_items($collection_id, $offset = null)
    {
        $model = catalog_model();
        $results = $model->getCollectionItems($collection_id);
        if ($offset) {
	        $results = $model->getCollectionItems($collection_id, $offset);
		}
        return $results;
    }
    
    function citem($citem_id)
    {
        $model = catalog_model();
        return $model->getcitemById($citem_id);
    }
    
    function citem_by_no($citem_id)
    {
        $model = catalog_model();
        return $model->getcitemByNo($citem_id);
    }
    
    /*function citems_by_category($collection_id, $citem_status_id = NULL)
    {
        $model = catalog_model();
        $results = $model->getcitemsByCategoryId($collection_id);
        if ($citem_status_id) {
            $results = $model->getcitemsByCategoryId($collection_id, $citem_status_id);
        }
        return $results;
    }*/
    
    function collections($collection_added_by = NULL)
    {
        $model = catalog_model();
        if ($collection_added_by) {
            $results = $model->getCollections($collection_added_by);
        }else{
			$results = $model->getCollections();
		}
        return $results;
    }
    
    function collection($id)
    {
        $model = catalog_model();
        return $model->getCollectionById($id);
    }
    
    function collection_by_no($id)
    {
        $model = catalog_model();
        return $model->getCollectionByNo($id);
    }
    
    function cpayment_options()
    {
        $model = catalog_model();
        return $model->getCpaymentOptions();
    }
    
    function cpayment_option($id)
    {
        $model = catalog_model();
        return $model->getCpaymentOption($id);
    }
    
    function cpayment_settings($payment_option, $user_id)
    {
        $model = catalog_model();
        $po = [
	        'cpayment_option' => $payment_option,
	        'cpayment_settings_added_by' => $user_id
        ];
        return $model->getCPaymentSettings($po);
    }
    
    function corder_by_no($no)
    {
        $model = catalog_model();
        return $model->getCorderByNo($no);
    }
    
    function corder_items($order_id)
    {
        $model = catalog_model();
        return $model->getOrderItems($order_id);
    }
    
    function corder_statuses()
    {
        $model = catalog_model();
        return $model->getCorderStatuses();
    }
    
    function corder_status($order_status_id)
    {
        $model = catalog_model();
        return $model->getCorderStatusById($order_status_id);
    }
    
    function cemail_templates(){
		$model = catalog_model();
        return $model->getCemailTemplates();
	}
    
    function cshort_codes(){
		$model = catalog_model();
        return $model->getCShortCodes();
	}
	
	function corder_email_template_variables(){
		return array('corder_no', 'firstname', 'lastname', 'phone', 'email', 'address', 'corder_cost', 'transaction_id', 'corder_status_id', 'corder_fulfilled_by', 'corder_date_fulfilled', 'corder_cancelled_by', 'corder_date_cancelled', 'corder_cancel_reason', 'corder_date_added');
	}

    function view_cart($added_by){
		$model = catalog_model();
        $cart = $model->getCCartByAddedBy($added_by);
        $items = [];
		$cart_total = 0;
        $cart_items = !empty($cart) ? $model->getCCartItems($cart->ccart_id) : [];
		foreach ($cart_items as $item) {
		    $item_data = [
		        'id' => $item->citem_id,
		        'item' => !empty(citem($item->citem_id)) ? citem($item->citem_id)->citem_name : null,
		        'item_no' => !empty(citem($item->citem_id)) ? citem($item->citem_id)->citem_no : null,
		        'quantity' => $item->ccart_item_quantity,
		        'unit_cost' => !empty(citem($item->citem_id)) ? number_format(citem($item->citem_id)->citem_cost, 2) : null,
		        'total_cost' => !empty(citem($item->citem_id)) ? number_format(citem($item->citem_id)->citem_cost * $item->ccart_item_quantity, 2) : null,
		        
		        'price' => !empty(citem($item->citem_id)) ? citem($item->citem_id)->citem_cost : null,
		        'id' => $item->citem_id,
		        'name' => !empty(citem($item->citem_id)) ? citem($item->citem_id)->citem_name : null,
		    ];

		    // Append the item data to the $items array
		    $items[] = $item_data;

		    // Add the item cost to the cart total
		    $cart_total += (!empty(citem($item->citem_id)) ? citem($item->citem_id)->citem_cost : 0) * $item->ccart_item_quantity;
		}

		$data = [
		    'cart' => $cart,
		    'items' => $items,
		    'cart_total' => $cart_total
		];

		return $data;
    }

    function view_order($order_no){
        $order = corder_by_no($order_no);
        $items = [];
        $order_total = 0;
        $order_items = !empty($order) ? corder_items($order->corder_id) : [];
        foreach($order_items as $item){
            $items['item'] = $item->citem_name;
            $items['quantity'] = $item->corder_item_quantity;
            $items['unit_cost'] = currency_format($item->corder_item_cost);
            $items['total_cost'] = bold_currency_format($item->corder_item_cost * $item->corder_item_quantity);
		    $order_total += $item->corder_item_cost * $item->corder_item_quantity;
        }

        $data = [
            'order' => $order,
            'items' => $items,
            'order_total' => $order_total
        ];

        return $data;
    }


