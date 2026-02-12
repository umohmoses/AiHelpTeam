<div class="modal_contents">
    <form action="<?php echo URLROOT; ?>/chats/edit/<?php echo $data['chat']->chat_id; ?>"
          method="post" autocomplete="off" enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label><?php echo label('subject'); ?></label>
            <input type="text" id="chat_subject" name="chat_subject"
                   value="<?php echo $data['chat']->chat_subject; ?>" class="form-control"
                   required/>
        </div>
        <div class="form-group mb-3">
            <button class="btn btn-primary btn-wide float-end" type="submit">
                <?php echo label('update_chat_subject'); ?>
            </button>
        </div>
    </form>
</div>
