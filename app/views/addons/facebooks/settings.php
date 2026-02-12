<?php $page = 'facebook_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
        <form action="<?php echo URLROOT; ?>/facebooks/settings" method="post"
              autocomplete="off" enctype="multipart/form-data">
<?php
if ($data['is_connected']): 
?>
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-grid">
                <button class="btn btn-success btn-lg w-50" disabled>
                    <?php echo label('connected_facebook_account'); ?>
                </button>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-grid">
                <a href="<?php echo $data['auth_url']; ?>" class="btn btn-primary btn-lg w-50">
                    <?php echo label('connect_facebook_account'); ?>
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

    <div class="card mb-3">
            <div class="card-body">
                <div class="form-group mb-3">
                    <label><?php echo label('facebook_webhook_listener'); ?>
                        <a href="#" title="<?php echo label('description'); ?>"
                           data-bs-toggle="popover" data-bs-trigger="hover"
                           data-bs-content="<?php echo label('add_to_facebook_account'); ?>">
                            <i class="fa-solid fa-question"></i></a>
                    </label>
                    <div class="input-group">
                        <input type="url" id="facebook_webhook_listener" name="facebook_webhook_listener"
                               value="<?php echo URLROOT.'/facebooks/facebook_webhook_listener/'.$data['user']->user_uid; ?>" class="form-control"/>
                        <span class="input-group-text" onclick="clickToCopy()"><i class="fa-solid fa-copy"></i></span>
                    </div>
                </div>

				<div class="form-group mb-3">
                        <label><?php echo label('facebook_webhook_verify_token'); ?></label>
                        <div class="input-group">
                        <input type="text" id="facebook_webhook_verify_token" name="facebook_webhook_verify_token" value="<?php echo $data['user']->facebook_webhook_verify_token; ?>" class="form-control" required/>
                        <span class="input-group-text" onclick="clickToCopyToken()"><i class="fa-solid fa-copy"></i></span>
                </div>
                </div>
                    <div class="form-group mb-3">
                        <label><?php echo label('facebook_api_version'); ?></label>
                        <select id="facebook_api_version" name="facebook_api_version" class="form-select" required>
							<option></option>
                        <?php for($v = 16; $v <= 22; $v++){ ?>
							<option value="<?php echo 'v'.$v.'.0'; ?>" <?php if('v'.$v.'.0'==$data['user']->facebook_api_version){ echo 'selected'; } ?>><?php echo 'v'.$v.'.0'; ?></option>
						<?php } ?>
                        </select>
                    </div>
                    </div>
                    </div>
    <div class="card mb-3">
            <div class="card-body">
                    <div class="form-group mb-3">
                        <label><?php echo label('facebook_default_response'); ?></label>
                        <textarea name="facebook_default_response" id="facebook_default_response" class="form-control"><?php echo $data['user']->facebook_default_response; ?></textarea>
                    </div>
                    <div class="mb-3">
                    <label><?php echo label('when_to_use_default_response'); ?></label>
					<div class="form-check">
					<input class="form-check-input" type="checkbox" name="facebook_default_response_usage[]" id="ai_respose_generation_fails" value="ai_respose_generation_fails" <?php if(in_array('ai_respose_generation_fails', (json_decode($data['user']->facebook_default_response_usage ?? '') ?? array()))){ echo 'checked'; } ?>>
					<label class="form-check-label" for="ai_respose_generation_fails">
					<?php echo label('ai_respose_generation_fails'); ?>
					</label>
					</div>
					<div class="form-check">
					<input class="form-check-input" type="checkbox" name="facebook_default_response_usage[]" id="new_chat" value="new_chat" <?php if(in_array('new_chat', (json_decode($data['user']->facebook_default_response_usage ?? '') ?? array()))){ echo 'checked'; } ?>>
					<label class="form-check-label" for="new_chat">
					<?php echo label('new_chat'); ?>
					</label>
					</div>
					</div>
                    <div class="form-group mb-3">
                        <label><?php echo label('send_again_for_new_message_on_existing_chats_after'); ?></label>
                        <div class="input-group">
                        <input type="number" id="send_again_for_existing_chats_after" name="send_again_for_existing_chats_after" value="<?php echo $data['user']->send_again_for_existing_chats_after; ?>" class="form-control" min="0"/>
                        <span class="input-group-text"><?php echo label('minutes'); ?></span>
                    </div>
                    </div>
                    </div>
                    </div>
    <div class="card mb-3">
            <div class="card-body">
            <label><?php echo label('when_to_use_ai_responses'); ?></label>
			
			<div class="row border-bottom py-3">
			<input type="hidden" name="when[]" value="daily"/>
			<input type="hidden" name="option[]" value="daily"/>
			<div class="col">
			<label class="form-check-label" for="daily"><?php echo label('daily'); ?></label>
			</div>
			<div class="col">
			<label><?php echo label('from'); ?></label>
			<input type="time" name="from[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'daily', 2)[0] ?? NULL; ?>"/>
			</div>
			<div class="col">
			<label><?php echo label('to'); ?></label>
			<input type="time" name="to[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'daily', 3)[0] ?? NULL; ?>"/>
			</div>
            <div class="col">
                <label><?php echo label('alternative_response'); ?></label>
                <textarea name="alternative_response[]" class="form-control"><?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'daily', 4)[0] ?? NULL; ?></textarea>
            </div>
			</div>
			
			<div class="row border-bottom py-3">
			<input type="hidden" name="when[]" value="weekends"/>
			<input type="hidden" name="option[]" value="weekends"/>
			<div class="col">
			<label class="form-check-label" for="weekends"><?php echo label('weekends'); ?></label>
			</div>
			<div class="col">
			<label><?php echo label('from'); ?></label>
			<input type="time" name="from[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'weekends', 2)[0] ?? NULL; ?>"/>
			</div>
			<div class="col">
			<label><?php echo label('to'); ?></label>
			<input type="time" name="to[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'weekends', 3)[0] ?? NULL; ?>"/>
			</div>
            <div class="col">
                <label><?php echo label('alternative_response'); ?></label>
                <textarea name="alternative_response[]" class="form-control"><?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'weekends', 4)[0] ?? NULL; ?></textarea>
            </div>
			</div>
			
			<?php
