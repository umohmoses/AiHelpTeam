<?php
    
    class Facebook
    {
        private Database $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getFacebookFiles($user_id)
        {
            $this->db->query("SELECT * FROM facebook_files WHERE facebook_file_added_by = :facebook_file_added_by ORDER BY Facebook_file_id Desc");
            $this->db->bind(':facebook_file_added_by', $user_id);
            return $this->db->single();
        }
        
        public function addFacebookFiles($data)
        {
            $this->db->query('INSERT INTO facebook_files (facebook_file_uid, facebook_file_added_by, facebook_file_source_id, facebook_file_date_added) VALUES(:facebook_file_uid, :facebook_file_added_by, :facebook_file_source_id, :facebook_file_date_added)');
// Bind values
            $this->db->bind(':facebook_file_uid', uid());
            $this->db->bind(':facebook_file_added_by', user_id());
            $this->db->bind(':facebook_file_source_id', $data['facebook_file_source_id']);
            $this->db->bind(':facebook_file_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateFacebookFiles($data)
        {
            $this->db->query('UPDATE facebook_files SET facebook_file_source_id = :facebook_file_source_id WHERE facebook_file_id=:facebook_file_id');
// Bind values
            $this->db->bind(':facebook_file_source_id', $data['facebook_file_source_id']);
            $this->db->bind(':facebook_file_id', $data['facebook_file_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateFacebookFilesVS($data)
        {
            $this->db->query('UPDATE facebook_files SET vector_store_id = :vector_store_id, assistant_id = :assistant_id, chat_instructions = :chat_instructions WHERE facebook_file_id=:facebook_file_id');
// Bind values
            $this->db->bind(':vector_store_id', $data['vector_store_id']);
            $this->db->bind(':assistant_id', $data['assistant_id']);
            $this->db->bind(':chat_instructions', $data['chat_instructions']);
            $this->db->bind(':facebook_file_id', $data['facebook_file_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getFacebookFilesById($id)
        {
            $this->db->query('SELECT * FROM facebook_files WHERE Facebook_file_id = :Facebook_file_id');
            $this->db->bind(':Facebook_file_id', $id);
            return $this->db->single();
        }
        
        
    }