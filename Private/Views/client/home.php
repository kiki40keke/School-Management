<?php 
$titlepage = "école de technologie avancée";
$meta_image="img/about/Bspaecial-31.jpg";
$meta_keywords="école professionnelle,Éducation supérieure, Diplômes professionnels,école de technologie avancée, ETA";
$meta_description="Explorez les programmes d'études supérieures de notre école professionnelle de renommée mondiale. Avec une approche pratique et une équipe de professeurs expérimentés, nous sommes là pour vous aider à atteindre vos objectifs professionnels. Découvrez notre programme de diplôme, nos options de formation continue et bien plus encore. Inscrivez-vous dès maintenant pour rejoindre notre communauté de professionnels passionnés.";
$meta_robot="index,Follow";
$canonical="https://eta-edu.org/";
$allprogram=$params['allprogram'];
$alltestimonials=$params['alltestimonials'];
$allpicture=$params['allpicture'];
?>


<?php ob_start(); ?>

<!-- Slider
		============================================= -->
	<!-- Slider
		============================================= -->
		<section id="slider" class="slider-element swiper_wrapper min-vh-50 min-vh-md-100" data-loop="true" data-autoplay="5000">
			<div class="slider-inner">

				<div class="swiper swiper-parent">
					<div class="swiper-wrapper">
						<div class="swiper-slide">
							<div class="container">
								<div class="slider-caption slider-caption-right" style="max-width: 700px;">
									<div>
										<h2 data-animate="flipInX" style="color: white;">Donnez vie à vos ambitions<span>.</span></h2>
										<p class="d-none d-sm-block" style="color: white;" data-animate="flipInX" data-delay="500">Notre école professionnelle, votre tremplin vers la réussite.</p>
									</div>
								</div>
							</div>
							<div class="swiper-slide-bg" style="background-image: url('<?=SCRIPTS?>storage/img/about/slide1.jpg');"></div>
						</div>
						<div class="swiper-slide">
							<div class="container">
								<div class="slider-caption">
									<div>
										<h2 data-animate="zoomIn">Compétences <span>Succès</span>.</h2>
										<p class="d-none d-sm-block" data-animate="zoomIn" data-delay="500">Investissez dans votre avenir professionnel avec notre formation de qualité.</p>
									</div>
								</div>
							</div>
							<div class="swiper-slide-bg" style="background-image: url('<?=SCRIPTS?>storage/img/about/2.jpg');"></div>
						</div>
					</div>

				</div>

			</div>
		</section><!-- #slider end -->


		<!-- Content
		============================================= -->
		<section id="content">
			<div class="content-wrap">

                <div class="promo  text-center p-4 p-md-5 mb-5">
                            <div class="row align-items-center">
                                <div class="col-12">
                                    <h3>Nouvelle Session le <span class="text-danger"><?= $startSession??''?></span></h3>
                                    <span>Des formations pratiques pour des métiers passionnants</span>
                                </div>
                                <div class="col-12 mt-4">
                                    <a href="<?=$this->generatepath('client-admission')?>" class="btn btn-lg btn-danger">Démarrer ma candidature</a>
                                </div>
                            </div>
                </div>

                <div class="row clearfix align-items-stretch">

                    <div class="col-lg-6 center col-padding" style="background: url('<?=SCRIPTS?>storage/img/about/Dspaecial-5.jpg') center center no-repeat; background-size: cover;">
                    </div>

                    <div class="col-lg-6 text-center text-md-left">
                                            <div class="heading-block border-bottom-0">
                                                <h3>Notre école professionnelle.</h3>
                                            </div>

                                            <p>Notre école professionnelle est animée par une vision : celle de former les professionnels de demain en proposant des programmes de formation adaptés aux besoins de l'industrie. Nous avons pour mission d'offrir à nos étudiants les compétences et les connaissances nécessaires pour réussir dans leur carrière, en leur offrant un environnement d'apprentissage inspirant et en les accompagnant tout au long de leur parcours scolaire.</p>

                                            <p>Nous croyons en l'apprentissage par la pratique, en la collaboration et en l'innovation. Nos programmes de formation sont conçus pour offrir aux étudiants les compétences et les connaissances nécessaires pour réussir dans leur secteur d'activité, en tenant compte des tendances et des défis de l'industrie. Nous sommes fiers de notre école et de notre engagement envers nos étudiants, et nous sommes convaincus que nous pouvons leur offrir les outils dont ils ont besoin pour réaliser leurs rêves professionnels..</p>

                                            <a href="<?=$this->generatepath('client-about')?>" class="button button-circle button-xlarge button-reveal text-right ls0 m-0" style="padding-left: 60px;padding-right: 60px;"><span>Savoir Plus</span><i class="icon-line-arrow-right"></i></a>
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
						<div class="counter counter-lined"><span data-from="0" data-to="1000" data-refresh-interval="100" data-speed="2500"></span></div>
						<h5>Étudiants diplômés</h5>
					</div>

					<div class="col-lg-3 col-md-6 dark center col-padding" style="background-color: red;">
						<i class="i-plain i-xlarge mx-auto icon-briefcase"></i>
						<div class="counter counter-lined"><span data-from="0" data-to="500" data-refresh-interval="25" data-speed="3500"></span></div>
						<h5>Étudiants intégrant le marché haïtien</h5>
					</div>

					<div class="col-lg-3 col-md-6 dark center col-padding" style="background-color: #0474c4;">
						<i class="i-plain i-xlarge mx-auto icon-globe"></i>
						<div class="counter counter-lined"><span data-from="0" data-to="300" data-refresh-interval="30" data-speed="2700"></span></div>
						<h5>Étudiants travaillant à l'échelle internationale</h5>
					</div>


                </div>

                <div class="container clearfix">

                    <!-- #programme -->
					<div class="fancy-title title-center title-border topmargin-sm">
						<h3>Nos Programmes</h3>
					</div>

					<div class="row mt-2">

						<?php foreach($allprogram as $program): ?> 
							<div class="col-md-4 mb-5">
								<div class="card course-card hover-effect border-0">
									<a href="<?=$this->generatepath('client-program-single',['id_program'=>$program->id_program])?>"><img class="card-img-top lazy" data-src="<?=SCRIPTS?>storage/<?= $program->picture_program ?>" alt="<?= $program->name_program ?>"></a>
									<div class="card-body">
										<h4 class="card-title font-weight-bold mb-2"><a href="<?=$this->generatepath('client-program-single',['id_program'=>$program->id_program])?>"><?= $program->name_program ?></a></h4>
										<p class="mb-2 card-title-sub text-uppercase font-weight-normal ls1"><a href="<?=$this->generatepath('client-program-single',['id_program'=>$program->id_program])?>" class="text-black-50"><?= $program->title_program_type ?></a></p>
										<div class="rating-stars mb-2"> <span>Durée: <?= $program->range_program_duration ?> mois </span></div>
									</div>
									
								</div>
							</div>
						<?php endforeach; ?>
					</div>

                    <a href="<?=$this->generatepath('client-program')?>" class="button button-full  center text-right bottommargin-lg">
						<div class="container clearfix">
							Plus de 10 programmes dans divers domaines. <strong>Voir Toutes </strong> <i class="icon-caret-right" style="top:4px;"></i>
						</div>
					</a>

                    <!-- #gallerie -->
					<div class="fancy-title title-center title-border topmargin-sm">
						<h3>Gallerie</h3>
					</div>

					<div class="masonry-thumbs grid-container row row-cols-6" data-big="3" data-lightbox="gallery">
						<?php foreach($allpicture as $gallery): ?>
						<a class="grid-item" href="<?=SCRIPTS?>storage/<?= $gallery->picture_galery ?>" data-lightbox="gallery-item"><img class="lazy" data-src="<?=SCRIPTS?>storage/<?= $gallery->picture_galery ?>" alt="<?= $gallery->title_picture_galery ?> | Galerie ETA"></a>
						<?php endforeach; ?>
					</div>

					<a href="<?=$this->generatepath('client-galery')?>" class="button button-full  center text-right bottommargin-lg">
						<div class="container clearfix">
						Illustrez votre succès avec notre galerie professionnelle. <strong>Découvrez Toute </strong> <i class="icon-caret-right" style="top:4px;"></i>
						</div>
					</a>

                      
					

                   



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
	    </section><!-- #content end -->

<?php $content = ob_get_clean(); ?>

<?php require('templates/layout.php') ?>