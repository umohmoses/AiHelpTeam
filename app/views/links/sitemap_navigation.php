<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo item_nav('sitemap', 'home', 'details'); ?>
<?php echo !empty(sitemap_link_output_file_ids($data['chat_link']->chat_file_id)) ? item_nav('chat_sitemap', 'comment', 'chat') : NULL; ?>
<?php echo item_nav('delete_sitemap', 'times', 'delete'); ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>