<?php
    
    class Catalog
    {
        private Database $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getCitems($citem_added_by = NULL)
        {
            $query = "SELECT * FROM citems ";
            if (isset($citem_added_by)) {
                $query .= " WHERE citem_added_by = :citem_added_by ";
            }
            $query .= " ORDER BY citem_id Desc";
            $this->db->query($query);
            if (isset($citem_added_by)) {
                $this->db->bind(':citem_added_by', $citem_added_by);
            }
            return $this->db->resultSet();
        }
        
        public function getCollectionItems($collection_id, $offset = null)
        {
            $query = "SELECT * FROM citems ";
            $query .= " WHERE collection_id = :collection_id ";
            $query .= " ORDER BY citem_id Desc";
            if (isset($offset)) {
	            $query .= " LIMIT :offset, :limit";
			}
            $this->db->query($query);
            $this->db->bind(':collection_id', $collection_id);
            if (isset($offset)) {
	            $this->db->bind(':offset', $offset, PDO::PARAM_INT);
				$this->db->bind(':limit', getOption('records_per_page'), PDO::PARAM_INT);
			}
            return $this->db->resultSet();
        }
        
        public function addCitem($data)
        {
            $this->db->query('INSERT INTO citems (citem_added_by, citem_name, citem_no, citem_quantity, citem_cost, citem_slug, collection_id, citem_image, citem_description, citem_status_id, citem_date_added) VALUES(:citem_added_by, :citem_name, :citem_no, :citem_quantity, :citem_cost, :citem_slug, :collection_id, :citem_image, :citem_description, :citem_status_id, :citem_date_added)');
// Bind values
            $this->db->bind(':citem_added_by', user_id());
            $this->db->bind(':citem_name', $data['citem_name']);
            $this->db->bind(':citem_no', $data['citem_no']);
            $this->db->bind(':citem_quantity', $data['citem_quantity']);
            $this->db->bind(':citem_cost', $data['citem_cost']);
            $this->db->bind(':citem_slug', generate_seo_url($data['citem_name']));
            $this->db->bind(':collection_id', $data['collection_id']);
            $this->db->bind(':citem_image', $data['citem_image']);
            $this->db->bind(':citem_description', $data['citem_description']);
            $this->db->bind(':citem_status_id', $data['citem_status_id'] ?? 1);
            $this->db->bind(':citem_date_added', now());
// Execute
var_dump($this->db->execute());
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateCitem($data)
        {
            $this->db->query('UPDATE citems SET citem_name=:citem_name, citem_quantity = :citem_quantity, citem_cost = :citem_cost, collection_id=:collection_id, citem_description=:citem_description, citem_status_id=:citem_status_id WHERE citem_id=:citem_id');
// Bind values
            $this->db->bind(':citem_name', $data['citem_name']);
            $this->db->bind(':citem_quantity', $data['citem_quantity']);
            $this->db->bind(':citem_cost', $data['citem_cost']);
            $this->db->bind(':collection_id', $data['collection_id']);
            $this->db->bind(':citem_description', $data['citem_description']);
            $this->db->bind(':citem_status_id', $data['citem_status_id'] ?? 1);
            $this->db->bind(':citem_id', $data['citem_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function removeStockItem($data)
        {
            $this->db->query('UPDATE citems SET citem_quantity = citem_quantity - :citem_quantity WHERE citem_id=:citem_id');
// Bind values
            $this->db->bind(':citem_quantity', $data['citem_quantity']);
            $this->db->bind(':citem_id', $data['citem_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateImage($data)
        {
            $this->db->query('UPDATE citems SET citem_image=:citem_image WHERE citem_id=:citem_id');
// Bind values
            $this->db->bind(':citem_image', $data['citem_image']);
            $this->db->bind(':citem_id', $data['citem_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
                
        public function getCitemById($id)
        {
            $this->db->query('SELECT * FROM citems WHERE citem_id = :citem_id');
            $this->db->bind(':citem_id', $id);
            return $this->db->single();
        }
                
        public function getCitemByNo($id)
        {
            $this->db->query('SELECT * FROM citems WHERE citem_no = :citem_no');
            $this->db->bind(':citem_no', $id);
            return $this->db->single();
        }
        
        public function deleteCitem($id)
        {
            $this->db->query('DELETE FROM citems WHERE citem_id = :citem_id');
            $this->db->bind(':citem_id', $id);
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCitemBySlug($citem_slug)
        {
            $this->db->query('SELECT * FROM citems WHERE citem_slug = :citem_slug');
            $this->db->bind(':citem_slug', $citem_slug);
            return $this->db->single();
        }
        
        public function addCollection($data)
        {
            $this->db->query('INSERT INTO collections (collection_added_by, collection_name, collection_no, collection_slug, collection_status_id, collection_date_added) VALUES(:collection_added_by, :collection_name, :collection_no, :collection_slug, :collection_status_id, :collection_date_added)');
// Bind values
            $this->db->bind(':collection_added_by', user_id());
            $this->db->bind(':collection_name', $data['collection_name']);
            $this->db->bind(':collection_no', $data['collection_no']);
            $this->db->bind(':collection_slug', generate_seo_url($data['collection_name']));
            $this->db->bind(':collection_status_id', $data['collection_status_id']);
            $this->db->bind(':collection_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateCollection($data)
        {
            $this->db->query('UPDATE collections SET collection_name=:collection_name, collection_status_id=:collection_status_id WHERE collection_id=:collection_id');
// Bind values
            $this->db->bind(':collection_name', $data['collection_name']);
            $this->db->bind(':collection_status_id', $data['collection_status_id']);
            $this->db->bind(':collection_id', $data['collection_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCollections($collection_added_by = NULL)
        {
            $query = "SELECT * FROM collections ";
            if (isset($collection_added_by)) {
                $query .= " WHERE collection_added_by = :collection_added_by ";
            }
            $query .= " ORDER BY collection_id Desc";
            $this->db->query($query);
            if (isset($collection_added_by)) {
                $this->db->bind(':collection_added_by', $collection_added_by);
            }
            return $this->db->resultSet();
        }
        
        public function getCollectionById($id)
        {
            $this->db->query('SELECT * FROM collections WHERE collection_id = :collection_id');
            $this->db->bind(':collection_id', $id);
            return $this->db->single();
        }
        
        public function getCollectionBySlug($collection_slug)
        {
            $this->db->query('SELECT * FROM collections WHERE collection_slug = :collection_slug');
            $this->db->bind(':collection_slug', $collection_slug);
            return $this->db->single();
        }
        
        public function getCollectionByNo($collection_no)
        {
            $this->db->query('SELECT * FROM collections WHERE collection_no = :collection_no');
            $this->db->bind(':collection_no', $collection_no);
            return $this->db->single();
        }
        
        public function deleteCollection($id)
        {
            $this->db->query('DELETE FROM collections WHERE collection_id = :collection_id');
            $this->db->bind(':collection_id', $id);
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        
        
        public function addDepartment($data)
        {
            $this->db->query('INSERT INTO cdepartments (cdepartment_added_by, cdepartment_name, cdepartment_phone, cdepartment_email, cdepartment_description, cdepartment_date_added) VALUES(:cdepartment_added_by, :cdepartment_name, :cdepartment_phone, :cdepartment_email, :cdepartment_description, :cdepartment_date_added)');
// Bind values
            $this->db->bind(':cdepartment_added_by', user_id());
            $this->db->bind(':cdepartment_name', $data['cdepartment_name']);
            $this->db->bind(':cdepartment_phone', $data['cdepartment_phone']);
            $this->db->bind(':cdepartment_email', $data['cdepartment_email']);
            $this->db->bind(':cdepartment_description', $data['cdepartment_description']);
            $this->db->bind(':cdepartment_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateDepartment($data)
        {
            $this->db->query('UPDATE cdepartments SET cdepartment_name=:cdepartment_name, cdepartment_phone=:cdepartment_phone, cdepartment_email=:cdepartment_email, cdepartment_description=:cdepartment_description WHERE cdepartment_id=:cdepartment_id');
// Bind values
            $this->db->bind(':cdepartment_name', $data['cdepartment_name']);
            $this->db->bind(':cdepartment_phone', $data['cdepartment_phone']);
            $this->db->bind(':cdepartment_email', $data['cdepartment_email']);
            $this->db->bind(':cdepartment_description', $data['cdepartment_description']);
            $this->db->bind(':cdepartment_id', $data['cdepartment_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getDepartments($user_id = NULL)
        {
        	$query = "SELECT * FROM cdepartments ";
        	if(isset($user_id)){
        		$query .= " WHERE cdepartment_added_by = :cdepartment_added_by ";
			}
        	$query .= " ORDER BY cdepartment_id Desc";
            $this->db->query($query);
            if(isset($user_id)){
	            $this->db->bind(':cdepartment_added_by', $user_id);
			}
            return $this->db->resultSet();
        }
        
        public function getDepartmentById($id)
        {
            $this->db->query('SELECT * FROM cdepartments WHERE cdepartment_id = :cdepartment_id');
            $this->db->bind(':cdepartment_id', $id);
            return $this->db->single();
        }
        
        public function getDepartmentByName($cdepartment_name)
        {
            $this->db->query('SELECT * FROM cdepartments WHERE cdepartment_name = :cdepartment_name');
            $this->db->bind(':cdepartment_name', $cdepartment_name);
            return $this->db->single();
        }
        
        public function deleteDepartment($id)
        {
            $this->db->query('DELETE FROM cdepartments WHERE cdepartment_id = :cdepartment_id');
            $this->db->bind(':cdepartment_id', $id);
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addOrder($data)
        {
            $this->db->query('INSERT INTO corders (corder_added_by, corder_no, firstname, lastname, phone, email, address, corder_cost, transaction_id, transaction_reference, corder_status_id, corder_date_added) VALUES(:corder_added_by, :corder_no, :firstname, :lastname, :phone, :email, :address, :corder_cost, :transaction_id, :transaction_reference, :corder_status_id, :corder_date_added)');
// Bind values
            $this->db->bind(':corder_added_by', $data['corder_added_by']);
            $this->db->bind(':corder_no', $data['corder_no']);
            $this->db->bind(':firstname', $data['firstname']);
            $this->db->bind(':lastname', $data['lastname']);
            $this->db->bind(':phone', $data['phone']);
            $this->db->bind(':email', $data['email']);
            $this->db->bind(':address', $data['address']);
            $this->db->bind(':corder_cost', $data['corder_cost']);
            $this->db->bind(':transaction_id', $data['transaction_id']);
            $this->db->bind(':transaction_reference', $data['transaction_reference']);
            $this->db->bind(':corder_status_id', 1);
            $this->db->bind(':corder_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateOrder($data)
        {
            $this->db->query('UPDATE corders SET transaction_id=:transaction_id WHERE corder_id=:corder_id');
// Bind values
            $this->db->bind(':transaction_id', $data['transaction_id']);
            $this->db->bind(':corder_id', $data['corder_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateOrderSource($data)
        {
            $this->db->query('UPDATE corders SET source = :source, source_id = :source_id WHERE corder_id=:corder_id');
// Bind values
            $this->db->bind(':source', $data['source'] ?? null);
            $this->db->bind(':source_id', $data['source_id'] ?? null);
            $this->db->bind(':corder_id', $data['corder_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function fulfillOrder($data)
        {
            $this->db->query('UPDATE corders SET corder_fulfilled_by=:corder_fulfilled_by, corder_date_fulfilled=:corder_date_fulfilled, corder_status_id=:corder_status_id WHERE corder_id=:corder_id');
// Bind values
            $this->db->bind(':corder_fulfilled_by', $data['corder_fulfilled_by']);
            $this->db->bind(':corder_date_fulfilled', now());
            $this->db->bind(':corder_status_id', $data['corder_status_id']);
            $this->db->bind(':corder_id', $data['corder_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function cancelOrder($data)
        {
            $this->db->query('UPDATE corders SET corder_cancelled_by=:corder_cancelled_by, corder_cancel_reason=:corder_cancel_reason, corder_date_cancelled=:corder_date_cancelled, corder_status_id=:corder_status_id WHERE corder_id=:corder_id');
// Bind values
            $this->db->bind(':corder_cancelled_by', $data['corder_cancelled_by']);
            $this->db->bind(':corder_date_cancelled', now());
            $this->db->bind(':corder_cancel_reason', $data['corder_cancel_reason']);
            $this->db->bind(':corder_status_id', $data['corder_status_id']);
            $this->db->bind(':corder_id', $data['corder_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }

        public function getCorders($user_id=null)
        {
            $query = "SELECT * FROM corders ";
            if(isset($user_id)){
            $query .= " WHERE corder_added_by = :corder_added_by ";
            }
            $query .= " ORDER BY corder_id Desc";
            $this->db->query($query);
            if(isset($user_id)){
            $this->db->bind(':corder_added_by', $user_id);
            }
            return $this->db->resultSet();
        }
        
        public function getCorderById($id)
        {
            $this->db->query('SELECT * FROM corders WHERE corder_id = :corder_id');
            $this->db->bind(':corder_id', $id);
            return $this->db->single();
        }
        
        public function getCorderByNo($id)
        {
            $this->db->query('SELECT * FROM corders WHERE corder_no = :corder_no');
            $this->db->bind(':corder_no', $id);
            return $this->db->single();
        }
        
        public function getCorderByTransactionReference($transaction_reference)
        {
            $this->db->query('SELECT * FROM corders WHERE transaction_reference = :transaction_reference');
            $this->db->bind(':transaction_reference', $transaction_reference);
            return $this->db->single();
        }
        
        public function getCorderByTransactionId($transaction_id)
        {
            $this->db->query('SELECT * FROM corders WHERE transaction_id = :transaction_id');
            $this->db->bind(':transaction_id', $transaction_id);
            return $this->db->single();
        }
        
        public function addOrderItem($data)
        {
            $this->db->query('INSERT INTO corder_items (citem_order_id, citem_id, citem_name, corder_item_quantity, corder_item_cost, corder_item_status_id) VALUES(:citem_order_id, :citem_id, :citem_name, :corder_item_quantity, :corder_item_cost, :corder_item_status_id)');
// Bind values
            $this->db->bind(':citem_order_id', $data['citem_order_id']);
            $this->db->bind(':citem_id', $data['citem_id']);
            $this->db->bind(':citem_name', $data['citem_name']);
            $this->db->bind(':corder_item_quantity', $data['corder_item_quantity']);
            $this->db->bind(':corder_item_cost', $data['corder_item_cost']);
            $this->db->bind(':corder_item_status_id', 1);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getOrderItems($id)
        {
            $this->db->query('SELECT * FROM corder_items WHERE citem_order_id = :citem_order_id');
            $this->db->bind(':citem_order_id', $id);
            return $this->db->resultSet();
        }
        
        public function getCPaymentOptions()
        {
            $query = "SELECT * FROM cpayment_options ";
            $query .= " ORDER BY cpayment_option_id Desc";
            $this->db->query($query);
            return $this->db->resultSet();
        }
        
        public function getCPaymentOption($id)
        {
            $query = "SELECT * FROM cpayment_options ";
            $query .= " WHERE cpayment_option = :cpayment_option ";
            $this->db->query($query);
            $this->db->bind(':cpayment_option', $id);
            return $this->db->single();
        }
        
        public function updateCPaymentOption($data)
        {
            $this->db->query('UPDATE cpayment_options SET cpayment_option_status_id=:cpayment_option_status_id WHERE cpayment_option=:cpayment_option');
// Bind values
            $this->db->bind(':cpayment_option_status_id', $data['cpayment_option_status_id']);
            $this->db->bind(':cpayment_option', $data['cpayment_option']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCPaymentSettings($data)
        {
            $query = "SELECT * FROM cpayment_settings ";
            $query .= " WHERE cpayment_option = :cpayment_option ";
            $query .= " AND cpayment_settings_added_by = :cpayment_settings_added_by ";
            $this->db->query($query);
            $this->db->bind(':cpayment_option', $data['cpayment_option']);
            $this->db->bind(':cpayment_settings_added_by', $data['cpayment_settings_added_by']);
            return $this->db->single();
        }
        
        public function getUserCPaymentSettings($user_id)
        {
            $query = "SELECT * FROM cpayment_settings ";
            $query .= " WHERE cpayment_settings_added_by = :cpayment_settings_added_by ";
            $query .= " AND cpayment_settings_added_by = :cpayment_settings_added_by ";
            $this->db->query($query);
            $this->db->bind(':cpayment_settings_added_by', $user_id);
            return $this->db->resultSet();
        }
        
        public function updateCPaymentSettings($data)
        {
            $this->db->query('UPDATE cpayment_settings SET cpayment_settings_data=:cpayment_settings_data WHERE cpayment_settings_added_by=:cpayment_settings_added_by AND cpayment_option=:cpayment_option');
// Bind values
            $this->db->bind(':cpayment_settings_data', $data['cpayment_settings_data']);
            $this->db->bind(':cpayment_settings_added_by', $data['cpayment_settings_added_by']);
            $this->db->bind(':cpayment_option', $data['cpayment_option']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addCPaymentSettings($data)
        {
            $this->db->query('INSERT INTO cpayment_settings (cpayment_option, cpayment_settings_added_by, cpayment_settings_data, cpayment_settings_date_added) VALUES(:cpayment_option, :cpayment_settings_added_by, :cpayment_settings_data, :cpayment_settings_date_added)');
// Bind values
            $this->db->bind(':cpayment_option', $data['cpayment_option']);
            $this->db->bind(':cpayment_settings_added_by', $data['cpayment_settings_added_by']);
            $this->db->bind(':cpayment_settings_data', $data['cpayment_settings_data']);
            $this->db->bind(':cpayment_settings_date_added', now());
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCorderStatuses()
        {
            $this->db->query("SELECT * FROM corder_status ORDER BY corder_status_id Desc");
            return $this->db->resultSet();
        }
        
        public function getCorderStatusById($id)
        {
            $this->db->query('SELECT * FROM corder_status WHERE corder_status_id = :corder_status_id');
            $this->db->bind(':corder_status_id', $id);
            return $this->db->single();
        }
        
        public function getCemailTemplates()
        {
            $this->db->query("SELECT * FROM cemail_templates ORDER BY cemail_template_id Desc");
            return $this->db->resultSet();
        }
        
        public function updateCEmailTemplate($data)
        {
            $this->db->query('UPDATE cemail_templates SET cemail_subject=:cemail_subject, cemail_message = :cemail_message WHERE cemail_template_id=:cemail_template_id');
// Bind values
            $this->db->bind(':cemail_subject', $data['cemail_subject']);
            $this->db->bind(':cemail_message', $data['cemail_message']);
            $this->db->bind(':cemail_template_id', $data['cemail_template_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCemailTemplateById($id)
        {
            $this->db->query('SELECT * FROM cemail_templates WHERE cemail_template_id = :cemail_template_id');
            $this->db->bind(':cemail_template_id', $id);
            return $this->db->single();
        }
        
        public function getCShortCodes($cshort_code_is_complete = null)
        {
        	$query = "SELECT * FROM cshort_codes ";
        	if(isset($cshort_code_is_complete)){
				$query .= " WHERE cshort_code_is_complete = :cshort_code_is_complete ";
			}
        	$query .= " ORDER BY cshort_code_id Desc";
            $this->db->query($query);
			// Bind values
			if(isset($cshort_code_is_complete)){
	            $this->db->bind(':cshort_code_is_complete', $cshort_code_is_complete);
			}
            return $this->db->resultSet();
        }
        
        public function updateCShortCode($data)
        {
            $this->db->query('UPDATE cshort_codes SET cshort_code_description=:cshort_code_description WHERE cshort_code_id=:cshort_code_id');
// Bind values
            $this->db->bind(':cshort_code_description', $data['cshort_code_description']);
            $this->db->bind(':cshort_code_id', $data['cshort_code_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }


        //Cart
        public function getCCartById($id)
        {
            $this->db->query('SELECT * FROM ccarts WHERE ccart_id = :ccart_id');
            $this->db->bind(':ccart_id', $id);
            return $this->db->single();
        }

        public function getCCartByAddedBy($id)
        {
            $this->db->query('SELECT * FROM ccarts WHERE ccart_added_by = :ccart_added_by ORDER BY ccart_id Desc');
            $this->db->bind(':ccart_added_by', $id);
            return $this->db->single();
        }
        
        public function addCcart($data)
        {
            $this->db->query('INSERT INTO ccarts (ccart_no, ccart_added_by, ccart_date_added) VALUES(:ccart_no, :ccart_added_by, :ccart_date_added)');
// Bind values
            $this->db->bind(':ccart_no', $data['ccart_no']);
            $this->db->bind(':ccart_added_by', $data['ccart_added_by']);
            $this->db->bind(':ccart_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }

        public function updateCCartColumn($column, $value, $id)
        {
            $this->db->query('UPDATE ccarts SET '.$column.'=:column WHERE ccart_id=:ccart_id');
// Bind values
            $this->db->bind(':column', $value);
            $this->db->bind(':ccart_id', $id);
// Execute
$exec = $this->db->execute();
            if ($exec) {
                return true;
            } else {
                return false;
            }
        }
        
        public function deleteCcart($data)
        {
            $this->db->query('DELETE FROM ccarts WHERE ccart_id=:ccart_id');
// Bind values
            $this->db->bind(':ccart_id', $data['ccart_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCCartItems($id)
        {
            $this->db->query('SELECT * FROM ccart_items WHERE ccart_id = :ccart_id');
            $this->db->bind(':ccart_id', $id);
            return $this->db->resultSet();
        }
        
        public function addCcartItem($data)
        {
            $this->db->query('INSERT INTO ccart_items (ccart_id, citem_id, ccart_item_quantity, ccart_item_date_added) VALUES(:ccart_id, :citem_id, :ccart_item_quantity, :ccart_item_date_added)');
// Bind values
            $this->db->bind(':ccart_id', $data['ccart_id']);
            $this->db->bind(':citem_id', $data['citem_id']);
            $this->db->bind(':ccart_item_quantity', $data['ccart_item_quantity']);
            $this->db->bind(':ccart_item_date_added', now());
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateCcartItem($data)
        {
            $this->db->query('UPDATE ccart_items SET ccart_item_quantity = ccart_item_quantity + 1 WHERE ccart_id=:ccart_id AND citem_id = :citem_id');
// Bind values
            $this->db->bind(':ccart_id', $data['ccart_id']);
            $this->db->bind(':citem_id', $data['citem_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function removeCcartItem($data)
        {
            $this->db->query('DELETE FROM ccart_items WHERE ccart_id=:ccart_id AND citem_id = :citem_id');
// Bind values
            $this->db->bind(':ccart_id', $data['ccart_id']);
            $this->db->bind(':citem_id', $data['citem_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCCartItem($cart_id, $item_id)
        {
            $this->db->query('SELECT * FROM ccart_items WHERE ccart_id = :ccart_id AND citem_id = :citem_id');
            $this->db->bind(':ccart_id', $cart_id);
            $this->db->bind(':citem_id', $item_id);
            return $this->db->single();
        }
        

        public function addCPaymentLink($data)
        {
            $this->db->query('INSERT INTO cpayment_links (cpayment_link_uid, ccart_id, currency, amount, cpayment_link_status_id, cpayment_link_date_added) VALUES(:cpayment_link_uid, :ccart_id, :currency, :amount, :cpayment_link_status_id, :cpayment_link_date_added)');
// Bind values
            $this->db->bind(':cpayment_link_uid', $data['cpayment_link_uid']);
            $this->db->bind(':ccart_id', $data['ccart_id']);
            $this->db->bind(':currency', $data['currency']);
            $this->db->bind(':amount', $data['amount']);
            $this->db->bind(':cpayment_link_status_id', 0);
            $this->db->bind(':cpayment_link_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateCPaymentLink($data)
        {
            $this->db->query('UPDATE cpayment_links SET cpayment_link_status_id = :cpayment_link_status_id WHERE cpayment_link_uid = :cpayment_link_uid');
// Bind values
            $this->db->bind(':cpayment_link_status_id', $data['cpayment_link_status_id']);
            $this->db->bind(':cpayment_link_uid', $data['cpayment_link_uid']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCPaymentLinkByUid($uid)
        {
            $this->db->query('SELECT * FROM cpayment_links WHERE cpayment_link_uid = :cpayment_link_uid');
            $this->db->bind(':cpayment_link_uid', $uid);
            return $this->db->single();
        }
        

        
    }