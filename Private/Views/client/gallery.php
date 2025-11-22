<?php 
$titlepage = "Notre Galerie";
$meta_image="img/about/Cspaecial-25.jpg";
$meta_keywords="collection ETA,galerie ETA,école de technologie avancée, ETA";
$meta_description="Découvrez notre collection de photos et d'images étonnantes dans notre galerie en ligne. Des œuvres d'art originales et diverses, exposant une multitude de styles et de techniques. Explorez nos photos et trouvez la pièce parfaite pour votre collection.";
$meta_robot="index,Follow";
$canonical="https://eta-edu.org/gallery/";
$allpicture=$params['allpicture'];
?>

<?php ob_start(); ?>

		<!-- Page Title
		============================================= -->
		<section id="page-title" style="background-color: #D6EAF8;">

			<div class="container clearfix">
				<h1>Notre Galerie</h1>
				<span>Illustrez votre succès avec notre galerie professionnelle : découvrez les moments forts de nos étudiants et de nos diplômés</span>
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=$this->generatepath('client')?>">Accueil</a></li>
					<li class="breadcrumb-item active" aria-current="page">Galerie</li>
				</ol>
			</div>

		</section><!-- #page-title end -->

		<!-- Content
		============================================= -->
		<section id="content">
			<div class="content-wrap">
				<div class="container clearfix">
				<div class="masonry-thumbs grid-container row row-cols-4" data-big="3" data-lightbox="gallery">
						<?php foreach($allpicture as $gallery): ?>
						<a class="grid-item" href="<?=SCRIPTS?>storage/<?= $gallery->picture_galery ?>" data-lightbox="gallery-item"><img class="lazy" data-src="<?=SCRIPTS?>storage/<?= $gallery->picture_galery ?>" alt="<?= $gallery->title_picture_galery ?> | Galerie ETA"></a>
						<?php endforeach; ?>
					</div>
					<div class="divider"><i class="icon-circle"></i></div>

					</div>
			</div>
		</section><!-- #content end -->

<?php $content = ob_get_clean(); ?>



<?php require('templates/layout.php') ?>