<?php
    function subscriber_model()
    {
        return new Subscriber;
    }
    
    function subscribers($status = NULL)
    {
        $model = subscriber_model();
        if (isset($status)) {
            $results = $model->getSubscribers($status);
        } else {
            $results = $model->getSubscribers();
        }
        return $results;
    }
    
    function subscriber($subscriber_id)
    {
        $model = subscriber_model();
        return $model->getSubscriberById($subscriber_id);
    }
    
    function subscriber_exists($subscriber_email)
    {
        $model = subscriber_model();
        $row = $model->getSubscriberByEmail($subscriber_email);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }
