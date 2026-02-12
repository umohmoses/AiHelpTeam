<div class="scrollbar-sidebar">
    <div class="app-sidebar-inner">
        <ul class="vertical-nav-menu">
            <?php if (!isSuperAdmin()) { ?>
                <li class="my-3">
                    <div class="border border-dark bg-light w-100 rounded-2 py-1 px-1">
                        <p class="h5 fw-bold text-dark mr-1 border-bottom w-100">
                            <?php
                                $subscription = has_valid_subscription(user_id());
                                if($subscription){
                                $package = package($subscription->package_id);
                                echo $package->package_name;
                                }else{
                                    echo label('no_active_subscription');
                                }
                                ?></p>
                                <?php
                                if($subscription){ ?>
                        <span class="h6 fw-bold text-primary mr-1 user_remaining_chat_assistants"><?php echo (user(user_id())->user_remaining_chat_assistants == -1) ? label('unlimited') : (int)user(user_id())->user_remaining_chat_assistants; ?></span>
                        <span class="text-dark"><?php echo label('chat_assistants_left'); ?></span><br/>
                        <span class="h6 fw-bold text-primary mr-1 user_remaining_trained_models"><?php echo (user(user_id())->user_remaining_trained_models == -1) ? label('unlimited') : (int)user(user_id())->user_remaining_trained_models; ?></span>
                        <span class="text-dark"><?php echo label('trained_models_left'); ?></span><br/>
                        <span class="h6 fw-bold text-primary mr-1 user_remaining_chat_files"><?php echo (user(user_id())->user_remaining_chat_files == -1) ? label('unlimited') : (int)user(user_id())->user_remaining_chat_files; ?></span>
                        <span class="text-dark"><?php echo label('files_left'); ?></span><br/>
                        <span class="h6 fw-bold text-primary mr-1 user_remaining_chat_links"><?php echo (user(user_id())->user_remaining_chat_links == -1) ? label('unlimited') : (int)user(user_id())->user_remaining_chat_links; ?></span>
                        <span class="text-dark"><?php echo label('links_left'); ?></span><br/>
                        <span class="h6 fw-bold text-primary mr-1 user_remaining_chat_sitemaps"><?php echo (user(user_id())->user_remaining_chat_sitemaps == -1) ? label('unlimited') : (int)user(user_id())->user_remaining_chat_sitemaps; ?></span>
                        <span class="text-dark"><?php echo label('sitemaps_left'); ?></span><br/>
                        <span class="h6 fw-bold text-primary mr-1 user_remaining_words"><?php echo (user(user_id())->user_remaining_words == -1) ? label('unlimited') : (int)user(user_id())->user_remaining_words; ?></span>
                        <span class="text-dark"><?php echo label('words_left'); ?></span><br/>
                        <?php } ?>
                    </div>
                    <span class="text-center">
					    <a class="btn btn-dark badge rounded-pill mt-1 pl-6 pr-6 text-white"
                           href="<?php echo URLROOT; ?>/packages/all"><span class="h6 text-white mr-1"><?php echo label('subscribe'); ?></span></a>
					</span>
                </li>
                 <p></p>
                <ul><li>
                    <!-- Quick Guide Button -->
<button id="quick-guide-btn">Quick Guide</button>

<!-- Popup Modal -->
<div id="guide-popup" class="popup">
    <div class="popup-content">
        <span id="close-btn" class="close-btn">&times;</span>
        <<p>&nbsp;</p>
<p><strong>Quick Guide to Configuring the AIHelpTeam Chatbot<br /><br /><span style="text-decoration: underline;"><span style="color: #0000ff; text-decoration: underline;">Chatbot for website</span></span></strong></p>
<p><strong>Step 1: Choose any of the AI toolkit below and configure it</strong></p>
<ol>
<li><strong>Chat Assistants:</strong> Choose and set up a chatbot assistant with details like name, profession, logo, and detailed guiding prompt.</li>
<li><strong>Fine-Tuning:</strong> Upload training files (JSONL) to personalize responses based on your business.</li>
<li><strong>Chat Files:</strong> Upload business or product documentations in JSON format for the chatbot to reference (e.g., workflow, policies).</li>
<li><strong>Chat Links:</strong> Include links to FAQs or product information for the chatbot to access.</li>
</ol>
<p><strong><br />Step 2: Create and integrate Chat Widgets into your website</strong></p>
<ol>
<li>Create a new chatbot widget in your dashboard.</li>
<li>Embed the widget code into your website&rsquo;s HTML.</li>
<li>Test the chatbot to ensure it's working and providing accurate responses.<br /><br /></li>
</ol>
<p><strong><span style="text-decoration: underline;"><span style="color: #0000ff; text-decoration: underline;">Chatbot for Social Media<br /></span></span><br />Step 3: WhatsApp Chatbot Configuration</strong></p>
<ol>
<li><strong>Facebook Developer Setup:</strong> Create an account and set up a WhatsApp Business API app.</li>
<li><strong>Generate Credentials:</strong> Obtain the Webhook Listener, Webhook Verify Token, Access Token, Phone Number ID, API Version, and Default Response.</li>
<li><strong>Webhook Setup:</strong> Configure the webhook URL and subscribe to relevant events in your Facebook Developer Console.</li>
<li><strong>Business Profile:</strong> Set up your WhatsApp Business Profile with necessary details.</li>
<li><strong>Test &amp; Deploy:</strong> Ensure everything is functioning correctly on both your website and WhatsApp.</li>
</ol>
<p><strong>Step 4: Test &amp; Deploy</strong></p>
<ol>
<li>Test the chatbot's performance and accuracy.</li>
<li>Deploy the chatbot on your website and activate WhatsApp integration for seamless customer interactions.</li>
</ol>
<p>This setup enables a fully functional AI chatbot for website and WhatsApp integration.&nbsp;<br /><br /><strong>Note: Instagram and Facebook chatbot is in progress and will soon be launched in few weeks.</strong> </p>
    </div>
</div>

<style>
    /* Make the body scrollable */
    body {
        margin: 0;
        padding: 0;
        height: 100%;
        overflow-y: auto; /* Ensure a vertical scrollbar appears */
    }

    /* Basic styling for the button */
    #quick-guide-btn {
        padding: 10px 20px;
        font-size: 16px;
        cursor: pointer;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        position: relative;
        z-index: 10; /* Ensure the button is above other content */
    }

    /* Popup Modal - Hidden by default */
    .popup {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4); /* Background color */
    }

    /* Popup content */
    .popup-content {
        position: relative;
        margin: 15% auto;
        padding: 20px;
        background-color: white;
        border: 1px solid #888;
        width: 60%;
        height: 50%; /* Control the height of the content area */
        overflow-y: auto; /* Enable scrolling inside the popup */
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Close button */
    .close-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 30px;
        cursor: pointer;
    }

    /* Popup visibility */
    .popup.open {
        display: block;
    }
