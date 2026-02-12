<?php
    
    class Chat
    {
        private Database $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        /*public function getChats($user_id = NULL)
        {
            $query = "SELECT * FROM chats ";
            if (isset($user_id)) {
                $query .= " WHERE chat_added_by = :chat_added_by ";
            }
            $query .= " ORDER BY chat_id Desc";
            $this->db->query($query);
            if (isset($user_id)) {
                $this->db->bind(':chat_added_by', $user_id);
            }
            return $this->db->resultSet();
        }*/
        
        public function getChats($user_id = NULL)
        {
            $query = "SELECT c.*
FROM chats c
LEFT JOIN (
    SELECT chat_id, MAX(chat_message_date_added) AS latest_message_date
    FROM chat_messages 
    GROUP BY chat_id
) m ON c.chat_id = m.chat_id ";
            if (isset($user_id)) {
                $query .= " WHERE chat_added_by = :chat_added_by ";
            }
            $query .= " ORDER BY m.latest_message_date DESC";
            $this->db->query($query);
            if (isset($user_id)) {
                $this->db->bind(':chat_added_by', $user_id);
            }
            return $this->db->resultSet();
        }
        
        
        public function getWhatsappChats($user_id)
        {
            $query = "SELECT * FROM chats ";
            $query .= " WHERE chat_added_by = :chat_added_by ";
            $query .= " AND source = :source ";
            $query .= " ORDER BY chat_id Desc";
            $this->db->query($query);
            $this->db->bind(':chat_added_by', $user_id);
            $this->db->bind(':source', 'whatsapp');
            return $this->db->resultSet();
        }
        
        public function getInstagramChats($user_id, $field=null)
        {
            $query = "SELECT * FROM chats ";
            $query .= " WHERE chat_added_by = :chat_added_by ";
            $query .= " AND source = :source ";
         if(isset($field)){
            $query .= " AND field = :field ";
        }
            $query .= " ORDER BY chat_id Desc";
            $this->db->query($query);
            $this->db->bind(':chat_added_by', $user_id);
            $this->db->bind(':source', 'instagram');
            if(isset($field)){
                $this->db->bind(':field', $field);
            }
            return $this->db->resultSet();
        }
        
        public function addChat($data)
        {
            $this->db->query('INSERT INTO chats (chat_uid, chat_subject, source, source_id, field, post_id, chat_file_id, widget_id, chat_session_id, visit_id, chat_ip_address, chat_added_by, chat_date_added) VALUES(:chat_uid, :chat_subject, :source, :source_id, :field, :post_id,  :chat_file_id, :widget_id, :chat_session_id, :visit_id, :chat_ip_address, :chat_added_by, :chat_date_added)');
// Bind values
            $this->db->bind(':chat_uid', getOption('chat_prefix') . '-' . uid());
            $this->db->bind(':chat_subject', $data['chat_subject']);
            $this->db->bind(':source', $data['source'] ?? NULL);
            $this->db->bind(':source_id', $data['source_id'] ?? NULL);
            $this->db->bind(':field', $data['field'] ?? NULL);
            $this->db->bind(':post_id', $data['post_id'] ?? NULL);
            $this->db->bind(':chat_file_id', $data['chat_file_id'] ?? NULL);
            $this->db->bind(':widget_id', $data['widget_id'] ?? NULL);
            $this->db->bind(':chat_session_id', $data['chat_session_id'] ?? NULL);
            $this->db->bind(':visit_id', $data['visit_id']);
            $this->db->bind(':chat_ip_address', $data['chat_ip_address'] ?? NULL);
            $this->db->bind(':chat_added_by', $data['chat_added_by']);
            $this->db->bind(':chat_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function nextChatId()
        {
            $this->db->query("SHOW TABLE STATUS LIKE 'chats'");
            $row = $this->db->single();
            return $row->Auto_increment;
        }
        
        public function updateChat($data)
        {
            $this->db->query('UPDATE chats SET chat_subject = :chat_subject WHERE chat_id = :chat_id');
// Bind values
            $this->db->bind(':chat_subject', $data['chat_subject']);
            $this->db->bind(':chat_id', $data['chat_id']);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateChatThreadRunIds($data)
        {
            $this->db->query('UPDATE chats SET thread_id = :thread_id, run_id = :run_id WHERE chat_id = :chat_id');
// Bind values
            $this->db->bind(':thread_id', $data['thread_id']);
            $this->db->bind(':run_id', $data['run_id']);
            $this->db->bind(':chat_id', $data['chat_id']);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function endChatSession($data)
        {
            $this->db->query('UPDATE chats SET chat_date_ended = :chat_date_ended WHERE chat_id = :chat_id');
// Bind values
            $this->db->bind(':chat_date_ended', now());
            $this->db->bind(':chat_id', $data['chat_id']);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateChatCheckout($data)
        {
            $this->db->query('UPDATE chats SET is_checkout = :is_checkout WHERE chat_id = :chat_id');
// Bind values
            $this->db->bind(':is_checkout', $data['is_checkout']);
            $this->db->bind(':chat_id', $data['chat_id']);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function searchChat($data)
        {
            $this->db->query('SELECT * FROM chats WHERE chat_subject LIKE "%' . $data['term'] . '%" ORDER BY chat_id Desc');
            return $this->db->resultSet();
            
        }
        
        public function getLastChat($is_bot = NULL)
        {
            $this->db->query('SELECT * FROM chats ORDER BY chat_id Desc LIMIT 1');
    
            return $this->db->single();
            
        }
        
        public function getChatById($id)
        {
            $this->db->query('SELECT * FROM chats
WHERE chat_id = :chat_id');
            $this->db->bind(':chat_id', $id);
    
            return $this->db->single();
            
        }
        
        public function getChatBySubject($chat_subject, $user_id)
        {
            $this->db->query('SELECT * FROM chats WHERE chat_subject = :chat_subject AND chat_added_by = :chat_added_by');
            $this->db->bind(':chat_subject', $chat_subject);
            $this->db->bind(':chat_added_by', $user_id);
            return $this->db->single();
        }
        
        public function getChatsByVisit($visit_id = NULL)
        {
            $query = "SELECT * FROM chats WHERE visit_id = :visit_id";
            $query .= " ORDER BY chat_id Desc";
            $this->db->query($query);
// Bind values
            $this->db->bind(':visit_id', $visit_id);
            return $this->db->resultSet();
        }
        
        public function getChatsBetweenDates($from_date, $to_date, $user_id = NULL)
        {
            $query = "SELECT * FROM chats WHERE chat_date_added BETWEEN :from_date AND :to_date";
            if (isset($user_id)) {
                $query .= " AND chat_added_by = :chat_added_by";
            }
            $query .= " ORDER BY chat_id Desc";
            $this->db->query($query);
// Bind values
            $this->db->bind(':from_date', $from_date);
            $this->db->bind(':to_date', $to_date);
            if (isset($user_id)) {
                $this->db->bind(':chat_added_by', $user_id);
            }
            return $this->db->resultSet();
        }
        
        public function getChatAssistantsUsage()
        {
            $query = "SELECT COUNT(source_id) as assistant_id_count, source_id FROM chats WHERE source_id != 0 AND source = 'assistant'";
            $query .= " GROUP BY source_id ORDER BY assistant_id_count DESC ";
            $this->db->query($query);
            return $this->db->resultSet();
        }
        
        public function deleteChat($id)
        {
            $this->db->query('DELETE FROM chats WHERE chat_id = :chat_id');
// Bind values
            $this->db->bind(':chat_id', $id);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getChatMessages($chat_id)
        {
            $query = "SELECT * FROM chat_messages ";
            $query .= " WHERE chat_id = :chat_id ";
            $query .= " ORDER BY chat_message_id Asc";
            $this->db->query($query);
            $this->db->bind(':chat_id', $chat_id);
            
            return $this->db->resultSet();
        }
        
        public function addChatMessage($data)
        {
            $this->db->query('INSERT INTO chat_messages (chat_id, is_bot, is_whatsapp_default_message, is_instagram_default_message, assistant_file_id, chat_message, chat_message_added_by, chat_message_date_added) VALUES(:chat_id, :is_bot, :is_whatsapp_default_message, :is_instagram_default_message, :assistant_file_id, :chat_message, :chat_message_added_by, :chat_message_date_added)');
// Bind values
            $this->db->bind(':chat_id', $data['chat_id']);
            $this->db->bind(':is_bot', $data['is_bot']);
            $this->db->bind(':is_whatsapp_default_message', isset($data['is_whatsapp_default_message']) ? $data['is_whatsapp_default_message'] : NULL);
            $this->db->bind(':is_instagram_default_message', isset($data['is_instagram_default_message']) ? $data['is_instagram_default_message'] : NULL);
            $this->db->bind(':assistant_file_id', $data['assistant_file_id']);
            $this->db->bind(':chat_message', $data['message']);
            $this->db->bind(':chat_message_added_by', $data['chat_message_added_by']);
            $this->db->bind(':chat_message_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function getLastChatMessage($is_bot = NULL)
        {
            $query = "SELECT * FROM chat_messages ";
            if (isset($is_bot)) {
                $query .= " WHERE is_bot = 1";
            }
            $query .= " ORDER BY chat_message_id Desc LIMIT 1";
            $this->db->query($query);
            return $this->db->single();
        }
        
        public function getLastChatMessageByChatId($chat_id, $is_bot = NULL)
        {
            $query = "SELECT * FROM chat_messages WHERE chat_id = :chat_id";
            if (isset($is_bot)) {
                $query .= " AND is_bot = 1";
            }else{
				$query .= " AND is_bot is null";
			}
            $query .= " ORDER BY chat_message_id Desc LIMIT 1";

            $this->db->query($query);
			$this->db->bind(':chat_id', $chat_id);
            return $this->db->single();
        }
        
        public function getLastWhatsappChatMessage($chat_id, $default = NULL)
        {
            $query = "SELECT * FROM chat_messages ";
            $query .= " WHERE chat_id = :chat_id";
            if(isset($default)){
				$query .= " AND is_whatsapp_default_message = :is_whatsapp_default_message";
			}
            $query .= " ORDER BY chat_message_id Desc LIMIT 1";
            $this->db->query($query);
            $this->db->bind(':chat_id', $chat_id);
            if(isset($default)){
				$this->db->bind(':is_whatsapp_default_message', $default);
			}
            return $this->db->single();
        }
        
        public function getLastInstagramChatMessage($chat_id, $default = NULL)
        {
            $query = "SELECT * FROM chat_messages ";
            $query .= " WHERE chat_id = :chat_id";
            if(isset($default)){
				$query .= " AND is_instagram_default_message = :is_instagram_default_message";
			}
            $query .= " ORDER BY chat_message_id Desc LIMIT 1";
            $this->db->query($query);
            $this->db->bind(':chat_id', $chat_id);
            if(isset($default)){
				$this->db->bind(':is_instagram_default_message', $default);
			}
            return $this->db->single();
        }
        
        public function deleteChatMessages($id)
        {
            $this->db->query('DELETE FROM chat_messages WHERE chat_id = :chat_id');
// Bind values
            $this->db->bind(':chat_id', $id);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getLastChatBySource($user_id, $source, $source_id)
        {
            $this->db->query('SELECT * FROM chats
WHERE chat_added_by = :chat_added_by AND source = :source AND source_id = :source_id ORDER BY chat_id Desc LIMIT 1');
            $this->db->bind(':chat_added_by', $user_id);
            $this->db->bind(':source', $source);
            $this->db->bind(':source_id', $source_id);
            return $this->db->single();
        }
        
        
        public function getLastChatBySourceOwner($user_id, $source, $source_id)
        {
            $this->db->query('SELECT * FROM chats
WHERE chat_added_by = :chat_added_by AND source = :source AND source_id = :source_id AND visit_id IS NULL AND chat_date_ended IS NULL ORDER BY chat_id Desc LIMIT 1');
            $this->db->bind(':chat_added_by', $user_id);
            $this->db->bind(':source', $source);
            $this->db->bind(':source_id', $source_id);
            return $this->db->single();
        }
        
        public function getLastChatByIpAddress($ip_address, $source = NULL, $source_id = NULL)
        {
            $query = 'SELECT * FROM chats WHERE chat_ip_address = :chat_ip_address ';
            $query .= ' AND chat_date_ended IS NULL ';
            if (isset($source) && isset($source_id)) {
                $query .= ' AND source = :source AND source_id = :source_id ';
            }
            $query .= ' ORDER BY chat_id Desc LIMIT 1';
            $this->db->query($query);
            $this->db->bind(':chat_ip_address', $ip_address);
            if (isset($source) && isset($source_id)) {
                $this->db->bind(':source', $source);
                $this->db->bind(':source_id', $source_id);
            }
            return $this->db->single();
        }
        
        public function getSourceChatsByIpAddress($ip_address, $source = NULL, $source_id = NULL)
        {
            $query = "SELECT * FROM chats ";
            $query .= " WHERE chat_ip_address = :chat_ip_address ";
            if (isset($source) && isset($source_id)) {
                $query .= ' AND source = :source AND source_id = :source_id ';
            }
            $query .= " ORDER BY chat_id Desc";
            $this->db->query($query);
            $this->db->bind(':chat_ip_address', $ip_address);
            if (isset($source) && isset($source_id)) {
                $this->db->bind(':source', $source);
                $this->db->bind(':source_id', $source_id);
            }
            return $this->db->resultSet();
        }
        
        public function getSourceChats($user_id, $source, $source_id, $external_chat = NULL)
        {
            $query = "SELECT * FROM chats ";
            $query .= " WHERE chat_added_by = :chat_added_by ";
            $query .= " AND source = :source ";
            $query .= " AND source_id = :source_id ";
            if (!isset($external_chat)) {
                $query .= " AND chat_ip_address IS NULL ";
            }
            $query .= " ORDER BY chat_id Desc";
            $this->db->query($query);
            $this->db->bind(':chat_added_by', $user_id);
            $this->db->bind(':source', $source);
            $this->db->bind(':source_id', $source_id);
            return $this->db->resultSet();
        }
        
        public function getActiveChat($widget_id, $chat_session_id)
        {
            $query = 'SELECT * FROM chats WHERE widget_id = :widget_id ';
            $query .= ' AND chat_session_id = :chat_session_id ';
            $query .= ' AND chat_date_ended IS NULL ';
            $query .= ' ORDER BY chat_id Desc LIMIT 1';
            $this->db->query($query);
            $this->db->bind(':widget_id', $widget_id);
            $this->db->bind(':chat_session_id', $chat_session_id);
            return $this->db->single();
        }
        
        public function uploadChatFile($filePath, $user_id) {
    // This is just a stub; replace with your real logic if needed.
    if (!file_exists($filePath)) {
        return false;
    }

    // Simulate saving file and returning an ID
    return uniqid('file_');
}

public function assignFileToAssistant($fileId, $user_id, $label = 'default') {
    // This is a stub method – customize it to fit your logic.
    // For now, pretend we saved the file assignment.
    return true;
}
        
        public function addWamid($data)
        {
            $this->db->query('INSERT INTO chat_wamids (chat_wamid) VALUES(:chat_wamid)');
// Bind values
            $this->db->bind(':chat_wamid', $data['chat_wamid']);
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function getChatWamid($wamid)
        {
            $query = "SELECT * FROM chat_wamids WHERE chat_wamid = :chat_wamid";
            $this->db->query($query);
            $this->db->bind(':chat_wamid', $wamid);
            return $this->db->single();
        }

    }