// Fetch the extracted values
$extractedValues = filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'custom', 1);

// Check if the array is empty
$isEmpty = empty($extractedValues);

?>

<div class="container mt-4" id="row-container">
        <!-- Display default form when no data is available -->
        <div class="row-template">
            <div class="row border-bottom py-3">
                <input type="hidden" name="when[]" value="custom"/>
                <div class="col">
                    <label><?php echo label('custom'); ?></label>
                    <select name="option[]" class="form-select">
                        <option value=""><?php echo label('custom'); ?></option>
                        <?php foreach (week_names() as $name) { ?>
                            <option value="<?php echo $name; ?>"><?php echo $name; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col">
                    <label><?php echo label('from'); ?></label>
                    <input type="time" name="from[]" class="form-control" />
                </div>
                <div class="col">
                    <label><?php echo label('to'); ?></label>
                    <input type="time" name="to[]" class="form-control" />
                </div>
	            <div class="col">
	                <label><?php echo label('alternative_response'); ?></label>
	                <textarea name="alternative_response[]" class="form-control"></textarea>
	            </div>
                <div class="col">
                    <i class="add-row fa-solid fa-plus fa-2x mt-4"></i>
                </div>
            </div>
        </div>
        <!-- Display pre-filled form for each extracted value -->
        <?php foreach ($extractedValues as $key => $value){ ?>
        <div class="row-template">
            <div class="row border-bottom py-3">
                <input type="hidden" name="when[]" value="custom"/>
                <div class="col">
                    <select name="option[]" class="form-select">
                        <option value=""><?php echo label('custom'); ?></option>
                        <?php foreach (week_names() as $name): ?>
                            <option value="<?php echo $name; ?>" <?php echo ($extractedValues[$key] == $name) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col">
                    <input type="time" name="from[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'custom', 2)[$key] ?? NULL; ?>"/>
                </div>
                <div class="col">
                    <input type="time" name="to[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'custom', 3)[$key] ?? NULL; ?>"/>
                </div>
	            <div class="col">
	                <textarea name="alternative_response[]" class="form-control"><?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'custom', 4)[0] ?? NULL; ?></textarea>
	            </div>
                <div class="col">
                    <i class="remove-row fa-solid fa-trash fa-2x mt-1"></i>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

			<?php
// Fetch the extracted values
$sextractedValues = filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'specific_date', 1);

// Check if the array is empty
$sisEmpty = empty($sextractedValues);

?>

