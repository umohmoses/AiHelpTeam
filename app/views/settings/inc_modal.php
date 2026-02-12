<script>
    function view_image(item_name, item_id) {
        var delay = 2;
        if (item_id == undefined) {
            item_id = 0;
        }
        $('.modal-body').load("<?php echo URLROOT; ?>/settings/homepage_codes_item_modal_contents/" + item_name + "/" + item_id, function () {
            $('#homepage_codes_item_modal').modal({show: true});
        });
    }
</script>


<div class="modal fade" id="image_modal" tabindex="-1" aria-labelledby="image_modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body"></div>
        </div>
    </div>
</div>