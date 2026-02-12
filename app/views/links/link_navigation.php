<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php echo item_nav('upload_for_chat', 'cloud-arrow-up', 'upload_for_chat'); ?>
<?php echo !empty(chat_file($data['chat_link']->chat_file_id)->chat_file_output_id) ? item_nav('chat_link', 'comment', 'chat') : NULL; ?>
<?php echo item_nav('delete', 'times', 'delete'); ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>