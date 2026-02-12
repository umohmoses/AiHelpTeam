<?php $page = 'instagram_files'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<form action="<?php echo URLROOT; ?>/instagrams/files" method="post"
      autocomplete="off" enctype="multipart/form-data">
    <div class="row">
    <div class="col-sm-6">
    <div class="card mb-3">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label"><?php echo label('chat_instructions'); ?> <span
                            class="symbol required"></span></label>
                <textarea
                        class="form-control" id="chat_instructions"
                        name="chat_instructions"><?php echo $data['instagram_files']->chat_instructions ?? NULL; ?></textarea>
            </div>
            <label class="form-label"><?php echo label('use'); ?> <span
                        class="symbol required"></span></label>
            <div class="mb-3">
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input chatbot_options" id="chat_files"
                           name="chatbot_options" value="chat_files" checked>
                    <label class="form-check-label"
                           for="chat_files"><?php echo label('chat_files'); ?></label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input chatbot_options" id="chat_links"
                           name="chatbot_options"
                           value="chat_links">
                    <label class="form-check-label"
                           for="chat_links"><?php echo label('chat_links'); ?></label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input chatbot_options" id="chat_sitemaps"
                           name="chatbot_options"
                           value="chat_sitemaps">
                    <label class="form-check-label"
                           for="chat_sitemaps"><?php echo label('chat_sitemaps'); ?></label>
                </div>
            </div>
            <span id="response"></span>
        </div>
    </div>
    </div>
    
    <div class="col-sm-6">
        <div class="card mb-3">
                <div class="card-header"><?php echo label('tools'); ?> <span class="badge text-bg-secondary"><?php echo label('inbuilt_tools'); ?></span></div>
                <div class="card-body">
                    <?php foreach(array_merge(tools(user_id()), tools(1)) as $tool){ ?>
                        <div class="form-check form-check-inline">
                            <input type="checkbox" class="form-check-input tool_name"
                                id="<?php echo $tool->tool_name; ?>" name="whatsapp_tools[]"
                                value="<?php echo $tool->tool_id; ?>" <?php if(!empty($data['user']->whatsapp_tools) && in_array($tool->tool_id, json_decode($data['user']->whatsapp_tools))){ echo "checked"; } ?>>
                            <label class="form-check-label"
                                for="<?php echo $tool->tool_name; ?>"><?php if($tool->tool_added_by==1){ echo $tool->tool_name; }else{ echo '<span class="badge text-bg-secondary">'.$tool->tool_name.'</span>'; } ?></label>
                        </div>
                        <?php } ?>
                    </div>
                </div>  
    </div>
    </div>
		    <div class="mb-3">
		        <button class="btn btn-primary btn-wide float-end" type="submit">
		            <?php echo label('add_instagram_files'); ?>
		        </button>
		    </div>
</form>
    <div class="card mt-3">
        <div class="card-body">
<?php if (!empty($data['instagram_files']->instagram_file_source_id)) { ?>
    <?php $rows = start_paging(json_decode($data['instagram_files']->instagram_file_source_id)); ?>
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th><?php echo label('File'); ?></th>
            <th><?php echo label('size'); ?></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach (json_decode($data['instagram_files']->instagram_file_source_id) as $file) { ?>
            <tr>
                <td><?php echo n_link('files', 'show', $file, chat_file($file)->chat_file); ?></td>
                <td><?php echo customFileSize(chat_file($file)->chat_file_size); ?></td>
                <td class="text-end">
                    <?php echo fa_link('instagrams', 'delete', $file, 'times'); ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <?php echo close_paging(json_decode($data['instagram_files']->instagram_file_source_id)); ?>
<?php } else {
    echo no_records($page);
} ?>
</div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
    $(document).ready(function () {
        $('input[type="radio"]').click(function () {
            var value = $(this).val();
            $.ajax({
                url: "<?php echo URLROOT; ?>/chatbots/chatbot_options",
                type: "post",
                data: "chatbot_option=" + value +
                "&&source=widget",
                success: function (response) {
                    $("#response").html(response);
                },
                error: function (response) {
                    console.log(response)
                }
            });
        });

        var value = $(".chatbot_options:checked").val();
        $('input:radio[name=chatbot_options][value=' + value + ']:checked').trigger('click');
    });
</script>