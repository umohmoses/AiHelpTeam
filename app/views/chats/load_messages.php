<?php foreach ($data['chats'] as $chat) { ?>
    <?php if ($chat->is_bot) { ?>
        <div class="chat-box-wrapper">
            <div class="float-start">
                <div class="chat-box"><?php echo markdown($chat->chat_message); ?></div>
                <small class="opacity-6">
                    <i class="fa-regular fa-clock mr-1"></i>
                    <?php echo time_elapsed_string($chat->chat_message_date_added); ?>
                </small>
            </div>
        </div>
    <?php } ?>
    <?php if (!$chat->is_bot) { ?>
        <div class="chat-box-wrapper chat-box-wrapper-right">
            <div class="float-end">
                <div class="chat-box bg-primary text-white"><?php echo markdown($chat->chat_message); ?></div>
                <small class="opacity-6 float-end">
                    <i class="fa-regular fa-clock me-1"></i>
                    <?php echo time_elapsed_string($chat->chat_message_date_added); ?>
                </small>
            </div>
        </div>
    <?php } ?>
<?php } ?>

