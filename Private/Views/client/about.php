<?php 
$titlepage = "Notre école"; 
$meta_image="img/about/Dspaecial-9.jpg";
$meta_keywords="Éducation supérieure, réseautage professionnel,école de technologie avancée, ETA";
$meta_description="Découvrez notre école professionnelle de renommée mondiale et notre engagement envers l'excellence académique et professionnelle. Notre équipe de professeurs expérimentés est déterminée à aider les étudiants à atteindre leurs objectifs professionnels. Découvrez nos programmes de diplôme, nos options de formation continue et rejoignez notre communauté de professionnels passionnés dès aujourd'hui.";
$meta_robot="index,Follow";
$canonical="https://eta-edu.org/about/";
$about=$params['about'];
$alladministrartion=$params['alladministrartion'];
$alltestimonials=$params['alltestimonials'];
?>

<?php ob_start(); ?>
		<!-- Page Title
		============================================= -->
		<section id="page-title" style="background-color: #D6EAF8;">

			<div class="container clearfix">
			<h1>Notre école</h1>
			<span>Un réseau de partenaires professionnels pour une immersion totale dans le monde du travail</span>
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=$this->generatepath('client')?>">Accueil</a></li>
					<li class="breadcrumb-item active" aria-current="page">Notre école</li>
				</ol>
			</div>

		</section><!-- #page-title end -->

        <!-- Content
		============================================= -->
		<section id="content">
			<div class="content-wrap">
				<div class="container clearfix">

					<div class="row col-mb-50 mb-0">

						<div class="col-lg-4">

							<div class="heading-block fancy-title border-bottom-0 title-bottom-border">
								<h4>Notre<span> Objectif </span>.</h4>
							</div>

							<p><?= $about->objective ?>.</p>

						</div>

						<div class="col-lg-4">

							<div class="heading-block fancy-title border-bottom-0 title-bottom-border">
								<h4>Notre <span>Mission</span>.</h4>
							</div>

							<p><?= $about->mission ?></p>

						</div>

						<div class="col-lg-4">

							<div class="heading-block fancy-title border-bottom-0 title-bottom-border">
								<h4>Notre <span>Vision</span>.</h4>
							</div>

							<p><?= $about->vision ?> </p>

						</div>

						


					</div>

				</div>

				

				<div class="row clearfix align-items-stretch bottommargin-lg">

					<div class="col-lg-3 col-md-6 dark center col-padding" style="background-color: red;">
						<i class="i-plain i-xlarge mx-auto icon-users"></i>
						<div class="counter counter-lined"><span data-from="0" data-to="2500" data-refresh-interval="50" data-speed="2000"></span></div>
						<h5>Étudiants de 2017 à 2023</h5>
					</div>

					<div class="col-lg-3 col-md-6 dark center col-padding" style="background-color: #0474c4;">
						<i class="i-plain i-xlarge mx-auto icon-graduation-cap"></i>
						<div class="counter counter-lined"><span data-from="0" data-to="1000" data-refresh-interval="25" data-speed="2500"></span></div>
						<h5>Étudiants diplômés</h5>
					</div>

					<div class="col-lg-3 col-md-6 dark center col-padding" style="background-color: red;">
						<i class="i-plain i-xlarge mx-auto icon-briefcase"></i>
						<div class="counter counter-lined"><span data-from="0" data-to="500" data-refresh-interval="15" data-speed="3500"></span></div>
						<h5>Étudiants intégrant le marché haïtien</h5>
					</div>

					<div class="col-lg-3 col-md-6 dark center col-padding" style="background-color: #0474c4;">
						<i class="i-plain i-xlarge mx-auto icon-globe"></i>
						<div class="counter counter-lined"><span data-from="0" data-to="300" data-refresh-interval="10" data-speed="2700"></span></div>
						<h5>Étudiants travaillant à l'échelle internationale</h5>
					</div>


				</div>

				<div class="row align-items-stretch">

					<div class="col-md-5 col-padding min-vh-75" style="background: url('<?=SCRIPTS?>storage/<?= $about->image_presentation ?>') center center no-repeat; background-size: cover;"></div>

					<div class="col-md-7 col-padding">
						<div>
							<div class="heading-block">
								<h3>Présentation </h3>
							</div>

							<div class="row col-mb-50">

								<div class="col-lg-12">
								<?= $about->presentation ?>
								</div>



							</div>

						</div>
					</div>

				</div>

				<div class="row align-items-stretch bottommargin-lg" style="background-color: #D6EAF8;">

					<div class="col-md-5 col-padding min-vh-75 order-md-last" style="background: url('<?=SCRIPTS?>storage/<?= $about->image_philosophie ?>') center center no-repeat; background-size: cover;"></div>

					<div class="col-md-7 col-padding">
						<div>
							<div class="heading-block">
								<h3>Philosophie et Devise</h3>
							</div>

							<div class="row col-mb-50">

								<div class="col-lg-12">
								<?= $about->philosophy ?>									
								</div>



							</div>

						</div>
					</div>

				</div>

				<div class="container clearfix">

					<div class="row col-mb-50 mb-0">

						

						<div class="col-lg-12">

							<div class="heading-block fancy-title border-bottom-0 title-bottom-border">
								<h4>Notre <span>règlement intérieur</span>.</h4>
							</div>

							<p>Notre école croit en l'importance d'un environnement d'apprentissage harmonieux et respectueux, où chaque élève peut s'épanouir. Pour garantir cela, nous avons établi un règlement intérieur détaillé qui énonce les droits, les responsabilités et les attentes de tous les membres de notre communauté scolaire. Ce règlement intérieur s'applique à tous les élèves, les parents et le personnel enseignant. </p>
							<p>Nous vous encourageons vivement à prendre connaissance de notre règlement intérieur en cliquant sur le lien ci-dessous. Cela vous aidera à comprendre les valeurs, les normes et les procédures que nous avons mises en place pour assurer un environnement d'apprentissage positif et sûr pour tous.</p>
							<p><a href="#" id="view-pdf-btn" onclick="previewFile()" class="button button-circle button-xlarge button-reveal text-right ls0 m-0" style="padding-left: 60px;padding-right: 60px;"><span>Voir notre règlement</span><i class="icon-line-arrow-right"></i></a>
								</p>
							<p></p>

						</div>


					</div>

				</div>

				<div class="fancy-title title-border">
					<h3>L'administration</h3>
				</div>

				<div class="container clearfix">
				
					
					<p>Nous avons une équipe administrative dynamique et soucieuse d’une bonne qualité de formation. Quant à nos professeurs, ils sont tous chevronnés avec beaucoup expériences sur le marché, ils sont les meilleurs et des honnêtes et infatigables hommes et femmes responsables et très motivantes.</p>


					<div class="row col-mb-50 mb-0">
						<?php foreach($alladministrartion as $administrartion): ?> 

						<div class="col-lg-3 col-md-6">

							<div class="team">
								<div class="team-image">
									<img src="<?=SCRIPTS?>storage/<?= $administrartion->picture_admin ?>" alt="<?= $administrartion->last_name_person ?> <?= $administrartion->first_name_person ?>" class="rounded-circle">
								</div>
								<div class="team-desc">
									<div class="team-title"><h4><?= $administrartion->last_name_person ?> <?= $administrartion->first_name_person ?></h4><span><?= $administrartion->function_admin ?></span></div>
									
								</div>
							</div>

						</div>
						<?php endforeach; ?>

					</div>
				</div>



				<!-- #temoignage -->
				<div class="section footer-stick" style="background-color: #D6EAF8;">
				  
				  <h4 class="text-uppercase center">CE QUE  <span>LES ÉTUDIANTS</span> DISENT?</h4>
  
				  <div class="fslider testimonial testimonial-full text-center" data-animation="fade" data-arrows="false">
					  <div class="flexslider">
						  <div class="slider-wrap">
							  <?php foreach($alltestimonials as $testimonial): ?> 
							  <div class="slide">
								  <div class="row flex-column gy-3 align-items-center">
									  <div class="col-auto pt-1">
										  <img class="rounded-circle" src="<?=SCRIPTS?>storage/<?= $testimonial->image_testimonial ?>" width="72" height="72" alt="témoignage  <?= $testimonial->name_testimonial ?>">
									  </div>
									  <div class="col-lg-6 mb-3">
										  <p class="mb-3 fs-5 font-secondary"><?= $testimonial->description_testimonial ?></p>
										  <h4 class="h6 mb-0 fw-medium"><?= $testimonial->name_testimonial ?></h4>
										  <small class="text-muted"><?= $testimonial->profession_testimonial ?>.</small>
									  </div>
								  </div>
							  </div>
							  <?php endforeach; ?>
							  
						  </div>
					  </div>
				  </div>
  
			  </div>
			</div>
		</section><!-- #content end -->

<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<script src="https://acrobatservices.adobe.com/view-sdk/viewer.js"></script>
<script type="text/javascript" src="<?=SCRIPTS?>js/index.js"></script>
<?php $scripts = ob_get_clean();?>

<?php require('templates/layout.php') ?>