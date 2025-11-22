<?php 
$titlepage = "Découvrez nos parcours diplômants"; 
$meta_image="img/about/Cspaecial-17.jpg";
$meta_keywords="Carrières spécialisées à ETA,Opportunités de carrière à ETA,école de technologie avancée, ETA";
$meta_description="Découvrez les programmes de diplômes et de certifications de notre école professionnelle. Avec des cours pratiques et une équipe de professeurs expérimentés, vous pouvez acquérir les compétences dont vous avez besoin pour réussir dans votre carrière. Parcourez notre liste de programmes et trouvez celui qui correspond le mieux à vos objectifs professionnels.";
$meta_robot="index,Follow";
$canonical="https://eta-edu.org/program/";
$alltypeprogram=$params['alltypeprogram'];
$allprogram=$params['allprogram'];
?>

<?php ob_start(); ?>

		<!-- Page Title
		============================================= -->
		<section id="page-title" style="background-color: #D6EAF8;">

			<div class="container clearfix">
				<div class="row align-items-center col-mb-50">
					<div class="col-md-8 text-center text-md-left">
						<div class="heading-block border-bottom-0">
							<h3>Découvrez nos parcours diplômants</h3>
						</div>

						<p>Développez vos compétences pour atteindre le succès professionnel, grâce à ETA.</p>
						<a href="<?=$this->generatepath('client-admission')?>" class="button button-rounded button-large font-weight-semibold  m-0 ml-2 ls0 font-weight-medium nott">Démarrer ma candidature</a>
					</div>
					<div class="col-md-4" style="background-image: url('<?=SCRIPTS?>storage/img/about/Bspaecial-31.jpg'); background-size: cover; padding: 120px 0;">
                       				
                    </div>


				</div>

			</div>

		</section><!-- #page-title end -->



        <!-- Content
		============================================= -->
		<section id="content">
			<div class="content-wrap" style="overflow: visible;">

				<!-- Wave Shape Divider
				============================================= -->
				<div class="container clearfix">

					<div class="row col-mb-50">
						<div class="col-sm-6 col-lg-4">
							<div class="feature-box fbox-sm fbox-plain" data-animate="fadeIn">
								<div class="fbox-icon">
									<a href="#"><i class="icon-rocket"></i></a>
								</div>
								<div class="fbox-content">
									<h3>défis professionnels</h3>
									<p>Rejoignez <span style='color:#0474c4; font-weight:bold;'>ETA</span> pour exceller dans les nouveaux défis professionnels en constante évolution</p>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-lg-4">
							<div class="feature-box fbox-sm fbox-plain" data-animate="fadeIn" data-delay="200">
								<div class="fbox-icon">
									<a href="#"><i class="icon-group"></i></a>
								</div>
								<div class="fbox-content">
									<h3>compétences  en équipe</h3>
									<p>Acquérez des compétences professionnelles en équipe avec <span style='color:#0474c4; font-weight:bold;'>ETA</span> pour réussir dans le monde du travail</p>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-lg-4">
							<div class="feature-box fbox-sm fbox-plain" data-animate="fadeIn" data-delay="400">
								<div class="fbox-icon">
									<a href="#"><i class="icon-lightbulb"></i></a>
								</div>
								<div class="fbox-content">
									<h3>innovantes et créatifs</h3>
									<p>Innovez et créez avec <span style='color:#0474c4; font-weight:bold;'>ETA</span> pour des projets créatifs dans de nouveaux domaines professionnels.</p>
								</div>
							</div>
						</div>












					</div>

				</div>
				

				<!-- Section Courses
				============================================= -->
				<div class="section topmargin-lg parallax" style="padding: 80px 0 60px; background-image: url('<?=SCRIPTS?>storage/img/about/icon-pattern.jpg'); background-size: auto; background-repeat: repeat"  data-bottom-top="background-position:0px 100px;" data-top-bottom="background-position:0px -500px;">

					<!-- Wave Shape Divider
					============================================= -->
					<div class="wave-top" style="position: absolute; top: 0; left: 0; width: 100%; background-image: url('<?=SCRIPTS?>storage/img/about/wave-3.svg'); height: 12px; z-index: 2; background-repeat: repeat-x;"></div>

					<div class="container">

					<h4 class="text-center">Dans quel domaine souhaitez-vous vous former ?</h4>

					<div class="grid-filter-wrap">

						<!-- Grid Filter
						============================================= -->
						<ul class="grid-filter style-2 mx-auto mb-0" data-container="#portfolio">

							<li class="activeFilter"><a href="#" data-filter="*">Tous</a></li>
							<?php foreach($alltypeprogram as $typrogramme): ?> 
							<li><a href="#" data-filter=".pf-<?= $typrogramme->id_program_type ?>"><?= $typrogramme->title_program_type ?></a></li>
							<?php endforeach; ?>
							
						</ul><!-- .grid-filter end -->

					</div>

						<div class="clear"></div>

						<div id="portfolio" class="row mt-2 grid-container gutter-20" data-layout="fitRows">

							<?php foreach($allprogram as $program): ?> 
								<div class="col-md-4 mb-5 pf-<?= $program->id_program_type ?>">
									<div class="card course-card hover-effect border-0">
										<a href="<?=$this->generatepath('client-program-single',['id_program'=>$program->id_program])?>"><img class="card-img-top lazy" data-src="<?=SCRIPTS?>storage/<?= $program->picture_program ?>" alt="<?= $program->name_program ?>"></a>
										<div class="card-body">
											<h4 class="card-title font-weight-bold mb-2"><a href="<?=$this->generatepath('client-program-single',['id_program'=>$program->id_program])?>"><?= $program->name_program ?></a></h4>
											<p class="mb-2 card-title-sub text-uppercase font-weight-normal ls1"><a href="<?=$this->generatepath('client-program-single',['id_program'=>$program->id_program])?>" class="text-black-50"> secteur: <?= $program->title_program_type ?></a></p>
											<div class="rating-stars mb-2"> <span>Durée: <?= $program->range_program_duration ?> mois</span></div>
										</div>
										
									</div>
								</div>
							<?php endforeach; ?>
							

						</div>
					</div>

					<!-- Wave Shape Divider - Bottom
					============================================= -->
					<div class="wave-bottom" style="position: absolute; top: auto; bottom: 0; left: 0; width: 100%; background-image: url('<?=SCRIPTS?>storage/img/about/wave-3.svg'); height: 12px; z-index: 2; background-repeat: repeat-x; transform: rotate(180deg);"></div>
				</div>



		



				<div class="promo promo-light promo-full p-5 footer-stick" style="padding: 60px 0 !important;">
					<div class="container clearfix">
						<div class="row align-items-center">
							<div class="col-12 col-lg">
								<h3 class="ls-1">Appelez-nous aujourd'hui au <span>+509 <?= $contact->phone ?></span> ou nous envoyer un courriel à l'adresse suivante <span><?= $contact->email_domain ?></span></h3>
								<span class="text-black-50">Des enseignants experts dans leur domaine pour une formation pointue.</span>
							</div>
							<div class="col-12 col-lg-auto mt-4 mt-lg-0">
								<a href="<?=$this->generatepath('client-admission')?>" class="button button-xlarge button-rounded nott ls0 font-weight-normal m-0">Démarrer maintenant</a>
							</div>
						</div>
					</div>
				</div>

			</div>
		</section><!-- #content end -->

<?php $content = ob_get_clean(); ?>

<?php require('templates/layout.php') ?>