<?php
$program = $params['program'];
$session = $params['session'];
$numbercourse = $params['numbercourse'];
$detailSession = $params['detailSession'];
$allprogram=$params['allprogram'];

$titlepage = 'Programme: ' . $program->name_program;
$meta_image = $program->picture_program;
$meta_keywords = 'Programme: ' . $program->name_program . ' ' . 'Formation: ' . $program->name_program;
$meta_description = $program->seo_program;
$meta_robot = "index,Follow";
$canonical = $this->generatepath('client-program-single', ['id_program' => $program->id_program]);
$url="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>

<?php ob_start(); ?>
<!-- Page Title
		============================================= -->
<section class="page-title page-title-center bg-transparent">
    <div class="container">
        <div class="page-title-row">

            <div class="page-title-content">
                <h1><?= $program->name_program ?></h1>
                <span>Section: <?= $program->title_program_type ?></span>
            </div>

        </div>
    </div>
</section><!-- .page-title end -->

<!-- Content
		============================================= -->
<section id="content">
    <div class="content-wrap">
        <div class="container">

            <div class="row g-5 py-md-5">

                <!-- Portfolio Single Image
						============================================= -->
                <div class="col-lg-7 col-xl-8 portfolio-single-image">
                    <a href="#">
                        <img src="<?= SCRIPTS ?>storage/<?= $program->picture_program ?>" alt="<?= $program->name_program ?>" class="rounded-6">
                    </a>

                </div><!-- .portfolio-single-image end -->

                <!-- Portfolio Single Content
						============================================= -->
                <div class="col-lg-5 col-xl-4 portfolio-single-content px-5 ps-xl-5 pt-xl-4">


                    <!-- Portfolio Single - Meta
							============================================= -->
                    <div class="row g-4 mt-4 mb-6">
                        

                        <div class="col-6">
                            <h5 class="mb-2">Frais d'inscription</h5>
                            <p class="text-medium op-08 mb-0"><?php if($detailSession!=null){echo $detailSession->registration_fee." HTG";}else{echo "non défini";} ?></p>
                        </div>

                        <div class="col-6">
                            <h5 class="mb-2">Frais d'entrée </h5>
                            <p class="text-medium op-08 mb-0"><?php if($detailSession!=null){echo $detailSession->entrance_fee." HTG";}else{echo "non défini";} ?></p>
                        </div>

                        <div class="col-6">
                            <h5 class="mb-2">Versement par 
                                <?php if($detailSession!=null){
                                                if($detailSession->enabled_month_fee==='oui'){
                                                            echo " mois";
                                                }
                                                else{
                                                   echo " session";
                                                }
                                }else{echo "mois";} ?>
                            </h5>
                            <p class="text-medium op-08 mb-0"><?php if($detailSession!=null){echo $detailSession->session_or_month_fee." HTG";}else{echo "non défini";} ?></p>
                        </div>

                       

                        <div class="col-6">
                            <h5 class="mb-2">Durée</h5>
                            <p class="text-medium op-08 mb-0"><?= $program->range_program_duration ?> mois</p>
                        </div>

                        <div class="col-6">
                            <h5 class="mb-2">Session</h5>
                            <p class="text-medium op-08 mb-0"><?= $session ?></p>
                        </div>

                        <div class="col-6">
                            <h5 class="mb-2">Cours</h5>
                            <p class="text-medium op-08 mb-0"><?= $numbercourse ?></p>
                        </div>


                    </div>

                    <!-- Portfolio Single - Description
							============================================= -->
                    <h2 class="fs-3 fw-bold">Coût de la formation</h2>
                        <?php if($detailSession!=null){echo $detailSession->details_fee_program;}else{echo "non défini";} ?>
                    <!-- Portfolio Single - Description End -->
                    <br>


                    <?php if($program->file_program!=null):?>

                    <a href="#" id="view_btn_program" onclick="previewFile()" class="text-medium">Voir la fiche technique <i class="bi-arrow-up-right-circle-fill ms-1 align-middle fs-5 position-relative" style="top:-2px;"></i></a>
                    <?php endif?>

                    <br>
                    <a href="<?=$this->generatepath('client-admission')?>" class="text-medium">demande d'admission <i class="bi-arrow-up-right-circle-fill ms-1 align-middle fs-5 position-relative" style="top:-2px;"></i></a>

                    <!-- Portfolio Single - Share
							============================================= -->
                    <div class="card mt-6 pt-4 border-0 border-top rounded-0 border-default">
                        <div class="card-body p-0">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="fs-6 fw-semibold mb-0">Partager:</h6>
                                <div class="d-flex">
                                    <a href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode($url); ?>" class="social-icon si-small text-white border-transparent rounded-circle bg-facebook" title="Facebook" target="_blank" rel="noopener">
                                        <i class="fa-brands fa-facebook-f"></i>
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>

                                    <a href="https://twitter.com/intent/tweet/?text=<?php echo urlencode($program->seo_program) ?>&amp;url=<?php echo urlencode($url) ?>" class="social-icon si-small text-white border-transparent rounded-circle bg-x-twitter" title="Twitter" target="_blank" rel="noopener">
                                        <i class="fa-brands fa-x-twitter"></i>
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </a>

                                   

                                    <a href="whatsapp://send?text=<?php echo urlencode($program->name_program) ?>%20<?php echo urlencode($url) ?>" class="social-icon si-small text-white border-transparent rounded-circle bg-whatsapp" title="Whatsapp" target="_blank" rel="noopener">
                                        <i class="fa-brands fa-whatsapp"></i>
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>

                                    <a href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo urlencode($url) ?>&amp;title=<?php echo urlencode($program->name_program) ?>&amp;summary=<?php echo urlencode($program->seo_program) ?>&amp;source=<?php echo urlencode($url) ?>" class="social-icon si-small text-white border-transparent rounded-circle bg-linkedin" title="linkedin" target="_blank" rel="noopener">
                                        <i class="fa-brands fa-linkedin"></i>
                                        <i class="fa-brands fa-linkedin"></i>
                                    </a>

                                    <a href="mailto:?subject=<?php echo urlencode($program->name_program) ?>&amp;body=<?php echo urlencode($url) ?>" class="social-icon si-small text-white border-transparent rounded-circle bg-email3 me-0" title="Mail" target="_self" rel="noopener">
                                        <i class="fa-solid fa-envelope"></i>
                                        <i class="fa-solid fa-envelope"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Portfolio Single - Share End -->

                </div><!-- .portfolio-single-content end -->

                <div class="col-12 mt-5">

                    <div class="mb-0">

                        <ul class="nav canvas-tabs tabs nav-tabs mb-3" id="tab-1" role="tablist" style="--bs-nav-link-font-weight: 500;">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="canvas-tabs-1-tab" data-bs-toggle="pill" data-bs-target="#tabs-1" type="button" role="tab" aria-controls="canvas-tabs-1" aria-selected="true"><i class="me-1 bi-justify"></i><span class="d-md-inline-block">
                                        Presentation</span></a></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="canvas-tabs-2-tab" data-bs-toggle="pill" data-bs-target="#tabs-2" type="button" role="tab" aria-controls="canvas-tabs-2" aria-selected="false"><i class="me-1 bi-info-circle-fill"></i><span class="d-md-inline-block">
                                        Description</span></a></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="canvas-tabs-3-tab" data-bs-toggle="pill" data-bs-target="#tabs-3" type="button" role="tab" aria-controls="canvas-tabs-3" aria-selected="false"><i class="me-1 bi-star-fill"></i>
                                    <span class="d-md-inline-block">Cours</span></a></button>
                            </li>
                        </ul>

                        <div id="canvas-tab-alt-content" class="tab-content">
                            <div class="tab-pane fade show active" id="tabs-1" role="tabpanel" aria-labelledby="canvas-tabs-1-tab" tabindex="0">
                                <?=$program->profile_program ?>
                            </div>
                            <div class="tab-pane fade" id="tabs-2" role="tabpanel" aria-labelledby="canvas-tabs-2-tab" tabindex="0">
                                <?=$program->description_program ?>
                            </div>
                            <div class="tab-pane fade" id="tabs-3" role="tabpanel" aria-labelledby="canvas-tabs-3-tab" tabindex="0">
                                <?=($program->course_grid_program) ?>
                            </div>

                        </div>
                        <?php if($program->file_program!=null):?>

                        <a href="#" id="view_btn_program" onclick="previewFile()" class="text-medium">Voir plus dans la fiche technique <i class="bi-arrow-up-right-circle-fill ms-1 align-middle fs-5 position-relative" style="top:-2px;"></i></a>
                        <?php endif?>


                    </div>

                </div>
            </div>

            

            <!-- Related Portfolio Items
					============================================= -->
            <h4 class="fs-4 fw-medium">Formations connexes</h4>

            <div id="related-portfolio" class="owl-carousel portfolio-carousel carousel-widget" data-margin="20" data-pagi="false" data-autoplay="5000" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
                 <?php foreach($allprogram as $programs): ?> 
                    <div class="oc-item">
                        <div class="portfolio-item">
                            <div class="portfolio-image">
                                <a href="<?=$this->generatepath('client-program-single',['id_program'=>$programs->id_program])?>">
                                    <img src="<?=SCRIPTS?>storage/<?= $programs->picture_program ?>" alt="<?= $programs->name_program ?>">
                                </a>
                                <div class="bg-overlay">
                                    <div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-speed="350">
                                        <a href="<?=$this->generatepath('client-program-single',['id_program'=>$programs->id_program])?>" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeInUpSmall" data-hover-speed="350"><i class="uil uil-ellipsis-h"></i></a>
                                    </div>
                                    <div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-speed="350"></div>
                                </div>
                            </div>
                            <div class="portfolio-desc">
                                <h3><a href="<?=$this->generatepath('client-program-single',['id_program'=>$programs->id_program])?>"><?= $programs->name_program ?></a></h3>
                                <span><a href="#">Durée:</a> <a href="#"><?= $programs->range_program_duration ?> mois</a></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div><!-- .portfolio-carousel end -->

        </div>
    </div>