<div class="container-specific mt-4" id="row-container-specific">
        <!-- Display default form when no data is available -->
        <div class="row-template-specific">
            <div class="row border-bottom py-3">
                <input type="hidden" name="when[]" value="specific_date"/>
                <div class="col">
                    <label><?php echo label('specific_date'); ?></label>
                    <input type="date" name="option[]" class="form-control" />
                </div>
                <div class="col">
                    <label><?php echo label('from'); ?></label>
                    <input type="time" name="from[]" class="form-control" />
                </div>
                <div class="col">
                    <label><?php echo label('to'); ?></label>
                    <input type="time" name="to[]" class="form-control" />
                </div>
	            <div class="col">
	                <label><?php echo label('alternative_response'); ?></label>
	                <textarea name="alternative_response[]" class="form-control"></textarea>
	            </div>
                <div class="col">
                    <i class="add-row-specific fa-solid fa-plus fa-2x mt-4"></i>
                </div>
            </div>
        </div>
        <!-- Display pre-filled form for each extracted value -->
        <?php foreach ($sextractedValues as $skey => $svalue){ ?>
        <div class="row-template-specific">
            <div class="row border-bottom py-3">
                <input type="hidden" name="when[]" value="specific_date"/>
                <div class="col">
                    <input type="date" name="option[]" class="form-control" value="<?php echo $svalue; ?>" />
                </div>
                <div class="col">
                    <input type="time" name="from[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'specific_date', 2)[$skey] ?? NULL; ?>" />
                </div>
                <div class="col">
                    <input type="time" name="to[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'specific_date', 3)[$skey] ?? NULL; ?>" />
                </div>
	            <div class="col">
	                <textarea name="alternative_response[]" class="form-control"><?php echo filter_and_extract(json_decode($data['user']->facebook_ai_response_schedule ?? ''), 'specific_date', 4)[0] ?? NULL; ?></textarea>
	            </div>
                <div class="col">
                    <i class="remove-row-specific fa-solid fa-trash fa-2x mt-1"></i>
                </div>
            </div>
        </div>
        <?php } ?>
</div>
</div>
</div>
<div class="col-md-12">
                <div class="form-group mb-3">
                    <button class="btn btn-primary btn-wide float-end mb-3" type="submit">
                        <?php echo label('update_facebook_settings'); ?>
                    </button>
                </div>
                </div>
        </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    })

    function clickToCopy() {
        // Get the text field
        var copyText = document.getElementById("facebook_webhook_listener");

        // Select the text field
        copyText.select();
        copyText.setSelectionRange(0, 99999); // For mobile devices

        // Copy the text inside the text field
        navigator.clipboard.writeText(copyText.value);

        // Alert the copied text
        alert("<?php echo label('facebook_webhook_listener_copied_to_clipboard'); ?>");
    }
    
    function clickToCopyToken() {
        // Get the text field
        var copyText = document.getElementById("facebook_webhook_verify_token");

        // Select the text field
        copyText.select();
        copyText.setSelectionRange(0, 99999); // For mobile devices

        // Copy the text inside the text field
        navigator.clipboard.writeText(copyText.value);

        // Alert the copied text
        alert("<?php echo label('facebook_webhook_verify_token_copied_to_clipboard'); ?>");
    }
</script>
    <script>
        $(document).ready(function() {
            // Add Row
            $('.add-row').click(function() {
                // Clone the first row template
                var newRow = $('.row-template').first().clone();

                // Clear values in the cloned row (optional)
                newRow.find('input[type="time"]').val('');
                newRow.find('select').val('');
                
                // Update the cloned row's remove icon to be clickable
                newRow.find('.add-row').removeClass('add-row fa-plus').addClass('remove-row fa-trash').css('cursor', 'pointer');

                // Append the cloned row to the container
                newRow.appendTo('#row-container');

                // Attach remove event to the newly added row
                attachRemoveEvent();
            });

            // Attach remove event to all rows
            function attachRemoveEvent() {
                $('.remove-row').off('click').on('click', function() {
                    $(this).closest('.row-template').remove();
                });
            }

            // Initial attach for the first row
            attachRemoveEvent();
        });
    </script>
    <script>
        $(document).ready(function() {
            // Add Row
            $('.add-row-specific').click(function() {
                // Clone the first row template
                var newRow = $('.row-template-specific').first().clone();

                // Clear values in the cloned row (optional)
                newRow.find('input[type="date"]').val('');
                newRow.find('input[type="time"]').val('');
                newRow.find('select').val('');
                
                // Update the cloned row's remove icon to be clickable
                newRow.find('.add-row-specific').removeClass('add-row-specific fa-plus').addClass('remove-row-specific fa-trash').css('cursor', 'pointer');

                // Append the cloned row to the container
                newRow.appendTo('#row-container-specific');

                // Attach remove event to the newly added row
                attachRemoveEventSpecific();
            });

            // Attach remove event to all rows
            function attachRemoveEventSpecific() {
                $('.remove-row-specific').off('click').on('click', function() {
                    $(this).closest('.row-template-specific').remove();
                });
            }

            // Initial attach for the first row
            attachRemoveEventSpecific();
        });
    </script>