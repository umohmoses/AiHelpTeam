<?php $page = 'add_tool'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<div class="col-md-12">
    <div class="main-card mb-3 card">
        <form action="<?php echo URLROOT; ?>/tools/add" method="post" autocomplete="off"
              enctype="multipart/form-data">
            <div class="card-body">
                <div class="row">
                <div class="col-sm-6">
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('name'); ?> <span
                                    class="symbol required"></span></label>
                        <input type="text"
                               value="<?php echo !empty($data['tool_name']) ? $data['tool_name'] : ''; ?>"
                               class="form-control" id="tool_name" name="tool_name">
                               <div class="form-text">The name of the function to be called. Must be a-z, A-Z, 0-9, or contain underscores and dashes, with a maximum length of 64.</div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('description'); ?> <span
                                    class="symbol required"></span></label>
                        <input type="text"
                               value="<?php echo !empty($data['tool_description']) ? $data['tool_description'] : ''; ?>"
                               class="form-control" id="tool_description" name="tool_description">
                               <div class="form-text">A description of what the function does, used by the model to choose when and how to call the function.</div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('message'); ?> <span
                                    class="symbol required"></span></label>
                        <input type="text"
                               value="<?php echo !empty($data['tool_message']) ? $data['tool_message'] : ''; ?>"
                               class="form-control" id="tool_message" name="tool_message">
                               <div class="form-text">The message shown to the user to provide guidance on the action they should take.</div>
                    </div>
                    </div>
                <div class="col-sm-6">
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('endpoint_url'); ?> <span
                                    class="symbol required"></span></label>
                        <input type="text"
                               value="<?php echo !empty($data['tool_endpoint_url']) ? $data['tool_endpoint_url'] : ''; ?>"
                               class="form-control" id="tool_endpoint_url" name="tool_endpoint_url">
                               <div class="form-text">Your API endpoint where user data will be sent to. Either be saved to database.</div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('endpoint_authorization'); ?> <span
                                    class="symbol required"></span></label>
                        <input type="text"
                               value="<?php echo !empty($data['tool_endpoint_authorization']) ? $data['tool_endpoint_authorization'] : ''; ?>"
                               class="form-control" id="tool_endpoint_authorization" name="tool_endpoint_authorization">
                               <div class="form-text">Your API endpoint authorization Key</div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('endpoint_method'); ?> <span
                                    class="symbol required"></span></label>
                        <select class="form-select"
                                        id="tool_endpoint_method"
                                        name="tool_endpoint_method">
                                    <option value="POST">POST</option>
                                    <option value="GET">GET</option>
                                </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('endpoint_content_type'); ?> <span
                                    class="symbol required"></span></label>
                        <select class="form-select"
                                        id="tool_endpoint_content_type"
                                        name="tool_endpoint_content_type">
							<?php foreach(supported_content_types() as $content_type){ ?>
								<option value="<?php echo $content_type->supported_content_type; ?>"><?php echo $content_type->supported_content_type; ?></option>
							<?php } ?>
						</select>
                        <div class="form-text">The format in which the data submitted by user is received at the endpoint</div>
                    </div>
                    </div>
                <div class="col-sm-12">
<p class="h5"><?php echo label('fields'); ?></p>
<p><div class="form-text">label - The label element provides a user-friendly description for a form control and can be clicked to focus on the associated input field.<br/>
name - The name attribute identifies the form element and is used to reference the data when the form is submitted.<br/>
type - The type attribute defines the kind of input field (e.g., text, password, checkbox) and its behavior. Only select, checkbox and radio have options.<br/>
placeholder - The placeholder attribute provides a short hint or description inside an input field, which disappears once the user starts typing. It offers guidance on what kind of information should be entered.<br/>
required - The required attribute is used to specify that a form field must be filled out before submitting the form. If the field is left empty, the form will not be submitted, and the browser will prompt the user to complete it.</div></p>
<hr/>
                    <div id="field-container">
					    <div class="row field-row mb-3">
					    <div class="col">
                            <div class="form-group">
                                <label class="control-label">
                                    <?php echo label('label'); ?>
                                </label>
                                <input type="text" class="form-control" id="tool_field_label"
                                       name="tool_field_label[]" placeholder="<?php echo label('label'); ?>">
                            </div>
					        </div>
					    <div class="col">
                            <div class="form-group">
                                <label class="control-label">
                                    <?php echo label('name'); ?>
                                </label>
                                <input type="text" class="form-control" id="tool_field_name"
                                       name="tool_field_name[]" placeholder="<?php echo label('name'); ?>">
                            </div>
					        </div>
					    <div class="col">
                            <div class="form-group">
                                <label class="control-label">
                                    <?php echo label('placeholder'); ?> <span class="symbol required"></span>
                                </label>
                                <input type="text" class="form-control" id="tool_field_placeholder"
                                       name="tool_field_placeholder[]" placeholder="<?php echo label('placeholder'); ?>">
                            </div>
					        </div>
					    <div class="col">
                            <div class="form-group">
                                <label class="control-label">
                                    <?php echo label('required'); ?> <span class="symbol required"></span>
                                </label>
                                <div class="form-check form-switch fs-5">
									<input class="form-check-input" type="checkbox" role="switch" id="tool_field_required" name="tool_field_required[]" checked>
								</div>
                            </div>
					    </div>
					    <div class="col">
                            <div class="form-group">
                                <label class="control-label">
                                    <?php echo label('type'); ?> <span class="symbol required"></span>
                                </label>
					        <select class="form-select type-select"
                                        id="tool_field_type"
                                        name="tool_field_type[]">
                                        <?php foreach(tool_field_types() as $field_type){ ?>
                                    <option value="<?php echo $field_type->tool_field_type; ?>"><?php echo label($field_type->tool_field_type); ?></option>
                                    <?php } ?>
                                </select>
					        </div>
					        </div>
            <div class="col text-value-container">
                            <div class="form-group">
                                <label class="control-label">
                                    <?php echo label('options'); ?>
                                </label>
                            </div>
                <!-- Text & Value fields will be added here dynamically based on type selection -->
            </div>
					    <div class="col">
                            <div class="form-group">
                                <label class="control-label">
                                    <?php echo label('action'); ?>
                                </label>
                                <div>
                                <a href="javascript:void(0);" id="add-row"
                                   title="<?php echo label('add_field'); ?>"><i class="fa-solid fa-plus fa-2x"
                                                                                style="color:green"></i></a>
                            </div>
					        </div>
					        </div>
					    </div>
					</div>
                    <div class="form-group mb-3">
                        <button class="btn btn-primary btn-wide float-end" type="submit">
                            <?php echo label('add_tool'); ?>
                        </button>
                    </div>
					</div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
