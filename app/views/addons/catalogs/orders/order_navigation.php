<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo status_ribbon(corder_status($data['order']->corder_status_id)->corder_status_colour, label(corder_status($data['order']->corder_status_id)->corder_status_name)); ?>
<?php echo item_nav('order', 'home', 'details'); ?>
<?php if($data['order']->corder_status_id===1){ ?>
<?php echo item_nav('fulfill_order', 'check', 'fulfill'); ?>
<?php echo item_nav('cancel_order', 'close', 'cancel'); ?>
<?php } ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>