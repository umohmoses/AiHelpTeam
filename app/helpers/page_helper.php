<?php
    function page_model()
    {
        return new Page;
    }
    
    function pages()
    {
        $model = page_model();
        return $model->getPages();
    }
    
    function page($page_id)
    {
        $model = page_model();
        return $model->getPageById($page_id);
    }
    
    function page_by_slug($page)
    {
        $model = page_model();
        return $model->getPageBySlug($page);
    }
    
    function page_exists($page)
    {
        $model = page_model();
        $row = $model->getPageByTitle($page);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }
    
    function reserved_pages()
    {
        return array('faq', 'use-cases');
    }


