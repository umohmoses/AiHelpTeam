<ul class="nav flex-column">
    <li class="nav-item new_chat"></li>
    <?php foreach (source_chats(user_id(), $data['source'], $data['source_id']) as $key => $chat) { ?>
        <li class="nav-item">
            <button type="button" tabindex="0" class="dropdown-item sidebar-message"
                    id="item<?php echo $chat->chat_id; ?>">
                <div class="widget-content p-0">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left me-3">
                            <div class="avatar-icon-wrapper">
                                <div class="badge badge-bottom badge-success badge-dot badge-dot-lg">
                                </div>
                                <div class="avatar-icon">
                                    <i class="fa-solid fa-user fa-2x pe-2"></i>
                                </div>
                            </div>
                        </div>
                        <div class="widget-content-left">
                            <div class="widget-heading">
                                <?php echo $chat->chat_subject; ?>
                            </div>
                            <div class="widget-subheading"><?php echo count(chat_messages($chat->chat_id)); ?><?php echo label('messages'); ?>
                            </div>
                        </div>
                        <span class="widget-content-right" id="<?php echo $chat->chat_subject ?>">
<input type="hidden" name="edit_chat_id" id="edit_chat_id" value="<?php echo $chat->chat_id; ?>"/>
                    <a data-bs-toggle="modal" data-bs-target="#edit_class_modal"
                       class="btn btn-transparent btn-xs edit_chat" aria-label="edit" data-bs-original-title="edit"><i
                                class="fa fa-pencil fa-"></i></a><br/>
                    <?php echo fa_link('chats', 'delete', $chat->chat_id, 'times'); ?>
                    
</span>
                    </div>
                </div>
            </button>
        </li>
    <?php } ?>
</ul>