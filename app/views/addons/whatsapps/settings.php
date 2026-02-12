<?php $page = 'whatsapp_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="card mb-3">
        <div class="card-body">
        <form action="<?php echo URLROOT; ?>/whatsapps/settings" method="post"
              autocomplete="off" enctype="multipart/form-data">
            
            <ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true"><?php echo label('connect_using_button'); ?></button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false"><?php echo label('connect_manually'); ?></button>
  </li>
</ul>
<div class="tab-content" id="myTabContent">
  <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
      
      <?php
if ($data['is_connected']): 
?>
    <div class="card mb-3">
        <div class="card-body">
                <span class="btn btn-success-outline btn-lg w-75 text-success border">
                    <?php echo '<b>'.$data['connected_whatsapp_account'].'</b> : '.label('whatsapp_account_connected'); ?>
                    <p>
                        <?php echo $data['whatsapp_phone_numbers']['data'][0]['verified_name']; ?> - 
                        <?php echo $data['whatsapp_phone_numbers']['data'][0]['code_verification_status']; ?>
                    </p>
                </span>
                <a href="<?php echo URLROOT; ?>/whatsapps/whatsapp_disconnect" class="btn btn-danger btn-sm float-end">
                    <?php echo label('disconnect'); ?>
                </a>
        </div>
        <div class="card-footer">
    <a href="https://business.facebook.com/settings/info?business_id=<?php echo $data['user']->whatsapp_waba_id; ?>" target="_blank"><i class="fa-solid fa-external-link"></i> Business verification status</a> | 
<a href="https://business.facebook.com/billing_hub/accounts/details/?business_id=<?php echo getOption('facebook_app_id'); ?>&asset_id=<?php echo $data['user']->whatsapp_waba_id; ?>" target="_blank"><i class="fa-solid fa-external-link"></i> Check payment method</a> | 
<a href="https://business.facebook.com/wa/manage/phone-numbers/?business_id=<?php echo getOption('facebook_app_id'); ?>+waba_id=<?php echo $data['user']->whatsapp_waba_id; ?>" target="_blank"><i class="fa-solid fa-external-link"></i> Phone numbers</a> | 
<a href="https://business.facebook.com/wa/manage/message-templates/?business_id=<?php echo getOption('facebook_app_id'); ?>&waba_id=<?php echo $data['user']->whatsapp_waba_id; ?>" target="_blank"><i class="fa-solid fa-external-link"></i> Message templates</a> | 
<a href="https://business.facebook.com/wa/manage/catalog-linking/?business_id=<?php echo getOption('facebook_app_id'); ?>&waba_id=<?php echo $data['user']->whatsapp_waba_id; ?>" target="_blank"><i class="fa-solid fa-external-link"></i> Catalog</a> | 
<a href="https://business.facebook.com/wa/manage/phone-numbers/?business_id=<?php echo getOption('facebook_app_id'); ?>&waba_id=<?php echo $data['user']->whatsapp_waba_id; ?>&phone_number=<?php echo $data['user']->whatsapp_phone_number; ?>&childRoute=PHONE_PROFILE%2FRECOVERY" target="_blank"><i class="fa-solid fa-external-link"></i> Two factor authentication</a>
</div>
    </div>
    
<?php else: ?>
    <div class="card mb-3 mt-3">
        <div class="card-body">
                <buttton class="btn btn-primary btn-lg w-50" onclick="launchEmbeddedSignup()">
                    <?php echo label('connect_whatsapp_business_account'); ?>
                </button>
        </div>
    </div>
<?php endif; ?>
      
      </div>
  <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
  
    <div class="card mb-3">
            <div class="card-body">
                <div class="form-group mb-3">
                    <label><?php echo label('whatsapp_webhook_listener'); ?>
                        <a href="#" title="<?php echo label('description'); ?>"
                           data-bs-toggle="popover" data-bs-trigger="hover"
                           data-bs-content="<?php echo label('add_to_whatsapp_account'); ?>">
                            <i class="fa-solid fa-question"></i></a>
                    </label>
                    <div class="input-group">
                        <input type="url" id="whatsapp_webhook_listener" name="whatsapp_webhook_listener"
                               value="<?php echo URLROOT.'/whatsapps/whatsapp_webhook_listener/'.$data['user']->user_uid; ?>" class="form-control"/>
                        <span class="input-group-text" onclick="clickToCopy()"><i class="fa-solid fa-copy"></i></span>
                    </div>
                </div>

				<div class="form-group mb-3">
                        <label><?php echo label('whatsapp_webhook_verify_token'); ?></label>
                        <div class="input-group">
                        <input type="text" id="whatsapp_webhook_verify_token" name="whatsapp_webhook_verify_token" value="<?php echo $data['user']->whatsapp_webhook_verify_token; ?>" class="form-control" required/>
                        <span class="input-group-text" onclick="clickToCopyToken()"><i class="fa-solid fa-copy"></i></span>
                </div>

    <hr>

    <div class="form-group mb-3">
        <label><?php echo label('whatsapp_access_token'); ?></label>
        <input type="text" id="whatsapp_access_token" name="whatsapp_access_token" value="<?php echo $data['user']->whatsapp_access_token; ?>" class="form-control" required/>
    </div>
    <div class="form-group mb-3">
        <label><?php echo label('whatsapp_phone_number_id'); ?></label>
        <input type="text" id="whatsapp_phone_number_id" name="whatsapp_phone_number_id" value="<?php echo $data['user']->whatsapp_phone_number_id; ?>" class="form-control" required/>
    </div>