$(document).ready(function() {
    // Add new row on clicking the big "+" button
    $('#add-row').on('click', function() {
        let newRow = `
        <div class="row field-row mb-3">
            <div class="col">
                <div class="form-group">
                    <input type="text" class="form-control" id="tool_field_label" name="tool_field_label[]" placeholder="Label">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <input type="text" class="form-control" id="tool_field_name" name="tool_field_name[]" placeholder="Name">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <input type="text" class="form-control" id="tool_field_placeholder" name="tool_field_placeholder[]" placeholder="Placeholder">
                </div>
            </div>
		    <div class="col">
	            <div class="form-check form-switch fs-5">
					<input class="form-check-input" type="checkbox" role="switch" id="tool_field_required" name="tool_field_required[]" checked>
				</div>
		    </div>
            <div class="col">
                <div class="form-group">
                    <select class="form-select type-select" id="tool_field_type" name="tool_field_type[]">
                        <option value="textbox"><?php echo label('textbox'); ?></option>
                        <option value="textarea"><?php echo label('textarea'); ?></option>
                        <option value="select"><?php echo label('select'); ?></option>
                        <option value="checkbox"><?php echo label('checkbox'); ?></option>
                        <option value="radio"><?php echo label('radio'); ?></option>
                    </select>
                </div>
            </div>
            <div class="col text-value-container">
                <!-- Text & Value fields will be added here dynamically based on type selection -->
            </div>
            <div class="col">
                <div class="form-group">
                    <a href="javascript:void(0);" class="remove-field"><i class="fa-solid fa-trash fa-2x" style="color:red"></i></a>
                </div>
            </div>
        </div>`;
        $('#field-container').append(newRow);
    });

    // Handle type change: add text/value row for Select, Checkbox, or Radio selection
    $(document).on('change', '.type-select', function() {
        let selectedType = $(this).val();
        let row = $(this).closest('.field-row');
        let textValueContainer = row.find('.text-value-container');

        if (selectedType === 'select' || selectedType === 'checkbox' || selectedType === 'radio') {
            // Only add text/value input fields if they do not exist
            if (!textValueContainer.find('.value-row').length) {
                textValueContainer.append(`
                    <div class="row value-row">
                        <div class="col">
                            <div class="form-group">
	                            <div class="input-group">
	                                <input type="text" class="form-control" name="tool_field_options_text[]" placeholder="<?php echo label('text'); ?>">
	                                <input type="text" class="form-control" name="tool_field_options_value[]" placeholder="<?php echo label('value'); ?>">
                    <div class="input-group-append d-flex flex-column ps-1">
                                <a href="javascript:void(0);" class="ps-1 float-end remove-value"><i class="fa-solid fa-trash text-danger"></i></a>
                                <a href="javascript:void(0);" class="ps-1 float-end add-value"><i class="fa-solid fa-plus text-success"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>`);
            }
        } else {
            // Remove the text/value fields if the type is changed to something else
            textValueContainer.find('.value-row').remove();
        }
    });

    // Add new text/value row for checkbox/radio
    $(document).on('click', '.add-value', function() {
        let valueRow = `
        <div class="row value-row">
            <div class="col">
                <div class="form-group">
	                <div class="input-group">
	                    <input type="text" class="form-control" name="tool_field_options_text[]" placeholder="<?php echo label('text'); ?>">
	                    <input type="text" class="form-control" name="tool_field_options_value[]" placeholder="<?php echo label('value'); ?>">
                    <div class="input-group-append d-flex flex-column ps-1">
                    <a href="javascript:void(0);" class="ps-1 float-end remove-value"><i class="fa-solid fa-trash text-danger"></i></a>
                    <a href="javascript:void(0);" class="ps-1 float-end add-value"><i class="fa-solid fa-plus text-success"></i></a>
                    </div>
                </div>
            </div>
        </div>`;
        $(this).closest('.value-row').after(valueRow);
    });

    // Remove text/value row
    $(document).on('click', '.remove-value', function() {
        $(this).closest('.value-row').remove();
    });

    // Remove field row
    $(document).on('click', '.remove-field', function() {
        $(this).closest('.field-row').remove();
    });
});
</script>
