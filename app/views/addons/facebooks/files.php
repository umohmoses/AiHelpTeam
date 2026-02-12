<?php $page = 'instagram_files'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<form action="<?php echo URLROOT; ?>/instagrams/files" method="post"
      autocomplete="off" enctype="multipart/form-data">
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
		    <div class="mb-3">
		        <button class="btn btn-primary btn-wide float-end" type="submit">
		            <?php echo label('add_instagram_files'); ?>
		        </button>
		    </div>
        </div>
    </div>
</form>
    <div class="card mb-3">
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