<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo status_ribbon(user_status($data['assistant']->chat_assistant_status_id)->user_status_colour, label(user_status($data['assistant']->chat_assistant_status_id)->user_status)); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php echo item_nav('edit', 'pencil', 'edit'); ?>
<?php if ($data['assistant']->chat_assistant_id != 1) { ?>
    <?php if ($data['assistant']->chat_assistant_status_id == 1) { ?>
        <?php echo item_nav('deactivate', 'arrow-down', 'deactivate'); ?>
    <?php } elseif (($data['assistant']->chat_assistant_status_id == 3) || ($data['assistant']->chat_assistant_status_id == 2)) { ?>
        <?php echo item_nav('activate', 'arrow-up', 'activate'); ?>
    <?php } ?>
<?php } ?>
<?php echo item_nav('chat_assistant', 'comment', 'chat'); ?>
<?php echo item_nav('delete', 'times', 'delete'); ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>