</style>

<script>
    // Get the button, popup, and close elements
    const guideBtn = document.getElementById('quick-guide-btn');
    const popup = document.getElementById('guide-popup');
    const closeBtn = document.getElementById('close-btn');

    // When the button is clicked, open the popup
    guideBtn.onclick = function() {
        popup.classList.add('open');
    }

    // When the close button is clicked, close the popup
    closeBtn.onclick = function() {
        popup.classList.remove('open');
    }

    // When clicking outside of the popup, close it
    window.onclick = function(event) {
        if (event.target == popup) {
            popup.classList.remove('open');
        }
    }
</script>

                </li></ul>

                
                
            <?php } ?>
            <li>
                <a href="<?php echo URLROOT; ?>/dashboards">
                    <?php echo navigation('dashboards')->navigation_icon; ?>
                    <?php echo label('dashboard'); ?>
                </a>
            </li>
            <?php if (!isSuperAdmin()) { ?>
                 <p></p>
                <ul><li>
                    <span class="chat-widget" style="font-size: 15px; font-weight: bold; color: blue;">
    <!-- Chat widget content here -->
    Train Bot</span>
    <br><small class="form-text text-muted">Upload FAQs, text or document to train your chatbot.</small>
</li></ul>
                <li>
                    <a href="#">
                        <?php echo navigation('assistants')->navigation_icon; ?>
                        <?php echo label('chat_assistants'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        
                        <li>
                            <a href="<?php echo URLROOT; ?>/assistants/add">
                                <span class="title"> <?php echo label('add_assistant'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/assistants/my_assistants">
                                <span class="title"> <?php echo label('my_assistants'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/assistants">
                                <span class="title"> <?php echo label('inbuilt_assistants'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('finetuning')->navigation_icon; ?>
                        <?php echo label('finetuning'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/finetuning/files">
                                <span class="title"> <?php echo label('files'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/finetuning">
                                <span class="title"> <?php echo label('finetunes'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('files')->navigation_icon; ?>
                        <?php echo label('chat_files'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/files/upload">
                                <span class="title"> <?php echo label('upload'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/files">
                                <span class="title"> <?php echo label('files'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('links')->navigation_icon; ?>
                        <?php echo label('chat_links'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/links">
                                <span class="title"> <?php echo label('links'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/links/sitemaps">
                                <span class="title"> <?php echo label('sitemaps'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('tools')->navigation_icon; ?>
                        <?php echo label('tools'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/tools/add">
                                <span class="title"> <?php echo label('add_tool'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/tools"> 
                                <span class="title"> <?php echo label('tools'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
               <?php } ?>
                
                <p></p>
<ul><li>
                    <span class="chat-widget" style="font-size: 15px; font-weight: bold; color: blue;">
    <!-- Chat widget content here -->
     Social Chatbot </span><br><small class="form-text text-muted">Connect chatbot to WhatsApp, Instagram, Facebook.</small>
</li></ul>  
            <?php if(is_addon_activated('whatsapp_business_ai_chat')){ ?>
            <li>
                <a href="#">
                    <?php echo navigation('whatsapp')->navigation_icon; ?>
                    <?php echo label('whatsapp'); ?> <span class="badge bg-danger"><?php echo label('addon'); ?></span>
                    <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                </a>
                <ul>
                    <li>
                        <a href="<?php echo URLROOT; ?>/whatsapps">
                            <span class="title"> <?php echo label('chats'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/whatsapps/files">
                            <span class="title"> <?php echo label('files'); ?> & <?php echo label('tools'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/whatsapps/settings">
                            <span class="title"> <?php echo label('settings'); ?> </span>
                        </a>
                    </li>
                </ul>
            </li>
            <?php } ?>
            <?php if(is_addon_activated('instagram_business_ai_chat')){ ?>
            <li>
                <a href="#">
                    <?php echo navigation('instagram')->navigation_icon; ?>
                    <?php echo label('instagram'); ?> <span class="badge bg-danger"><?php echo label('addon'); ?></span>
                    <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                </a>
                <ul>
                    <li>
                        <a href="<?php echo URLROOT; ?>/instagrams/messages">
                            <span class="title"> <?php echo label('messages'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/instagrams/posts">
                            <span class="title"> <?php echo label('posts'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/instagrams">
                            <span class="title"> <?php echo label('chats'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/instagrams/files">
                            <span class="title"> <?php echo label('files'); ?> & <?php echo label('tools'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/instagrams/settings">
                            <span class="title"> <?php echo label('settings'); ?> </span>
                        </a>
                    </li>
                </ul>
            </li>
                
       <?php } ?>
                    <p></p>
                    <ul><li>
                    <span class="chat-widget" style="font-size: 15px; font-weight: bold; color: blue;">
    <!-- Chat widget content here -->
     Social Shop </span><br><small class="form-text text-muted">Create an online shop to sell products on WhatsApp, Facebook, or Instagram.</small>
</li></ul>  
<?php if(is_addon_activated('catalog')){ ?>
            <li>
                <a href="#">
                    <?php echo navigation('catalog')->navigation_icon; ?>
                    <?php echo label('Create Shop'); ?> <span class="badge bg-danger"><?php echo label('addon'); ?></span>
                    <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                </a>
                
                <ul class="sub-menu">
                    <li>
                        <a href="#">
                            <span><?php echo label('Add Product'); ?></span> <i
                                    class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                        </a>
                        <ul class="sub-menu">
                            <li>
                                <a href="<?php echo URLROOT; ?>/catalogs/add"">
                                <span class="title"><?php echo label('Add Product'); ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo URLROOT; ?>/catalogs">
                                    <span class="title"><?php echo label('Products'); ?> </span>
                                </a>
                            </li>
                            <!--<li>
                                <a href="<?php echo URLROOT; ?>/catalogs/shop">
                                    <span class="title"><?php echo label('shop'); ?> </span>
                                </a>
                            </li>-->
                        </ul>
                    </li>
                    <li>
                        <a href="#">
                            <span><?php echo label('Product Category'); ?></span> <i
                                    class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                        </a>
                        <ul class="sub-menu">
                            <li>
                                <a href="<?php echo URLROOT; ?>/catalogs/add_collection">
                                    <span class="title"><?php echo label('add_category'); ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo URLROOT; ?>/catalogs/collections">
                                    <span class="title"><?php echo label('category'); ?> </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">
                            <span><?php echo label('Support departments'); ?></span> <i
                                    class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                        </a>
                        <ul class="sub-menu">
                            <li>
                                <a href="<?php echo URLROOT; ?>/catalogs/add_department">
                                    <span class="title"><?php echo label('add_department'); ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo URLROOT; ?>/catalogs/departments">
                                    <span class="title"><?php echo label('departments'); ?> </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/catalogs/orders">
                            <span class="title"><?php echo label('orders'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/catalogs/payment_settings">
                            <span class="title"><?php echo label('Payment settings'); ?> </span>
                        </a>
                    </li>
                </ul>
            </li>         

                <p></p>
    <ul><li>
                    <span class="chat-widget" style="font-size: 15px; font-weight: bold; color: blue;">
    <!-- Chat widget content here -->
    Website Chatbot </span><br><small class="form-text text-muted">Install the chatbot on your website — supports HTML, WordPress, Shopify, Wix etc.</small>
</li></ul>
                    <li><a href="#">
                        <?php echo navigation('chats')->navigation_icon; ?>
                       <strong> <?php echo label('widgets'); ?> creator</strong>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/widgets/add">
                                <span class="title"> <?php echo label('add_widget'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/widgets">
                                <span class="title"> <?php echo label('widgets'); ?> </span>
                            </a>
                        </li>
                        <!--
                        <li>
                            <a href="<?php echo URLROOT; ?>/widgets/default">
                                <span class="title"> <?php echo label('default_chat_widget'); ?> </span>
                            </a>
                        </li>-->
                    </ul>
                </li>
                <li>
                    <a href="<?php echo URLROOT; ?>/chatbots/chats">
                        <?php echo navigation('chats')->navigation_icon; ?>
                        <?php echo label('widget_chats'); ?> History
                    </a>
                </li>
                <li>
                    <a href="<?php echo URLROOT; ?>/visits">
                        <?php echo navigation('chats')->navigation_icon; ?>
                        <?php echo label('visits'); ?> Count
                    </a>
                </li>
                
            
      
            
            <?php } ?>
                    <p></p>
<ul><li>
                    <span class="chat-widget" style="font-size: 15px; font-weight: bold; color: blue;">
                    
<!-- Chat widget content here -->
     Extras Options
</li></ul> 
            <li>
                <a href="<?php echo URLROOT; ?>/servers">
                    <?php echo navigation('servers')->navigation_icon; ?>
                    <?php echo label('openai_files'); ?>
                </a>
            </li>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('servers')->navigation_icon; ?>
                        <?php echo label('servers'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/servers/add_model">
                                <span class="title"> <?php echo label('add_model'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/servers/models">
                                <span class="title"> <?php echo label('openai_models'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/servers">
                                <span class="title"> <?php echo label('openai_files'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('packages')->navigation_icon; ?>
                        <?php echo label('packages'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/packages/add">
                                <span class="title"> <?php echo label('add_package'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/packages/custom">
                                <span class="title"> <?php echo label('add_custom_package'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/packages/features">
                                <span class="title"> <?php echo label('package_features'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/packages/all">
                                <span class="title"> <?php echo label('packages'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } else { ?>
                <li>
                    <a href="<?php echo URLROOT; ?>/packages/all">
                        <?php echo navigation('packages')->navigation_icon; ?>
                        <?php echo label('packages'); ?>
                    </a>
                </li>
            <?php } ?>
            <li>
                <a href="<?php echo URLROOT; ?>/subscriptions">
                    <?php echo navigation('subscriptions')->navigation_icon; ?>
                    <?php echo label('subscriptions'); ?>
                </a>
            </li>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="<?php echo URLROOT; ?>/users">
                        <?php echo navigation('users')->navigation_icon; ?>
                        <?php echo label('users'); ?>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('assistants')->navigation_icon; ?>
                        <?php echo label('chat_assistants'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/assistants/add">
                                <span class="title"> <?php echo label('add_assistant'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/assistants">
                                <span class="title"> <?php echo label('assistants'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('pages')->navigation_icon; ?>
                        <?php echo label('pages'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/pages/add">
                                <span class="title"> <?php echo label('add_page'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/pages">
                                <span class="title"> <?php echo label('pages'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('blog')->navigation_icon; ?>
                        <?php echo label('blog'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="#">
                                <span><?php echo label('categories'); ?></span> <i
                                        class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                            </a>
                            <ul class="sub-menu">
                                <li>
                                    <a href="<?php echo URLROOT; ?>/posts/add_category"">
                                    <span class="title"><?php echo label('add_category'); ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/posts/categories">
                                        <span class="title"><?php echo label('categories'); ?> </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="#">
                                <span><?php echo label('posts'); ?></span> <i
                                        class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                            </a>
                            <ul class="sub-menu">
                                <li>
                                    <a href="<?php echo URLROOT; ?>/posts/add">
                                        <span class="title"><?php echo label('add_post'); ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/posts">
                                        <span class="title"><?php echo label('posts'); ?> </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="<?php echo URLROOT; ?>/subscribers">
                        <?php echo navigation('subscribers')->navigation_icon; ?>
                        <?php echo label('subscribers'); ?>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <?php echo navigation('newsletters')->navigation_icon; ?>
                        <?php echo label('newsletters'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/newsletters/add">
                                <span class="title"> <?php echo label('add_newsletter'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/newsletters">
                                <span class="title"> <?php echo label('newsletters'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>
            <li>
                <a href="#">
                    <?php echo navigation('tickets')->navigation_icon; ?>
                    <?php echo label('tickets'); ?>
                    <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                </a>
                <ul>
                    <li>
                        <a href="<?php echo URLROOT; ?>/tickets/add">
                            <span class="title"> <?php echo label('submit_a_ticket'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/tickets">
                            <span class="title"> <?php echo label('support_tickets'); ?> </span>
                        </a>
                    </li>
                </ul>
            </li>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('faqs')->navigation_icon; ?>
                        <?php echo label('faqs'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/faqs/add">
                                <span class="title"> <?php echo label('add_faq'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/faqs">
                                <span class="title"> <?php echo label('faqs'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="<?php echo URLROOT; ?>/themes">
                        <?php echo navigation('themes')->navigation_icon; ?>
                        <?php echo label('themes'); ?>
                    </a>
                </li>
            <?php } ?>
            <?php if ((getOption('enable_affiliate') && !isSuperAdmin()) || isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('affiliates')->navigation_icon; ?>
                        <?php echo label('affiliate_program'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/affiliates/overview">
                                <span class="title"> <?php echo label('overview'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/affiliates/referrals">
                                <span class="title"> <?php echo label('my_referrals'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/affiliates/payouts">
                                <span class="title"> <?php echo label('payouts'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('utilities')->navigation_icon; ?>
                        <?php echo label('utilities'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/utilities/logs">
                                <span class="title"> <?php echo label('activity_logs'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/utilities/backup">
                                <span class="title"> <?php echo label('database_backup'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                <a href="<?php echo URLROOT; ?>/addons">
                    <?php echo navigation('addons')->navigation_icon; ?>
                    <?php echo label('addons'); ?> <?php if(empty(addon_by_name('whatsapp_business_ai_chat')) || addon_by_name('whatsapp_business_ai_chat')->addon_status_id==3){ ?><span class="badge bg-danger">1</span> <?php } ?>
                </a>
            </li>
                <li>
                    <a href="#">
                        <?php echo navigation('settings')->navigation_icon; ?>
                        <?php echo label('settings'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/general_settings">
                                <span class="title"> <?php echo label('general_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/ai_settings">
                                <span class="title"> <?php echo label('ai_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:">
                                <span><?php echo label('homepage_sections'); ?></span> <i
                                        class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                            </a>
                            <ul>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_settings">
                                        <span class="title"><?php echo label('settings'); ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_intro">
                                        <span class="title"><?php echo label('intro'); ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_howitworks">
                                        <span class="title"><?php echo label('howitworks'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_choose">
                                        <span class="title"><?php echo label('choose'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_applications">
                                        <span class="title"><?php echo label('applications'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_pricing">
                                        <span class="title"><?php echo label('pricing'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_trust">
                                        <span class="title"><?php echo label('trust'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_features">
                                        <span class="title"><?php echo label('features'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_blog">
                                        <span class="title"><?php echo label('blog'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_faqs">
                                        <span class="title"><?php echo label('faqs'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_footer_block">
                                        <span class="title"><?php echo label('footer_block'); ?> </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript:">
                                <span><?php echo label('payment_options'); ?></span> <i
                                        class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                            </a>
                            <ul>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/payment_options/add">
                                        <span class="title"><?php echo label('add_payment_option'); ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/payment_options">
                                        <span class="title"><?php echo label('payment_options'); ?> </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/payment_settings">
                                <span class="title"> <?php echo label('payment_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/subscription_settings">
                                <span class="title"> <?php echo label('subscription_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/affiliate_settings">
                                <span class="title"> <?php echo label('affiliate_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/email_settings">
                                <span class="title"> <?php echo label('email_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/email_templates">
                                <span class="title"> <?php echo label('email_templates'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/default_currency">
                                <span class="title"> <?php echo label('default_currency'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/updates">
                                <span class="title"><?php echo label('updates'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/cronjobs">
                                <span class="title"><?php echo label('cronjobs'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>