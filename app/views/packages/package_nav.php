<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php echo item_nav('edit', 'pencil', 'edit'); ?>
<?php echo item_nav('delete', 'close', 'delete'); ?>
<?php echo item_nav('subscribe', 'dollar', 'offline_payment'); ?>
<?php if($data['package']->is_private){
	  	echo item_nav('users', 'users', 'private_users');
} ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>