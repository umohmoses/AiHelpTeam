<?php
    function markdown($string)
    {
        require APPROOT . '/third_party/parsedown/vendor/autoload.php';
        // Convert Markdown to HTML using Parsedown
	    $Parsedown = new Parsedown();
	    $html_content = $Parsedown->text($string);
        return $html_content;
	}