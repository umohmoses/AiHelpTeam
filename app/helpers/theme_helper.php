<?php
    function theme_model()
    {
        return new Theme;
    }
    
    function themes()
    {
        $model = theme_model();
        return $model->getThemes();
    }
    
    function theme($theme_id)
    {
        $model = theme_model();
        return $model->getThemeById($theme_id);
    }