</section><!-- #content end -->
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<?php if($program->file_program!= null && $program->file_program!='') :?>
<script src="https://acrobatservices.adobe.com/view-sdk/viewer.js"></script>
<script>
    const viewerConfig = {
    embedMode: "LIGHT_BOX"
};
    /* Wait for Adobe Acrobat Services PDF Embed API to be ready and enable the View PDF button */
document.addEventListener("adobe_dc_view_sdk.ready", function () {
    document.getElementById("view_btn_program").disabled = false;
});
function previewFile()
{
    /* Initialize the AdobeDC View object */
    var adobeDCView = new AdobeDC.View({
        /* Pass your registered client id */
        clientId: "643042cb628649749b7561499462c4fe"
    });

    /* Invoke the file preview API on Adobe DC View object */
    adobeDCView.previewFile({
        /* Pass information on how to access the file */
        content: {
            /* Location of file where it is hosted */
            location: {
                url: "https://eta-edu.org<?=SCRIPTS?>storage/<?= $program->file_program ?>",
                /*
                If the file URL requires some additional headers, then it can be passed as follows:-
                header: [
                    {
                        key: "<HEADER_KEY>",
                        value: "<HEADER_VALUE>",
                    }
                ]
                */
            },
        },
        /* Pass meta data of file */
        metaData: {
            /* file name */
            fileName: "<?= $program->name_program ?>.pdf"
        }
    }, viewerConfig);
};

</script>
<?php endif?>
<?php $scripts = ob_get_clean();?>


<?php require('templates/layout.php') ?>