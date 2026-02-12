<?php
    
    class Instagram
    {
        private Database $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getInstagramFiles($user_id)
        {
            $this->db->query("SELECT * FROM instagram_files WHERE instagram_file_added_by = :instagram_file_added_by ORDER BY Instagram_file_id Desc");
            $this->db->bind(':instagram_file_added_by', $user_id);
            return $this->db->single();
        }
        
        public function addInstagramFiles($data)
        {
            $this->db->query('INSERT INTO instagram_files (instagram_file_uid, instagram_file_added_by, instagram_file_source_id, instagram_file_date_added) VALUES(:instagram_file_uid, :instagram_file_added_by, :instagram_file_source_id, :instagram_file_date_added)');
// Bind values
            $this->db->bind(':instagram_file_uid', uid());
            $this->db->bind(':instagram_file_added_by', user_id());
            $this->db->bind(':instagram_file_source_id', $data['instagram_file_source_id']);
            $this->db->bind(':instagram_file_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }

        public function updateInstagramFiles($data)
        {
            $this->db->query('UPDATE instagram_files SET instagram_file_source_id = :instagram_file_source_id WHERE instagram_file_id=:instagram_file_id');
// Bind values
            $this->db->bind(':instagram_file_source_id', $data['instagram_file_source_id']);
            $this->db->bind(':instagram_file_id', $data['instagram_file_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateInstagramFilesVS($data)
        {
            $this->db->query('UPDATE instagram_files SET vector_store_id = :vector_store_id, assistant_id = :assistant_id, chat_instructions = :chat_instructions WHERE instagram_file_id=:instagram_file_id');
// Bind values
            $this->db->bind(':vector_store_id', $data['vector_store_id']);
            $this->db->bind(':assistant_id', $data['assistant_id']);
            $this->db->bind(':chat_instructions', $data['chat_instructions']);
            $this->db->bind(':instagram_file_id', $data['instagram_file_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getInstagramFilesById($id)
        {
            $this->db->query('SELECT * FROM instagram_files WHERE Instagram_file_id = :Instagram_file_id');
            $this->db->bind(':Instagram_file_id', $id);
            return $this->db->single();
        }
        
        public function addInstagramUser($data)
        {
            $this->db->query('INSERT INTO instagram_users (instagram_user_igsid, instagram_user_name, instagram_user_username, instagram_user_date_added) VALUES(:instagram_user_igsid, :instagram_user_name, :instagram_user_username, :instagram_user_date_added)');
// Bind values
            $this->db->bind(':instagram_user_igsid', $data['instagram_user_igsid']);
            $this->db->bind(':instagram_user_name', $data['instagram_user_name']);
            $this->db->bind(':instagram_user_username', $data['instagram_user_username']);
            $this->db->bind(':instagram_user_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function getInstagramUserByIgSId($id)
        {
            $this->db->query('SELECT * FROM instagram_users WHERE instagram_user_igsid = :instagram_user_igsid');
            $this->db->bind(':instagram_user_igsid', $id);
            return $this->db->single();
        }

        public function addInstagramMedia($data)
        {
            $this->db->query('INSERT INTO instagram_media (instagram_media_mediaid, instagram_media_type, instagram_media_url, instagram_media_owner, instagram_media_permalink, instagram_media_caption, instagram_media_date_added) VALUES(:instagram_media_mediaid, :instagram_media_type, :instagram_media_url, :instagram_media_owner, :instagram_media_permalink, :instagram_media_caption, :instagram_media_date_added)');
// Bind values
            $this->db->bind(':instagram_media_mediaid', $data['instagram_media_mediaid']);
            $this->db->bind(':instagram_media_type', $data['instagram_media_type']);
            $this->db->bind(':instagram_media_url', $data['instagram_media_url']);
            $this->db->bind(':instagram_media_owner', $data['instagram_media_owner']);
            $this->db->bind(':instagram_media_permalink', $data['instagram_media_permalink']);
            $this->db->bind(':instagram_media_caption', $data['instagram_media_caption']);
            $this->db->bind(':instagram_media_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }

        public function getInstagramMedia($id)
        {
            $this->db->query('SELECT * FROM instagram_media WHERE instagram_media_mediaid = :instagram_media_mediaid');
            $this->db->bind(':instagram_media_mediaid', $id);
            return $this->db->single();
        }
        
        
    }