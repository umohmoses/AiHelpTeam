<?php $page = 'chat'; ?>
<span class="load">
	<div class="sai-d-flex sai-flex-column g-0">
	    <?php foreach ($data['chat_assistants'] as $assistant) { ?>
            <input type="hidden" name="chat_id" id="chat_id"
                   value="<?php echo !empty(last_chat_by_ip_address(ip_address(), 'assistant', $assistant)) ? last_chat_by_ip_address(ip_address(), 'assistant', $assistant)->chat_id : NULL; ?>"/>
            <input type="hidden" name="user_id" id="user_id"
                   value="<?php echo $data['user']->user_id; ?>"/>
            <div class="sai-mb-3">
				<input type="radio" class="sai-btn-check assistant_next next"
                       id="chat_assistants<?php echo $assistant; ?>" name="chat_assistant_id"
                       value="<?php echo $assistant; ?>|<?php echo !empty(last_chat_by_ip_address(ip_address(), 'assistant', $assistant)) ? last_chat_by_ip_address(ip_address(), 'assistant', $assistant)->chat_id : NULL; ?>">
				<label class="sai-btn sai-w-100 sai-text-white sai-assistant-box"
                       for="chat_assistants<?php echo $assistant; ?>"
                       style="background-color: <?php echo $data['user']->widget_colour; ?>"><span
                            class="sai-fs-4"><?php echo chat_assistant($assistant)->chat_assistant_name; ?><?php echo !empty(last_chat_by_ip_address(ip_address(), 'assistant', $assistant)) ? '(' . count(chat_messages(last_chat_by_ip_address(ip_address(), 'assistant', $assistant)->chat_id)) . ')' : NULL; ?></span><br/>
					<span class="sai-lead sai-fs-6 sai-fw-lighter"><?php echo chat_assistant($assistant)->chat_assistant_profession; ?></span>
				</label>
			</div>
        <?php } ?>
	</div>
</span>


