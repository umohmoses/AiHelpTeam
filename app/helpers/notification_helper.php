<?php
    function notification_model()
    {
        return new Notification;
    }
    
    function notifications(){
    	$model = notification_model();
		return $model->getNotifications();
	}
    
    function notificationToUser($notification, $to_user, $link, $is_whatsapp=NULL)
    {
        $model = notification_model();
        if(isset($is_whatsapp)){
            $insert = $model->addNotification($notification, $to_user, $link, $is_whatsapp);
        }else{
            $insert = $model->addNotification($notification, $to_user, $link);
        }
        if ($insert) {
            return true;
        }else{
            return false;
        }
    }
    
    function getUnreadNotifications($is_whatsapp = NULL)
    {
        $model = notification_model();
        if(isset($is_whatsapp)){
            return $model->getUnreadNotifications($is_whatsapp);
        }else{
            return $model->getUnreadNotifications();
        }
    }
    
    function mark_notification_as_read($notification_id)
    {
        $model = notification_model();
        return $model->markNotificationAsRead($notification_id);
    }