</div>

</div>
</div>
            
        
</div>
</div>
            <div class="card mb-3">
                <div class="card-body">    
    <div class="form-group mb-3">
        <label><?php echo label('whatsapp_phone_number'); ?></label>
        <input type="text" id="whatsapp_phone_number" name="whatsapp_phone_number" value="<?php echo $data['user']->whatsapp_phone_number; ?>" class="form-control" required/>
    </div>
    <div class="form-group mb-3">
        <label><?php echo label('whatsapp_api_version'); ?></label>
        <select id="whatsapp_api_version" name="whatsapp_api_version" class="form-select" required>
            <option></option>
        <?php for($v = 17; $v <= 23; $v++){ ?>
            <option value="<?php echo 'v'.$v.'.0'; ?>" <?php if('v'.$v.'.0'==$data['user']->whatsapp_api_version){ echo 'selected'; } ?>><?php echo 'v'.$v.'.0'; ?></option>
        <?php } ?>
        </select>
    </div>
</div>
</div>
            
    <div class="row">
        <div class="col-sm-6">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-group mb-3">
                            <label><?php echo label('whatsapp_default_response'); ?></label>
                            <textarea name="whatsapp_default_response" id="whatsapp_default_response" class="form-control"><?php echo $data['user']->whatsapp_default_response; ?></textarea>
                    </div>
                    <div class="mb-3">
                    <label><?php echo label('when_to_use_default_response'); ?></label>
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="whatsapp_default_response_usage[]" id="ai_respose_generation_fails" value="ai_respose_generation_fails" <?php if(in_array('ai_respose_generation_fails', (json_decode($data['user']->whatsapp_default_response_usage) ?? array()))){ echo 'checked'; } ?>>
                    <label class="form-check-label" for="ai_respose_generation_fails">
                    <?php echo label('ai_respose_generation_fails'); ?>
                    </label>
                    </div>
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="whatsapp_default_response_usage[]" id="new_chat" value="new_chat" <?php if(in_array('new_chat', (json_decode($data['user']->whatsapp_default_response_usage) ?? array()))){ echo 'checked'; } ?>>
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
        </div>
        <div class="col-sm-6">
            <div class="card mb-3">
                <div class="card-header"><?php echo label('tools'); ?> <span class="badge text-bg-secondary"><?php echo label('ibuilt_tools'); ?></span></div>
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
    <div class="card mb-3">
        <div class="card-header"><?php echo label('when_to_use_ai_responses'); ?></div>
            <div class="card-body">			
			<div class="row border-bottom py-3">
			<input type="hidden" name="when[]" value="daily"/>
			<input type="hidden" name="option[]" value="daily"/>
			<div class="col">
			<label class="form-check-label" for="daily"><?php echo label('daily'); ?></label>
			</div>
			<div class="col">
			<label><?php echo label('from'); ?></label>
			<input type="time" name="from[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->whatsapp_ai_response_schedule ?? ''), 'daily', 2)[0] ?? NULL; ?>"/>
			</div>
			<div class="col">
			<label><?php echo label('to'); ?></label>
			<input type="time" name="to[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->whatsapp_ai_response_schedule ?? ''), 'daily', 3)[0] ?? NULL; ?>"/>
			</div>
            <div class="col">
                <label><?php echo label('alternative_response'); ?></label>
                <textarea name="alternative_response[]" class="form-control"><?php echo filter_and_extract(json_decode($data['user']->whatsapp_ai_response_schedule ?? ''), 'daily', 4)[0] ?? NULL; ?></textarea>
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
			<input type="time" name="from[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->whatsapp_ai_response_schedule ?? ''), 'weekends', 2)[0] ?? NULL; ?>"/>
			</div>
			<div class="col">
			<label><?php echo label('to'); ?></label>
			<input type="time" name="to[]" class="form-control" value="<?php echo filter_and_extract(json_decode($data['user']->whatsapp_ai_response_schedule ?? ''), 'weekends', 3)[0] ?? NULL; ?>"/>
			</div>
            <div class="col">
                <label><?php echo label('alternative_response'); ?></label>
                <textarea name="alternative_response[]" class="form-control"><?php echo filter_and_extract(json_decode($data['user']->whatsapp_ai_response_schedule ?? ''), 'weekends', 4)[0] ?? NULL; ?></textarea>
            </div>
			</div>
			

</div>
<div class="col-md-12">
                </div>
                </div>
                <div class="form-group mb-3">
                    <button class="btn btn-primary btn-wide float-end mb-3" type="submit">
                        <?php echo label('update_whatsapp_settings'); ?>
                    </button>
                </div>
        </form>
                </div>
                </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>

