<?php $exclude = TRUE; ?>
<?php require 'head.php'; ?>
    <div class="eai-container">
<?php require_once('header.php'); ?>
    <section class="section section-sm section-bottom-0 pb-5"
             style="background-image: <?php echo getOption('homepage_gradient_colour'); ?>">
        <div class="container">
            <div class="section-content">
                <div class="row g-gs justify-content-center">
                    <div class="col-md-9 col-lg-7 col-xl-6 col-xxl-5">
                        <?php if (getOption('not_found_public_image')) { ?>
                            <div class="block-gfx">
                                <img class="w-100 rounded-5"
                                     src="<?php echo URLROOT . '/app' . MEDIA_FOLDER; ?>/<?php echo getOption('not_found_public_image'); ?>"
                                     alt="<?php echo label('404'); ?>">
                            </div>
                        <?php } ?>
                        <div class="block-text text-center mt-4"><h3
                                    class="title"><?php echo getOption('not_found_public_title'); ?></h3>
                            <p><?php echo getOption('not_found_public_description'); ?></p></div>
                    </div>
                </div>
            </div>
    </section>
<?php require 'footer.php'; ?>