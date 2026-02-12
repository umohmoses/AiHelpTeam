<?php require 'header.php'; ?>
<?php echo card_div(); ?>
    <section class="bg-half-170 bg-light d-table w-100">
        <div class="container">
            <div class="row mt-5 justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="pages-heading">
                        <h4 class="title mb-0"> <?php echo '404'; ?> </h4>
                    </div>
                </div><!--end col-->
            </div><!--end row-->

            <div class="position-breadcrumb">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb bg-white rounded shadow mb-0 px-4 py-2">
                        <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>"><?php echo label('home'); ?></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo '404'; ?></li>
                    </ul>
                </nav>
            </div>
        </div> <!--end container-->
    </section><!--end section-->

    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php echo label('page_not_found'); ?>
                </div>
            </div>
        </div>
    </section>
<?php require 'footer.php'; ?>