<div class="row">
    <?php foreach ($data['chat_sitemaps'] as $chat_sitemap) {
        if ($chat_sitemap->chat_file_output_status == 'processed') {
            ?>
            <div class="col-sm-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="user_chat_sitemaps"
                           id="chat_sitemaps<?php echo $chat_sitemap->chat_file_id; ?>"
                           value="<?php echo $chat_sitemap->chat_file_id; ?>" <?php if ($chat_sitemap->chat_file_id == user(user_id())->user_chat_sitemaps) {
                        echo 'checked';
                    } ?>>
                    <label class="form-check-label"
                           for="chat_sitemaps<?php echo $chat_sitemap->chat_file_id; ?>">
                        <?php echo $chat_sitemap->chat_link; ?>
                    </label>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>