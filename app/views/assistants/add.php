<?php $page = 'add_chat_assistant'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="card mb-3">
        <form action="<?php echo URLROOT; ?>/assistants/add"
              method="post" autocomplete="off" enctype="multipart/form-data">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold"><?php echo label('name'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text"
                           value="<?php echo !empty($data['chat_assistant_name']) ? $data['chat_assistant_name'] : ''; ?>"
                           class="form-control" id="chat_assistant_name"
                           name="chat_assistant_name">
                           <small class="form-text text-muted">Give a unique name to your Chat Assistant. E.g., "ChatBot X".</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold"><?php echo label('profession'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text"
                           value="<?php echo !empty($data['chat_assistant_profession']) ? $data['chat_assistant_profession'] : ''; ?>"
                           class="form-control" id="chat_assistant_profession"
                           name="chat_assistant_profession">
                           <small class="form-text text-muted">The nature of the profession or role you want your chatbot to assume e.g Customer Support Bot, Medical Consulting Bot etc ".</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold"><?php echo label('logo'); ?> <span class="symbol required"></span></label>
                    <input type="file" class="form-control" id="chat_assistant_logo" name="chat_assistant_logo"
                           accept="image/*" required>
                           <small class="form-text text-muted">Upload your Chat Assistant logo or company logo".</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold"><?php echo label('prompt'); ?> <span
                                class="symbol required"></span></label>
                    <textarea class="form-control" id="chat_assistant_prompt" name="chat_assistant_prompt"
                              required><?php echo !empty($data['chat_assistant_prompt']) ? $data['chat_assistant_prompt'] : ''; ?></textarea>
                              <small class="form-text text-muted">Provide a detailed instruction about your business or product. Include details like FAQs, workflow or policies etc. 
<br>For general topics, keep it brief (e.g., 'Offer fitness tips').".</small>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo label('status'); ?> </label>
                    <select data-show-subtext="true" data-live-search="true" class="form-control selectpicker"
                            id="chat_assistant_status_id" name="chat_assistant_status_id">
                        <option value=""></option>
                        <?php foreach (user_statuses() as $status) { ?>
                            <option value="<?php echo $status->user_status_id; ?>"><?php echo $status->user_status; ?> </option>
                        <?php } ?>
                    </select>
                    <small class="form-text text-muted">Select "Active" to publish your chatbot assistant</small>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary btn-wide float-end" type="submit">
                        <?php echo label('add_assistant'); ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>