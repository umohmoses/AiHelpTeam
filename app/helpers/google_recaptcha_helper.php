<?php
    function google_recaptcha_settings()
    {
        $model = new Setting;
        return $model->getGoogleRecaptchaSettings();
    }
    
    
    function google_recaptcha($secretKey)
    {
        
        // Validate reCAPTCHA box
        if (isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])) {
            
            $getResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secretKey . '&response=' . $_POST['g-recaptcha-response']);
            $responseData = json_decode($getResponse);
            
        } else {
            $responseData = '';
        }
        
        return $responseData;
        
    }