<?php
$facebook_app_id = getOption('facebook_app_id');
$facebook_app_configuration_id = getOption('facebook_app_configuration_id');
$whatsapp_api_version = ($data['user']->whatsapp_api_version ?? 'v23.0');
$user_uid = $data['user']->user_uid;
?>

<script>
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    })

    function clickToCopy() {
        // Get the text field
        var copyText = document.getElementById("whatsapp_webhook_listener");

        // Select the text field
        copyText.select();
        copyText.setSelectionRange(0, 99999); // For mobile devices

        // Copy the text inside the text field
        navigator.clipboard.writeText(copyText.value);

        // Alert the copied text
        alert("<?php echo label('whatsapp_webhook_listener_copied_to_clipboard'); ?>");
    }
    
    function clickToCopyToken() {
        // Get the text field
        var copyText = document.getElementById("whatsapp_webhook_verify_token");

        // Select the text field
        copyText.select();
        copyText.setSelectionRange(0, 99999); // For mobile devices

        // Copy the text inside the text field
        navigator.clipboard.writeText(copyText.value);

        // Alert the copied text
        alert("<?php echo label('whatsapp_webhook_verify_token_copied_to_clipboard'); ?>");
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

<script>
  // Initialize Facebook SDK
  window.fbAsyncInit = function() {
    FB.init({
      appId: '<?php echo $facebook_app_id; ?>',  // your Facebook app ID
      cookie: true,
      xfbml: true,
      version: '<?php echo $whatsapp_api_version; ?>'  // WhatsApp API version
    });
  };
  (function(d, s, id) {
    if (d.getElementById(id)) return;
    let js = d.createElement(s); js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js";
    d.getElementsByTagName(s)[0].parentNode.insertBefore(js, d.getElementsByTagName(s)[0]);
  }(document, 'script', 'facebook-jssdk'));

  // Variable to store the Facebook authentication code
  let facebookAuthCode = null;

  // Launch embedded signup process
  function launchEmbeddedSignup() {
    FB.login(function(response) {
      if (response.authResponse) {
        const code = response.authResponse.code;
        console.log('launchEmbeddedSignup response: ', response); // remove after testing
        
        // Store the code in sessionStorage
        facebookAuthCode = code;
        sessionStorage.setItem('facebookAuthCode', code);

        // After storing the code, automatically send the data to the backend
        sendDataToBackend();
      } else {
        console.error('User cancelled or did not authorize');
      }
    }, {
      config_id: '<?php echo $facebook_app_configuration_id; ?>',  // your Facebook app configuration ID
      response_type: 'code',
      override_default_response_type: true,
      extras: { sessionInfoVersion: 3 }
    });
  }

  // Listen for message events (e.g., WA_EMBEDDED_SIGNUP)
  window.addEventListener('message', function(event) {
    // Ensure the event is coming from Facebook's domain
    if (!event.origin.includes('facebook.com')) return;

    try {
      const data = JSON.parse(event.data);

      // Check if the event type is 'WA_EMBEDDED_SIGNUP' and that it's a successful finish
      if (
        data.type === 'WA_EMBEDDED_SIGNUP' &&
        (data.event === 'FINISH' || data.event === 'FINISH_ONLY_WABA')
      ) {
        console.log('Received WA_EMBEDDED_SIGNUP event: ', data); // remove after testing

        // Store the relevant data in sessionStorage
        const { waba_id, phone_number_id, business_id } = data.data;
        sessionStorage.setItem('waba_id', waba_id);
        sessionStorage.setItem('phone_number_id', phone_number_id);
        sessionStorage.setItem('business_id', business_id);

        console.log("Stored data in sessionStorage:", waba_id, phone_number_id, business_id);
        
        // After storing, check if the code is available to send the data
        if (facebookAuthCode) {
          sendDataToBackend();
        }
      }
    } catch (err) {
      console.error("Error parsing onboarding event:", err);
    }
  }, false);

  // Function to process the final data and send it to the backend
  function sendDataToBackend() {
    // Retrieve all necessary data from sessionStorage
    const waba_id = sessionStorage.getItem('waba_id');
    const phone_number_id = sessionStorage.getItem('phone_number_id');
    const business_id = sessionStorage.getItem('business_id');
    const code = sessionStorage.getItem('facebookAuthCode');
    const user_uid = '<?php echo $user_uid; ?>';

    // Check if all the necessary data is available
    if (!waba_id || !phone_number_id || !business_id || !code) {
      console.error('Some required data is missing!');
      alert("Something went wrong! Please login again.");
      return;
    }

    // Send the data to your backend
    fetch('<?php echo URLROOT; ?>/whatsapps/whatsapp_callback', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        code,  // Include the code here
        waba_id,
        phone_number_id,
        business_id,
        user_uid
      })
    })
    .then(res => res.json())
    .then(result => {
      console.log("Backend Response:", result);
      alert("WhatsApp Business connected successfully!");
    })
    .catch(err => {
      console.error("Error:", err);
      alert("Something went wrong!");
    });
  }
</script>