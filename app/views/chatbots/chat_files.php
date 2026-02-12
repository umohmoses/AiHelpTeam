<div class="row">
    <?php foreach ($data['chat_files'] as $chat_file) {
        if ($chat_file->chat_file_output_status == 'processed') {
        	$user_chat_files = isset($data['widget_id']) ? widget($data['widget_id'])->user_chat_files : user(user_id())->user_chat_files;
        	$user_chat_files_array = !empty($user_chat_files) ? json_decode($user_chat_files) : array();
        	
        	$user_whatsapp_files = !empty(whatsapp_files(user_id())) ? json_decode(whatsapp_files(user_id())->whatsapp_file_source_id) : array();
        	
        	if($data['new_widget']==1){
        		$files_array = array();
			}elseif(isset($data['widget_id'])){
        		$files_array = $user_chat_files_array;
			}else{
        		$files_array = $user_whatsapp_files;
			}
        ?>
            <div class="col-sm-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="user_chat_files[]"
                           id="chat_files<?php echo $chat_file->chat_file_id; ?>"
                           value="<?php echo $chat_file->chat_file_id; ?>" <?php if (in_array($chat_file->chat_file_id, $files_array)) {
                        echo 'checked';
                    } ?>>
                    <label class="form-check-label"
                           for="chat_files<?php echo $chat_file->chat_file_id; ?>">
                        <?php echo $chat_file->chat_file; ?> (<?php echo customFileSize($chat_file->chat_file_size); ?>
                        )
                    </label>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>