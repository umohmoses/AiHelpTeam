<?php
    ini_set('session.cookie_httponly', true);
    session_start();

// Flash message helper
    function flash($name = '', $type = '', $message = '', $class = '')
    {
        if (!empty($class)) {
            $class = 'alert alert-' . $class;
        } else {
            $class = 'alert alert-success';
        }
        
        if (!empty($name)) {
            if (!empty($message) && empty($_SESSION[$name])) {
    
                if (!empty($_SESSION[$name . '_class'])) {
                    unset($_SESSION[$name . '_class']);
                }
                
                $_SESSION[$name] = ucfirst(strtolower(label($message)));
                $_SESSION[$name . '_class'] = $class;
            } elseif (empty($message) && !empty($_SESSION[$name])) {
                $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : '';
                echo '<div class="' . $class . '" id="msg-flash">' . $_SESSION[$name] . '</div>';
                unset($_SESSION[$name]);
                unset($_SESSION[$name . '_class']);
            }
        }
    }
    
    function company_id()
    {
        return $_SESSION['company_id'] ?? false;
    }
    
    function user_id()
    {
        if (isset($_SESSION['user_id']) && isset($_SESSION['session_access_token'])) {
            return $_SESSION['user_id'];
        } elseif(validToken()){
        	$model = new User;
        	return $model->getUserByToken(validToken())->user_id;
        } else {
            return false;
        }
    }
    
    function getUserSession()
    {
        $model = new User;
        return $model->getUserSession(user_id());
    }
    
    function isLoggedIn()
    {
        if (user_id() && isset($_SESSION['session_access_token'])) {
            return true;
        } elseif(validToken()){
        	return true;
        } else {
            return false;
        }
    }
    
    function validToken(){
    	$authorization_token = extract_bearer_token();
    	if(isset($authorization_token['status']) && $authorization_token['status']=='error'){
			//echo "Error: ".$authorization_token['message'];
    		return false;
		}elseif(isset($authorization_token['status']) && $authorization_token['status']=='success'){
			$model = new User;
			if($model->getUserByToken($authorization_token['token'])){
				return $authorization_token['token'];
			}else{
				return false;
			}
			return $authorization_token['token'];
		}else{
            return false;
		}
	}
    
    function isSuperAdmin()
    {
        if (user_id() == 1) {
            return true;
        } else {
            return false;
        }
    }
    
    function isUser()
    {
        if (user_id()) {
            return true;
        } else {
            return false;
        }
    }
    
    function token()
    {
        if (user_id()) {
            return $_SESSION['session_access_token'];
        }else{
            return false;
        }
    }
    
    function logout(){
	    // Check if the user session exists
	    //if ((isset($_SESSION['session_access_token']) && isset($_SESSION['user_id'])) || validToken()) {
	        // Delete the user session from the database
			$model = new User;
	        $model->deleteUserSession($_SESSION['session_access_token'] ?? validToken());

	        // Clear session variables
	        unset($_SESSION['company_id']);
	        unset($_SESSION['user_id']);
	        unset($_SESSION['email']);
	        unset($_SESSION['username']);
	        unset($_SESSION['session_access_token']);

	        // Destroy the session
	        session_destroy();
	        
	        // Redirect to the homepage or specified location
	        $isApi = !empty($_GET['api']) && $_GET['api'] === 'true';
    		if ($isApi) {
	            echo json_encode(['status' => 'success', 'message' => 'Successfully logged out']);
	        } else {
	            redirect(''); // Redirect for web requests
	        }
	        exit();
	    //}		
	}
