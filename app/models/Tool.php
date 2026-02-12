<?php
class Tool {
private $db;

public function __construct(){
$this->db = new Database;
}

        public function getTools($user_id=NULL)
        {
        	$query = "SELECT * FROM tools ";
        	if(isset($user_id)){
				$query .= " WHERE tool_added_by = :tool_added_by ";
			}
        	$query .= " ORDER BY tool_id Desc";
            $this->db->query($query);
        	if(isset($user_id)){
				$this->db->bind(':tool_added_by', $user_id);
			}
            return $this->db->resultSet();
        }
        
        public function addTool($data)
        {
            $this->db->query('INSERT INTO tools (tool_added_by, tool_name, tool_description, tool_message, tool_endpoint_url, tool_endpoint_authorization, tool_endpoint_method, tool_endpoint_content_type, tool_date_added) VALUES(:tool_added_by, :tool_name, :tool_description, :tool_message, :tool_endpoint_url, :tool_endpoint_authorization, :tool_endpoint_method, :tool_endpoint_content_type, :tool_date_added)');
// Bind values
            $this->db->bind(':tool_added_by', user_id());
            $this->db->bind(':tool_name', $data['tool_name']);
            $this->db->bind(':tool_description', $data['tool_description']);
            $this->db->bind(':tool_message', $data['tool_message']);
            $this->db->bind(':tool_endpoint_url', $data['tool_endpoint_url']);
            $this->db->bind(':tool_endpoint_authorization', $data['tool_endpoint_authorization']);
            $this->db->bind(':tool_endpoint_method', $data['tool_endpoint_method']);
            $this->db->bind(':tool_endpoint_content_type', $data['tool_endpoint_content_type']);
            $this->db->bind(':tool_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateTool($data)
        {
            $this->db->query('UPDATE tools SET tool_name=:tool_name, tool_description=:tool_description, tool_message=:tool_message, tool_endpoint_url=:tool_endpoint_url, tool_endpoint_authorization=:tool_endpoint_authorization, tool_endpoint_method=:tool_endpoint_method, tool_endpoint_content_type=:tool_endpoint_content_type WHERE tool_id=:tool_id');
// Bind values

            $this->db->bind(':tool_name', $data['tool_name']);
            $this->db->bind(':tool_description', $data['tool_description']);
            $this->db->bind(':tool_message', $data['tool_message']);
            $this->db->bind(':tool_endpoint_url', $data['tool_endpoint_url']);
            $this->db->bind(':tool_endpoint_authorization', $data['tool_endpoint_authorization']);
            $this->db->bind(':tool_endpoint_method', $data['tool_endpoint_method']);
            $this->db->bind(':tool_endpoint_content_type', $data['tool_endpoint_content_type']);
            $this->db->bind(':tool_id', $data['tool_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getToolById($id)
        {
            $this->db->query('SELECT * FROM tools
WHERE tool_id = :tool_id');
            $this->db->bind(':tool_id', $id);
            return $this->db->single();
        }
        
        public function getToolByName($tool_name)
        {
            $this->db->query('SELECT * FROM tools WHERE tool_name = :tool_name');
            $this->db->bind(':tool_name', $tool_name);
            //$this->db->bind(':tool_added_by', $user_id);
            return $this->db->single();
        }
        
        public function deleteTool($id)
        {
            $this->db->query('DELETE FROM tools WHERE tool_id = :tool_id');
// Bind values
            $this->db->bind(':tool_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getToolFields($tool_id)
        {
            $this->db->query('SELECT * FROM tool_fields WHERE tool_id = :tool_id');
            $this->db->bind(':tool_id', $tool_id);
            return $this->db->resultSet();
        }
        
        public function addToolField($data)
        {
            $this->db->query('INSERT INTO tool_fields (tool_id, tool_field_name, tool_field_label, tool_field_type, tool_field_placeholder, tool_field_required, tool_field_options) VALUES(:tool_id, :tool_field_name, :tool_field_label, :tool_field_type, :tool_field_placeholder, :tool_field_required, :tool_field_options)');
// Bind values
            $this->db->bind(':tool_id', $data['tool_id']);
            $this->db->bind(':tool_field_name', $data['tool_field_name']);
            $this->db->bind(':tool_field_label', $data['tool_field_label']);
            $this->db->bind(':tool_field_type', $data['tool_field_type']);
            $this->db->bind(':tool_field_placeholder', $data['tool_field_placeholder']);
            $this->db->bind(':tool_field_required', $data['tool_field_required']);
            $this->db->bind(':tool_field_options', $data['tool_field_options']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateToolField($data)
        {
            $this->db->query('UPDATE tool_fields SET tool_field_name=:tool_field_name, tool_field_label=:tool_field_label, tool_field_type = :tool_field_type, tool_field_placeholder = :tool_field_placeholder, tool_field_required=:tool_field_required, tool_field_options = :tool_field_options WHERE tool_field_id=:tool_field_id');
// Bind values
            $this->db->bind(':tool_field_name', $data['tool_field_name']);
            $this->db->bind(':tool_field_label', $data['tool_field_label']);
            $this->db->bind(':tool_field_type', $data['tool_field_type']);
            $this->db->bind(':tool_field_placeholder', $data['tool_field_placeholder']);
            $this->db->bind(':tool_field_required', $data['tool_field_required']);
            $this->db->bind(':tool_field_options', $data['tool_field_options']);
            $this->db->bind(':tool_field_id', $data['tool_field_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateToolFieldOption($data)
        {
            $this->db->query('UPDATE tool_fields SET tool_field_options = :tool_field_options WHERE tool_field_id=:tool_field_id');
// Bind values
            $this->db->bind(':tool_field_options', $data['tool_field_options']);
            $this->db->bind(':tool_field_id', $data['tool_field_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getToolFieldById($id)
        {
            $this->db->query('SELECT * FROM tool_fields
WHERE tool_field_id = :tool_field_id');
            $this->db->bind(':tool_field_id', $id);
            return $this->db->single();
        }
        
        public function deleteToolField($id)
        {
            $this->db->query('DELETE FROM tool_fields WHERE tool_field_id = :tool_field_id');
// Bind values
            $this->db->bind(':tool_field_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getToolFieldTypes()
        {
            $this->db->query('SELECT * FROM tool_field_types');
            return $this->db->resultSet();
        }
        
        public function getToolProperties($tool_id)
        {
            $this->db->query('SELECT * FROM tool_properties WHERE tool_id = :tool_id');
            $this->db->bind(':tool_id', $tool_id);
            return $this->db->resultSet();
        }
        
        public function addToolProperty($data)
        {
            $this->db->query('INSERT INTO tool_properties (tool_id, tool_property, tool_property_type, tool_property_required, tool_property_description, tool_property_enum) VALUES(:tool_id, :tool_property, :tool_property_type, :tool_property_required, :tool_property_description, :tool_property_enum)');
// Bind values
            $this->db->bind(':tool_id', $data['tool_id']);
            $this->db->bind(':tool_property', $data['tool_property']);
            $this->db->bind(':tool_property_type', $data['tool_property_type']);
            $this->db->bind(':tool_property_required', $data['tool_property_required']);
            $this->db->bind(':tool_property_description', $data['tool_property_description']);
            $this->db->bind(':tool_property_enum', $data['tool_property_enum']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateToolProperty($data)
        {
            $this->db->query('UPDATE tool_properties SET tool_id=:tool_id, tool_property=:tool_property, tool_property_type = :tool_property_type, tool_property_required = :tool_property_required, tool_property_description=:tool_property_description, tool_property_enum = :tool_property_enum WHERE tool_property_id=:tool_property_id');
// Bind values
            $this->db->bind(':tool_id', $data['tool_id']);
            $this->db->bind(':tool_property', $data['tool_property']);
            $this->db->bind(':tool_property_type', $data['tool_property_type']);
            $this->db->bind(':tool_property_required', $data['tool_property_required']);
            $this->db->bind(':tool_property_description', $data['tool_property_description']);
            $this->db->bind(':tool_property_enum', $data['tool_property_enum']);
            $this->db->bind(':tool_property_id', $data['tool_property_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getToolPropertyById($id)
        {
            $this->db->query('SELECT * FROM tool_properties
WHERE tool_property_id = :tool_property_id');
            $this->db->bind(':tool_property_id', $id);
            return $this->db->single();
        }
        
        public function deleteToolproperty($id)
        {
            $this->db->query('DELETE FROM tool_properties WHERE tool_property_id = :tool_property_id');
// Bind values
            $this->db->bind(':tool_property_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getToolPropertyTypes()
        {
            $this->db->query('SELECT * FROM tool_property_types');
            return $this->db->resultSet();
        }




}