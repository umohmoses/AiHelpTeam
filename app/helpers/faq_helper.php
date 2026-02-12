<?php
    function faq_model()
    {
        return new Faq;
    }
    
    function faqs()
    {
        $model = faq_model();
        return $model->getFaqs();
    }
    
    function faq($faq_id)
    {
        $model = faq_model();
        return $model->getFaqById($faq_id);
    }


