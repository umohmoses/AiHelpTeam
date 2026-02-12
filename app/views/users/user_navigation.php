<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php if ($data['user']->user_id != 1) { ?>
    <?php if ($data['user']->user_id != user_id()) { ?>
        <?php if ($data['user']->user_status_id == 1) { ?>
            <?php echo item_nav('deactivate', 'arrow-down', 'deactivate'); ?>
        <?php } elseif (($data['user']->user_status_id == 3) || ($data['user']->user_status_id == 2)) { ?>
            <?php echo item_nav('activate', 'arrow-up', 'activate'); ?>
        <?php } ?>
    <?php } ?>
<?php } ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>