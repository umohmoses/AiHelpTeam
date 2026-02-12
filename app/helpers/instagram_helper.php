<?php
function instagram_model()
    {
        return new Instagram;
    }
    
    function instagram_files($user_id)
    {
        $model = instagram_model();
        return $model->getInstagramFiles($user_id);
    }
    
    function instagram_user($igsid)
    {
        $model = instagram_model();
        return $model->getInstagramUserByIgSId($igsid);
    }
    
    function instagram_media($mediaid)
    {
        $model = instagram_model();
        return $model->getInstagramMedia($mediaid);
    }

