<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo status_ribbon(ticket_status($data['ticket']->ticket_status_id)->ticket_status_colour, label(ticket_status($data['ticket']->ticket_status_id)->ticket_status_name)); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>