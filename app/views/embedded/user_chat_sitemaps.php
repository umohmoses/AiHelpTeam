<?php $page = 'chat'; ?>
<div class="sai-d-flex sai-flex-column g-0">
    <div class="sai-chat-wrapper sai-overflow-auto">
        <?php if ($data['message'] == 'success') { ?>
            <input type="hidden" name="chat_id" id="chat_id"
                   value="<?php echo !empty(last_chat_by_ip_address(ip_address())) ? last_chat_by_ip_address(ip_address())->chat_id : NULL; ?>"/>
            <input type="hidden" name="chat_file_id" id="chat_file_id"
                   value="<?php echo $data['user']->user_chat_links; ?>"/>
            <input type="hidden" name="assistant_file_id" id="assistant_file_id"
                   value="<?php echo sitemap_link_output_file_ids($data['user']->user_chat_sitemaps); ?>"/>
            <input type="hidden" name="chat_instructions" id="chat_instructions"
                   value="<?php echo $data['user']->user_chat_instructions; ?>"/>
            <input type="hidden" name="user_id" id="user_id"
                   value="<?php echo $data['user']->user_id; ?>"/>
            <input type="hidden" name="user_uid" id="user_uid"
                   value="<?php echo $data['user']->user_uid; ?>"/>
            <input type="hidden" name="assistant_id" id="assistant_id"/>
            <input type="hidden" name="thread_id" id="thread_id"/>
            <input type="hidden" name="run_id" id="run_id"/>
            <span class="assistant_description" id="assistant_description"></span>

            <span class="sai-load-messages" id="load_messages"></span>

            <span class="load_new_message"></span>

            <div class="sai-chat-box-wrapper">
                <div class="sai-row g-0">
                    <div class="sai-col-sm-12">
                        <div class="bot" style="display: none">
                            <div class="sai-chat-box">
                                <div class="chat-bubble">

                                </div>
                                <div id="typewriter"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <span class="completion_result"></span>
            <span class="tool_calls"></span>
        <?php } else {
            echo $data['message'];
        } ?>
    </div>
</div>



