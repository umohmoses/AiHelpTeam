<?php
function whatsapp_model()
    {
        return new Whatsapp;
    }
    
    function whatsapp_files($user_id)
    {
        $model = whatsapp_model();
        return $model->getWhatsappFiles($user_id);
    }
    
    function can_send($user_id){
		$model = whatsapp_model();
        return $model->getWhatsappFiles($user_id);
	}
	

function should_send_message($scheduleItem) {
    // Extract the schedule details
    list($type, $day, $startTime, $endTime, $message) = explode(',', $scheduleItem[0]);

    $currentDateTime = new DateTime();
    $currentDay = $currentDateTime->format('l'); // Get the current day of the week (e.g., Monday)
    $currentTime = $currentDateTime->format('H:i'); // Get the current time in HH:MM format

    // Check if it's the right day and time to send the message
    switch ($type) {
        case 'daily':
            return ($currentTime >= $startTime && $currentTime <= $endTime) ? $message : false;;
        case 'weekends':
            return (in_array($currentDay, ['Saturday', 'Sunday']) && ($currentTime >= $startTime && $currentTime <= $endTime)) ? $message : false;
        case 'custom':
            return $currentDay === $day && ($currentTime >= $startTime && $currentTime <= $endTime) ? $message : false;
        case 'specific_date':
            $scheduleDate = DateTime::createFromFormat('Y-m-d', $day);
            return $currentDateTime->format('Y-m-d') === $scheduleDate->format('Y-m-d') && ($currentTime >= $startTime && $currentTime <= $endTime) ? $message : false;
        default:
            return false;
    }
}

function whatsapp_formatted_response_message($action, $id){
    
}

