<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo status_ribbon(item_status($data['collection']->collection_status_id)->item_status_colour, label(item_status($data['collection']->collection_status_id)->item_status_name)); ?>
<?php echo item_nav('collection', 'home', 'details'); ?>
<?php echo item_nav('edit_collection', 'pencil', 'edit'); ?>
<?php echo item_nav('delete_collection', 'close', 'delete'); ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>