<?php $page = 'email_templates'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
                <table class="table table-responsive table-hover">
                    <tbody>
<?php foreach (cemail_templates() as $keys => $email_template) { ?>
                        <tr>
                            <td>
                                <a href="<?php echo URLROOT; ?>/catalogs/email_template/<?php echo $email_template->cemail_template_id; ?>">
                                    <?php echo $email_template->cemail_subject; ?>
                                </a>
                            </td>
                        </tr>
<?php } ?>
                    </tbody>
                </table>
<?php require APPROOT . '/views/inc/footer.php'; ?>