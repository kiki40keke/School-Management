<?php

$titlepage = "Page introuvable - Erreur 404";

$meta_image="img/about/1551659700811.jpeg";
$meta_keywords="école de technologie avancée, ETA";
$meta_description="Désolé, la page que vous recherchez est introuvable. Veuillez vérifier l'URL et réessayer, ou utilisez notre fonction de recherche pour trouver ce que vous cherchez.";
$meta_robot="index,Follow";
$canonical="https://eta-edu.org/none/";
?>

<?php ob_start(); ?>
    <!-- Content
    ============================================= -->
    <section id="content">
        <div class="content-wrap">
            <div class="container clearfix">

                <div class="row align-items-center col-mb-80">

                    <div class="col-lg-6">
                        <div class="error404 center">404</div>
                    </div>

                    <div class="col-lg-6">

                        <div class="heading-block text-center text-lg-left border-bottom-0">
                            <h4>Ooopps ! La page que vous recherchiez n'a pu être trouvée.</h4>
                            <span>Essayez de rechercher la meilleure correspondance ou parcourez les liens ci-dessous :</span>
                        </div>

                        <form action="#" method="get" class="mb-5">
                            <div class="input-group input-group-lg">
                                <input type="text" class="form-control" placeholder="Rechercher des pages...">
                                <div class="input-group-append">
                                    <button class="btn btn-danger" type="button">Rechercher</button>
                                </div>
                            </div>
                        </form>

                        <div class="row col-mb-30">

                            <div class="col-6 col-sm-4 widget_links">
                                <ul>
                                    <li><a href="<?=$this->generatepath('client')?>">Accueil</a></li>
                                    <li><a href="<?=$this->generatepath('client-about')?>">A Propos</a></li>
                                    <li><a href="<?=$this->generatepath('client-admission')?>">Admissions</a></li>
                                </ul>
                            </div>

                            <div class="col-6 col-sm-4 widget_links">
                                <ul>
                                    <li><a href="<?=$this->generatepath('client-program')?>">Programmes</a></li>
                                    <li><a href="<?=$this->generatepath('client-galery')?>">Galerie</a></li>
                                    <li><a href="<?=$this->generatepath('client-contact')?>">Contact</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section><!-- #content end -->
<?php $content = ob_get_clean(); ?>

<?php require('templates/layout.php') ?>