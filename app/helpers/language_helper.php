<?php
    
    function languages()
    {
        $model = new Setting;
        return $model->getLanguages();
    }
    
    function language_by_id($id)
    {
        $model = new Setting;
        return $model->getLanguageById($id);
    }
    
    function language($iso)
    {
        $model = new Setting;
        return $model->getLanguageByIso($iso);
    }
    
    function language_file($iso)
    {
        $language = language($iso);
        if (!empty($language) && file_exists(APPROOT . '/language/' . strtolower($language->language) . '/' . strtolower($language->language) . '.php')) {
            return true;
        } else {
            return false;
        }
    }
    
    function language_file_name($iso)
    {
        $language_file_name = '';
        if (language_file($iso)) {
            $language = language($iso);
            $language_file_name = APPROOT . '/language/' . strtolower($language->language) . '/' . strtolower($language->language) . '.php';
        }
        return $language_file_name;
    }