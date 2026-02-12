<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?><?php echo status_ribbon(user_status($data['subscriber']->subscriber_status_id)->user_status_colour, label(user_status($data['subscriber']->subscriber_status_id)->user_status)); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>