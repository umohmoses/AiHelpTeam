<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo status_ribbon(item_status($data['page']->page_status_id)->item_status_colour, label(item_status($data['page']->page_status_id)->item_status_name)); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php echo item_nav('edit', 'pencil', 'edit'); ?>
<?php echo item_nav('delete', 'close', 'delete'); ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>