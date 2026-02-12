<div class="sai-d-flex sai-justify-content-between sai-sticky-top ps-0">
    <div class="sai-p-2 angle_left"></div>

    <div class="sai-p-2 sai-text-white">
        <p class="sai-h4 widget_header">
            <?php echo $data['widget_header']; ?></p>
        <p class="sai-h6 widget_header_textarea"><?php echo $data['widget_header_textarea']; ?></p>
    </div>

    <div class="sai-p-2 bars_right"></div>
</div>
<div id="emailModal" class="sai-modal-overlay">
    <div class="sai-modal">
        <!-- Modal content-->
        <div class="sai-modal-content">
            <div class="sai-modal-header">
                <span class="sai-text-dark"></span>
                <button type="button" class="close sai-btn-close" id="closeEmailModal"></button>
            </div>
            <div class="sai-modal-body">
                <div class="sai-mb-3">
                    <label class="sai-form-label sai-text-dark"><?php echo label('email'); ?> *</label>
                    <input type="text"
                           class="sai-form-control" id="email" name="email">
                    <div class="sai-text-danger send_chat_email_error"></div>
                </div>
                <button type="button"
                        class="sai-btn sai-float-end sai-w-100 sai-text-white assistant-box send_chat_email"
                        style="background-color: <?php echo $data['widget_colour']; ?>"><?php echo label('send'); ?></button>
            </div>
        </div>
    </div>
</div>
<div id="endChatModal" class="sai-modal-overlay">
    <div class="sai-modal" id="myModal">
        <!-- Modal content-->
        <div class="sai-modal-content">
            <div class="sai-modal-header">
                <span class="sai-text-dark"></span>
                <button type="button" class="close sai-btn-close" id="closeChatModal"></button>
            </div>
            <div class="sai-modal-body">
                <p class="sai-text-dark"><?php echo label('are_you_sure_you_want_to_end_this_chat'); ?>?</p>
                <button type="button"
                        class="sai-btn sai-float-end sai-w-100 sai-text-white assistant-box end_chat_session"
                        style="background-color: <?php echo $data['widget_colour']; ?>"><?php echo label('end_chat_session'); ?></button>
            </div>
        </div>
    </div>
</div>
</div>