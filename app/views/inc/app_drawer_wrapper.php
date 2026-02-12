<div class="app-wrapper-footer">
    <div class="app-footer">
        <div class="app-footer-inner">
            <div class="app-footer-left">
                <?php echo company(1)->company_name; ?>
            </div>
            <?php if(isSuperAdmin()){ ?>
            <div class="app-footer-right">
                v<?php echo getOption('system_version'); ?>
            </div>
            <?php } ?>
        </div>
    </div>
</div>
</div>
</div>
</div>