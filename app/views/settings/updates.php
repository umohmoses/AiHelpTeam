<?php $page = 'update_system'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-sm-6">
    <div class="card mb-3">
    <div class="card-header">
	    <?php echo label('current_version'); ?> : 
	    v<?php echo getOption('system_version'); ?>
    </div>
    <div class="card-body">
    <div class="mb-3">
<?php if(!empty($data['buyer']) && $data['buyer']->status == 'success' && $data['buyer']->buyer->license_date_verified){ ?>
    	<button class="btn btn-primary btn-sm float-end" id="checkUpdatesBtn" type="submit">
            <?php echo label('check_for_updates'); ?>
        </button>
        <?php } ?>
        <?php if(!empty($data['buyer']) && $data['buyer']->status == 'success' && !$data['buyer']->buyer->license_date_verified){ ?>
		<div class="alert alert-danger" role="alert">
			<p class="fw-bold">License Verification in Progress</p>
			<p>Thank you for submitting your license details! We’re currently verifying your information. Please wait a moment while we process your request.</p>
			<p>You'll receive a notification once the verification is complete. Thank you for your patience!</p>
		</div>
        <?php } ?>
    </div>
    <div class="mb-3">
    <div id="updateResult" style="margin-top: 20px;"></div>
    
    <div id="implementResult" style="margin-top: 20px;"></div>
            </div>
        </div>
        </div>
        </div>
    <div class="col-sm-6">
    <div class="card mb-3">
    <div class="card-header">
	    <?php echo label('register_for_updates'); ?>
    </div>
    <div class="card-body">
    <form action="<?php echo URLROOT; ?>/settings/register_for_updates" method="post" autocomplete="off"
                                  enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('first_name'); ?></label>
                                            <input type="text"
                                                   value="<?php echo $data['buyer']->buyer->firstname ?? NULL; ?>"
                                                   class="form-control" id="firstname" name="firstname">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('last_name'); ?></label>
                                            <input type="text"
                                                   value="<?php echo $data['buyer']->buyer->lastname ?? NULL; ?>"
                                                   class="form-control" id="lastname" name="lastname">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('email_address'); ?> <i
                                                        class="text-danger fa-solid fa-asterisk"></i></label>
                                            <input type="email"
                                                   value="<?php echo $data['buyer']->buyer->email ?? NULL; ?>"
                                                   class="form-control" id="email" name="email" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('marketplace'); ?> <i
                                                        class="text-danger fa-solid fa-asterisk"></i></label>
                                            <input type="text"
                                                   value="<?php echo $data['buyer']->buyer->license_source ?? NULL; ?>"
                                                   class="form-control" id="license_source" name="license_source" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('your_marketplace_username'); ?> <i
                                                        class="text-danger fa-solid fa-asterisk"></i></label>
                                            <input type="text"
                                                   value="<?php echo $data['buyer']->buyer->license_username ?? NULL; ?>"
                                                   class="form-control" id="license_username" name="license_username" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('license_code'); ?> <i
                                                        class="text-danger fa-solid fa-asterisk"></i></label>
                                            <input type="text" class="form-control"
                                                   name="license_code"
                                                   id="license_code" 
                                                   value="<?php echo $data['buyer']->buyer->license_code ?? NULL; ?>"
                                                   required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                            <button class="btn btn-primary float-end" type="submit">
                                                <?php echo label('register'); ?>
                                            </button>
                                    </div>
                                </div>
                            </form>
        </div>
        </div>
        </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>

<?php if(!empty($data['buyer']) && $data['buyer']->status == 'success' && $data['buyer']->buyer->license_date_verified){ ?>
    <script>
        $(document).ready(function () {
            // Handle button click
            $('#checkUpdatesBtn').click(function () {
            	const license_code = $('#license_code').val();
                // Show loading message
                $('#updateResult').html('Checking for updates...');
                
                // AJAX request to check for updates
                $.ajax({
                    url: '<?php echo URLROOT; ?>/settings/check_for_updates',
                    type: 'GET',
                    data: {},  // Current app version
                    //data: {version: '1.0.0'},  // Current app version
                    dataType: 'json',
                    success: function (response) {
                        if (response.update_available) {
                            $('#updateResult').html(
                                '<strong>Update Available!</strong><br>' +
                                'Version: ' + response.version + '<br>' +
                                'Release Notes: ' + response.release_notes + '<br>' +
                                '<p class="border-bottom my-3"><button class="btn btn-success btn-sm float-end" value="<?php echo URLROOT; ?>/settings/implement_updates/' + response.update_url + '&&l='+license_code+'" id="implementUpdatesBtn">Download Update</button></p>'
                            );
                        } else {
                            $('#updateResult').html('Your app is up to date.');
                        }
                    },
                    error: function () {
                        $('#updateResult').html('Error checking for updates.');
                    }
                });
            });
        });
        
        $(document).on('click', '#implementUpdatesBtn', function () {
		    const updateUrl = $(this).val(); // Get the base URL
		    
			// Function to extract parameters from the string
			function getQueryParams(queryString) {
			    const params = {};
			    const queryStart = queryString.indexOf('?');

			    if (queryStart !== -1) {
			        // Get the query part of the string
			        const query = queryString.substring(queryStart + 1);
			        const pairs = query.split('&&'); // Split on '&&' for multiple parameters

			        pairs.forEach(pair => {
			            const [key, value] = pair.split('=');
			            if (key) {
			                params[decodeURIComponent(key)] = decodeURIComponent(value);
			            }
			        });
			    }

			    return params;
			}

			// Extract parameters
			const params = getQueryParams(updateUrl);

			// Get specific values
			const version = params['v'];
			const file = params['file'];
		    
		    const updateData = {
		        version: version, // Example data to send
		        file: file, // Example data to send
		        // Add more parameters as needed
		    };

		    // Construct the URL with query parameters
		    const queryString = new URLSearchParams(updateData).toString();
		    const fullUrl = `${updateUrl}?${queryString}`; // Append query parameters to the URL

		    $('#implementResult').html('Starting update process...'); // Indicate process has started
		    fetchUpdateMessages(fullUrl); // Call the function to fetch messages
		    
		});
        
       // Function to fetch the update results from the PHP URL
	    async function fetchUpdateMessages(fullUrl) {
	        try {
	            const response = await fetch(fullUrl); // Use the constructed URL
	            if (!response.ok) {
	                throw new Error('Network response was not ok ' + response.statusText);
	            }
	            const updateSteps = await response.json(); // Assuming the response is in JSON format
	            displayUpdateMessages(updateSteps); // Pass the data to display function
	        } catch (error) {
	            console.error('Error fetching update messages:', error);
	            document.getElementById('implementResult').innerHTML = '<p class="text-danger">Failed to load updates.</p>';
	        }
	    }

	    // Function to display predefined update messages
	    function displayUpdateMessages(updateSteps) {
	        const resultDiv = document.getElementById('implementResult');

	        updateSteps.forEach((step, index) => {
	            const messageColor = (step.status === 'success') ? 'success' : 'danger';
	            const faIcon = (step.status === 'success') ? 'fa-check-circle' : 'fa-times-circle';
	            const message = `<p class="text-${messageColor}"><i class="fa-solid ${faIcon}"></i> Step ${index + 1}: ${step.message}</p>`;
	            
	            resultDiv.innerHTML += message; // Append message to the result div
	        });
	    }
		</script>
	<?php } ?>