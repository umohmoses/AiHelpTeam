<?php $page = 'posts'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['chats'])) { ?>
    <?php $rows = start_paging($data['chats']); ?>
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th><?php echo label('instagram_post'); ?></th>
            <th><?php echo label('last_updated'); ?></th>
            <th><?php echo label('date_added'); ?></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $chats) { 
            if(!empty($chats->post_id)){
        ?>
            <tr>
                <td><?php echo n_link('instagrams', 'post', $chats->chat_id, (instagram_media($chats->post_id)->instagram_media_permalink ?? $chats->post_id), (instagram_media($chats->post_id)->instagram_media_permalink ?? $chats->post_id), true); ?></td>
                <td><?php echo !empty(chat_messages($chats->chat_id)) ? dateTimeFormat(reset_end(chat_messages($chats->chat_id))['last']->chat_message_date_added) : null; ?></td>
                <td><?php echo dateTimeFormat($chats->chat_date_added); ?></td>
            </tr>
        <?php } } ?>
        </tbody>
    </table>
    <?php echo close_paging($data['chats']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>