<div class="row">
    <?php foreach ($data['finetune_files'] as $assistant) { ?>
        <?php if ($assistant->finetune_job_output_model) { ?>
            <div class="col-sm-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="user_trained_model"
                           id="user_trained_model<?php echo $assistant->finetune_id; ?>"
                           value="<?php echo $assistant->finetune_id; ?>" <?php if ($assistant->finetune_id == user(user_id())->user_trained_model) {
                        echo 'checked';
                    } ?>>
                    <label class="form-check-label"
                           for="user_trained_model<?php echo $assistant->finetune_id; ?>">
                        <?php echo $assistant->finetune_job_output_model; ?>
                    </label>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>