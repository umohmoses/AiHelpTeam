<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php echo item_nav('upload_for_finetuning', 'cloud-arrow-up', 'upload_for_finetuning'); ?>
<?php echo item_nav('finetune', 'microchip', 'finetune'); ?>
<?php echo !empty($data['finetune']->finetune_job_output_model) ? item_nav('chat_trained_model', 'comment', 'chat') : NULL; ?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>
<?php echo card_div(); ?>