<?php $page = 'chat'; ?>
<?php
// SAFE WIDGET OBJECT PATCH
$widgetObj = (!empty($data['widget']) && is_object($data['widget']))
    ? $data['widget']
    : (object)[
        'widget_id' => null,
        'user_chat_instructions' => '',
        'user_bots' => null,
        'user_trained_model' => null
    ];

$data['widget'] = $widgetObj;

// Ensure user object exists
if (empty($data['user']) || !is_object($data['user'])) {
    $data['user'] = (object)[
        'user_id' => null,
        'user_uid' => null
    ];
}
?>

<div class="sai-d-flex sai-flex-column g-0">
    <div class="sai-chat-wrapper sai-overflow-auto">
        <?php if ($data['message'] == 'success') { ?>
            <input type="hidden" name="chat_session_id" id="chat_session_id"/>
            <input type="hidden" name="chat_id" id="chat_id"
                   value="<?php echo (isset($_SESSION['chat_session_id']) && !empty(active_chat($data['widget']->widget_id, $_SESSION['chat_session_id']))) ? active_chat($data['widget']->widget_id, $_SESSION['chat_session_id'])->chat_id : NULL; ?>"/>
            <textarea style="display: none;" name="chat_file_id" id="chat_file_id"><?php echo widget_chat_source($data['widget']->widget_id)['file_id']; ?></textarea>
            <textarea style="display: none;" name="assistant_file_id" id="assistant_file_id"><?php echo widget_chat_source($data['widget']->widget_id)['file_output_id']; ?></textarea>
            <input type="hidden" name="chat_assistant_id" id="chat_assistant_id"
                   value="<?php echo !empty($data['widget']->user_bots) ? $data['widget']->user_bots : NULL; ?>"/>
            <input type="hidden" name="finetune_id" id="finetune_id"
                   value="<?php echo !empty($data['widget']->user_trained_model) ? $data['widget']->user_trained_model : NULL; ?>"/>
            <input type="hidden" name="widget_id" id="widget_id"
                   value="<?php echo $data['widget']->widget_id; ?>"/>
            <input type="hidden" name="chat_instructions" id="chat_instructions"
                   value="<?php echo $data['widget']->user_chat_instructions; ?>"/>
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



