<?php $page = 'catalog_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
                            <form action="<?php echo URLROOT; ?>/catalogs/settings"
                                          method="post"
                                          autocomplete="off"
                                          enctype="multipart/form-data">
    <div class="card mb-3">
        <div class="card-body">
            <ul class="nav nav-tabs nav-justified">
                <li class="nav-item"><a data-bs-toggle="tab" href="#panel_short_codes"
                                        class="active nav-link"><?php echo label('short_codes'); ?></a></li>
                    <li class="nav-item"><a data-bs-toggle="tab"
                                            href="#panel_payment_settings"
                                            class="nav-link text-nowrap"><?php echo label('payment_settings'); ?></a>
                    </li>
            </ul>
            <div class="tab-content">
                <div id="panel_short_codes" class="tab-pane active" role="tabpanel"
                     aria-labelledby="panel_short_codes_tab">
			                    <div class="row my-3">
			                        <div class="col-sm-3">
			                                <label class="fw-bold"><?php echo label('short_code'); ?> <span
			                                            class="symbol required"></span></label>
			                            </div>
			                            <div class="col-sm-9">
			                                <label class="fw-bold"><?php echo label('description'); ?> <span
			                                            class="symbol required"></span></label>
														</div>
														</div>
			                    	<?php foreach(cshort_codes() as $key=>$sc){ ?>
			                    <div class="row border-bottom p-1- mb-1">
			                        <div class="col-sm-3">
			                                <input type="text" value="<?php echo $sc->cshort_code; ?>"
			                                       class="form-control-plaintext" id="cshort_code" name="cshort_code[]" required readonly>
			                                <input type="hidden" value="<?php echo $sc->cshort_code_id; ?>"
			                                       class="form-control" id="cshort_code_id" name="cshort_code_id[]">
			                            </div>
			                            <div class="col-sm-9">
			                                <input type="text" class="form-control mceEditor" id="cshort_code_description" name="cshort_code_description[]"
			                                          value="<?php echo html_decode($sc->cshort_code_description); ?>" required>
			                    </div>
			                    </div>
			                        <?php } ?>
			                            <div class="mb-3">
			                                <button class="btn btn-primary btn-wide float-end" type="submit">
			                                    <?php echo label('update_short_codes'); ?>
			                                </button>
			                            </div>
			        </div>
                <div id="panel_payment_settings" class="tab-pane fade">
                </div>
            </div>
        </div>
    </div>
							</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>