<?php
    $modelsDirectory = APPROOT . '/models';
    
    $modelFiles = glob($modelsDirectory . '/*.php');
    
    foreach ($modelFiles as $modelFile) {
        $modelName = pathinfo($modelFile, PATHINFO_FILENAME);
        $modelClass = $this->model($modelName);
        $this->{strtolower($modelName) . 'Model'} = $modelClass;
    }
