<?php
    function newsletter_model()
    {
        return new Newsletter;
    }
    
    function newsletters()
    {
        $model = newsletter_model();
        return $model->getNewsletters();
    }
    
    function newsletter($newsletter_id)
    {
        $model = newsletter_model();
        return $model->getNewsletterById($newsletter_id);
    }
