<?php
// Error reporting
    error_reporting(E_ALL);

// DB Params
    define('DB_HOST', 'YOUR_DATABASE_HOST');
    define('DB_USER', 'YOUR_DATABASE_USER');
    define('DB_PASS', 'YOUR_DATABASE_PASSWORD');
    define('DB_NAME', 'YOUR_DATABASE_NAME');

// System Root
    define('SYSTEMROOT', dirname(dirname(dirname(__FILE__))));
// App Root
    define('APPROOT', dirname(dirname(__FILE__)));
// URL Root
    define('URLROOT', 'YOUR_URLROOT');

// Defined folders
//Default images public folder
    define('DEFAULT_IMAGES_FOLDER', DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'template' . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR);
//Uploads folder
    define('UPLOADS_FOLDER', DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR);
// Database folder
    define('DATABASE_FOLDER', DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR);
// Logs folder
    define('LOGS_FOLDER', DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR);
// Media folder
    define('MEDIA_FOLDER', DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'media' . DIRECTORY_SEPARATOR);
// Documents folder
    define('DOCUMENTS_FOLDER', DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'documents' . DIRECTORY_SEPARATOR);
// Updates folder
    define('UPDATES_FOLDER', DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'updates' . DIRECTORY_SEPARATOR);