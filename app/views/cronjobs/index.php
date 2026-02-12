<?php $page = 'cronjobs'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                Cron URL : <a href="<?php echo URLROOT . "/cronjobs/?option=run_cronjob"; ?>"
                              class="text-danger"><i><?php echo URLROOT . "/cronjobs/?option=run_cronjob"; ?></i></a> <a
                        href="<?php echo URLROOT . "/cronjobs/?option=run_cronjob"; ?>" class="text-danger">
                    <button class="btn btn-primary btn-o float-end"><?php echo label('run_manually'); ?></button>
                </a>
                <p><?php echo label('cron_command'); ?> : <code>wget -q
                        -O- <?php echo URLROOT . "/cronjobs/?option=run_cronjob"; ?></code></p>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="alert alert-primary">
            <strong><?php echo label('last_cronjob_was_done_at'); ?>
                <mark><?php echo !empty(getOption('last_cronjob')) ? dateTimeFormat(getOption('last_cronjob')) : label('never'); ?></mark>
            </strong>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>