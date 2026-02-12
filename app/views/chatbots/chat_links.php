<div class="row">
    <?php foreach ($data['chat_links'] as $chat_link) {
        if ($chat_link->chat_file_output_status == 'processed') {
            ?>
            <div class="col-sm-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="user_chat_links"
                           id="chat_links<?php echo $chat_link->chat_file_id; ?>"
                           value="<?php echo $chat_link->chat_file_id; ?>" <?php if ($chat_link->chat_file_id == (isset($data['widget_id']) ? widget($data['widget_id']) : user(user_id()))->user_chat_links) {
                        echo 'checked';
                    } ?>>
                    <label class="form-check-label"
                           for="chat_links<?php echo $chat_link->chat_file_id; ?>">
                        <?php echo $chat_link->chat_link; ?>
                    </label>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>