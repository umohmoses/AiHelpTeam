<?php $page = 'chat'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if($data['chat']->field == 'messages'){ ?>
<style>
        .chat-box {
            display: flex;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 25px;
            padding: 8px 15px;
            background: #fff;
        }
        .chat-box input {
            border: none;
            outline: none;
            flex: 1;
            margin-left: 10px;
            font-size: 16px;
        }
        .chat-icons i {
            font-size: 18px;
            cursor: pointer;
            margin: 0 5px;
            color: #555;
        }
        #sendText {
            font-size: 16px;
            color: #0095f6;
            cursor: pointer;
            display: none;
        }
        .media-preview {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-right: 10px;
        }
        .media-preview img, .media-preview video {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
        }
        .remove-media {
            background: #fff;
            border: none;
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 14px;
            border-radius: 50%;
            cursor: pointer;
            color: #000;
        }
        .file-input {
            display: none;
        }
    </style>
    <?php } ?>

<div class="mb-3">
    <div class="bg-white">
        <div class="app-inner-layout-top-pane border-bottom">
            <div class="pane-left">
                <div class="widget-content p-0">
                    <div class="widget-content-wrapper">
                        <span class=" mx-1 my-1">
								<span class="fw-bold float-end mx-5 mt-1">
									<span class="badge rounded-pill bg-light">
										<span class="h6 fw-bold text-primary mr-1 user_remaining_words"><?php echo (user(user_id())->user_remaining_words == -1) ? label('unlimited') : (int)user(user_id())->user_remaining_words; ?></span>
										<span class="h6 fw-bold text-dark"><?php echo label('words_left'); ?></span>
									</span>
									<button class="btn btn-light"
                                            onclick="Export2Pdf('load_messages', <?php echo time(); ?>, 'from_html');"><i
                                                class="fa-solid fa-file-pdf" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                data-bs-title="<?php echo label('export_as_pdf_document'); ?>"></i></button>
									<button class="btn btn-light"
                                            onclick="Export2Word('load_messages', <?php echo time(); ?>, 'from_html');"><i
                                                class="fa-solid fa-file-word" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                data-bs-title="<?php echo label('export_as_word_document'); ?>"></i></button>
									<button class="btn btn-light"
                                            onclick="Export2Text('load_messages', <?php echo time(); ?>, 'from_html');"><i
                                                class="fa-solid fa-file-text" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                data-bs-title="<?php echo label('export_as_text_document'); ?>"></i></button>
									<button class="btn btn-light"
                                            onclick="CopyText('load_messages', <?php echo time(); ?>, 'from_html');"><i
                                                class="fa-solid fa-copy" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                data-bs-title="<?php echo label('copy_text'); ?>"></i></button>
									<button class="btn btn-light send_email"><i class="fa-solid fa-at"
                                                                                data-bs-toggle="tooltip"
                                                                                data-bs-placement="bottom"
                                                                                data-bs-title="<?php echo label('email_text'); ?>"></i></button>
								</span>
							</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="chat-wrapper overflow-auto load_messages" id="load_messages">
            <ul class="nav flex-column">
                <?php foreach ($data['chat_messages'] as $key => $chat) { ?>
                    <?php if ($chat->is_bot) { ?>
                        <div class="chat-box-wrapper">
                            <div class="float-start">
                                <div class="chat-box">
                                <?php if($chat->attachment){ ?>
									<img src="<?php echo $chat->attachment; ?>" class="img-thumbnail cursor-pointer w-25 me-3" data-bs-toggle="modal" data-bs-target="#imageModal"></img>
								<?php } ?>
                                <?php echo $chat->chat_message; ?>
                                </div>
                                <small class="opacity-6">
                                    <i class="fa-regular fa-clock mr-1"></i>
                                    <?php echo time_elapsed_string($chat->chat_message_date_added); ?>
                                </small>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!$chat->is_bot) { ?>
                        <div class="chat-box-wrapper chat-box-wrapper-right">
                            <div class="float-end">
                                <div class="chat-box bg-primary text-white"><?php echo $chat->chat_message; ?></div>
                                <small class="opacity-6 float-end">
                                    <i class="fa-regular fa-clock me-1"></i>
                                    <?php echo time_elapsed_string($chat->chat_message_date_added); ?>
                                </small>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>

<?php if($data['chat']->field != 'messages'){ ?>
<form action="<?php echo URLROOT; ?>/instagrams/reply/<?php echo $chat->chat_id; ?>" method="post" autocomplete="off"
          enctype="multipart/form-data">
            <div class="mb-3">
            <div class="input-group">
                <input type="text" class="form-control form-control-lg" id="reply" name="reply" placeholder="<?php echo label('reply'); ?>">
                <button class="input-group-text text-primary" type="submit">
                <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>
            </div>
    </form>
<?php }else{ ?>
<form action="<?php echo URLROOT; ?>/instagrams/attachment/<?php echo $chat->chat_id; ?>" method="post" autocomplete="off"
          enctype="multipart/form-data">
    <div class="chat-box mb-3 w-100">
        <i class="far fa-smile"></i>
        <div class="media-preview" id="mediaPreview"></div>
        <input type="text" id="messageInput" name="reply" placeholder="<?php echo label('reply'); ?>" oninput="toggleSendText()">
        <label for="fileInput">
            <i class="far fa-image chat-icons" id="attachIcon"></i>
        </label>
        <input type="file" id="fileInput" name="attachment" class="file-input" accept="image/*,video/*" onchange="previewMedia(event)">
        <button id="sendText" type="submit" class="input-group-text text-primary"><i class="fa-solid fa-paper-plane"></i></button>
    </div>
    </form>
<?php } ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
    $(document).ready(function () {
        var delay = 2;
        $('.send_email').click(function (e) {
            e.preventDefault();
            var _this = $(this) //click button
            var existingHTML = _this.html() //store exiting button HTML

            var email_subject = "<?php echo time(); ?>";
            var message = $('#load_messages').html();
            $.ajax
            ({
                type: "POST",
                url: "<?php echo URLROOT; ?>/chats/send_email",
                data:
                    "email_subject=" + email_subject +
                    "&&message=" + message,
                beforeSend: function () {
                    $(".send_email").attr("disabled", "disabled");
                    $('.send_email').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <?php echo label('sending'); ?>...');

                },
                success: function (data) {
                    var result = jQuery.parseJSON(data);
                    setTimeout(function () {
                        if (result.status == "success") {
                            $('.completion_result').html('<div class="alert alert-success" id="msg-flash">' + result.message + '</div>');
                        } else {
                            $('.completion_result').html('<div class="alert alert-danger" id="msg-flash">' + result.message + '</div>');
                        }
                        $(_this).html(existingHTML).prop('disabled', false);
                    }, delay);
                }
            });
        });

    });
</script>
<?php if($data['chat']->field == 'messages'){ ?>
<!-- Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo label('close'); ?>"></button>
      </div>
      <div class="modal-body">
        <img id="modalImage" src="" class="img-fluid" alt="<?php echo label('preview'); ?>">
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
  // When any image with class 'dynamic-image' is clicked
  $('.img-thumbnail').on('click', function () {
    // Get the src of the clicked image
    var imageSrc = $(this).attr('src');
    
    // Set the src to the modal image
    $('#modalImage').attr('src', imageSrc);
  });
});



    function toggleSendText() {
        const input = document.getElementById('messageInput');
        const sendText = document.getElementById('sendText');
        const attachIcon = document.getElementById('attachIcon');
        
        if (input.value.trim() !== '' || document.getElementById('mediaPreview').children.length > 0) {
            sendText.style.display = 'inline-block';
            attachIcon.style.display = 'none';
        } else {
            sendText.style.display = 'none';
            attachIcon.style.display = 'inline-block';
        }
    }

    function previewMedia(event) {
        const file = event.target.files[0];
        if (!file) return;

        const mediaPreview = document.getElementById('mediaPreview');
        mediaPreview.innerHTML = '';

        const fileURL = URL.createObjectURL(file);
        const isVideo = file.type.startsWith('video/');

        const mediaElement = document.createElement(isVideo ? 'video' : 'img');
        mediaElement.src = fileURL;
        mediaElement.controls = isVideo;
        
        const closeButton = document.createElement('button');
        closeButton.innerHTML = '&times;';
        closeButton.classList.add('remove-media');
        closeButton.onclick = () => {
            mediaPreview.innerHTML = '';
            document.getElementById('fileInput').value = '';
            toggleSendText();
        };

        const mediaContainer = document.createElement('div');
        mediaContainer.style.position = 'relative';
        mediaContainer.appendChild(mediaElement);
        mediaContainer.appendChild(closeButton);
        
        mediaPreview.appendChild(mediaContainer);
        toggleSendText();
    }

    function sendMessage() {
        alert('Message sent!');
    }
</script>
<?php } ?>