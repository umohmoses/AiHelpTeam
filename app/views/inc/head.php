<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title><?php echo company(1)->company_name; ?></title>
    <meta name="viewport"
          content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no"/>
    <link rel="icon" type="image/x-icon"
          href="<?php echo faviconPath(company(1)->company_website_favicon); ?>">
    <meta name="description" content="<?php echo company(1)->company_name; ?>">

    <meta name="msapplication-tap-highlight" content="no">

    <link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/bootstrap/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/bootstrap-select/css/bootstrap-select.css">
    <link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/perfect-scrollbar/perfect-scrollbar.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/jquery-ui/jquery-ui.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/dropzone/dropzone.css">
    <link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/highlight/highlight.dark.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/assets/css/styles.css">
    
    <?php echo getOption('google_font_link'); ?>
</head>