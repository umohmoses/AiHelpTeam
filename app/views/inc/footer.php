<?php if (isLoggedIn()) { ?>
    </div>
    </div>
    <?php
    include('app_drawer_wrapper.php');
    ?>
    <div class="app-drawer-overlay d-none animated fadeIn"></div>
<?php } else { ?>
    </div>
    </div>
    </div>
<?php } ?>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/jquery/jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/popper/popper.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/moment/moment.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/Chart.js/chart.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/html2canvas/html2canvas.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/jspdf/jspdf.umd.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/dompurify/purify.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/metismenu.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/menu.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/charts.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/export.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/custom.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/bootstrap-select/js/bootstrap-select.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/tinymce/tinymce.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/dropzone/dropzone.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/highlight/highlight.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/markdown-it/markdown-it.min.js"></script>
</body>
</html>
<script>
    var GraphLabels = <?php echo json_encode(graph_labels()); ?>;
</script>
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    });
</script>
<script>
    tinymce.init({
        selector: "textarea.mceEditor",
        plugins: [
            "code ",
            "paste"
        ],
        toolbar: "undo redo | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link code ",
        menubar: false,
        statusbar: false,
        content_style: ".mce-content-body {font-size:15px;font-family:Arial,sans-serif;}",
        forced_root_block: false,
        height: 250
    });
</script>
<script type="text/javascript">
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src="https://aihelpteam.com/embedded/js/jo9d1v96/eais6q85vere1";
s1.charset="UTF-8";
s1.setAttribute("crossorigin","*");
s0.parentNode.insertBefore(s1,s0);
})();
</script>