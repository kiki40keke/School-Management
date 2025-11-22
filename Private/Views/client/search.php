<?php 
$titlepage = "Résultats de la recherche"; 
$meta_image="img/about/Dspaecial-5.jpg";
$meta_keywords="école de technologie avancée, ETA";
$meta_description="Utilisez notre fonction de recherche pour trouver facilement les informations dont vous avez besoin sur notre site web.";
$meta_robot="index,Follow";
$canonical="https://eta-edu.org/search/";
?>


<?php ob_start(); ?>

		<!-- Page Title
		============================================= -->
		<section id="page-title" style="background-color: #D6EAF8;">

			<div class="container clearfix">
				<h1>Résultats de la recherche</h1>
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=$this->generatepath('client')?>">Accueil</a></li>
					<li class="breadcrumb-item active" aria-current="page">Recherche</li>
				</ol>
			</div>

		</section><!-- #page-title end -->

		<!-- Content
		============================================= -->
		<section id="content">
			<div class="content-wrap">
				<div class="container clearfix">

				<gcse:searchresults-only></gcse:searchresults-only>


				</div>



			</div>
		</section><!-- #content end -->


<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>




<script>
		(function() {
			var cx = '846a38f5c4fe64f33';
			var gcse = document.createElement('script');
			gcse.type = 'text/javascript';
			gcse.async = true;
			gcse.src = (document.location.protocol == 'https:' ? 'https:' : 'http:') +
				'//www.google.com/cse/cse.js?cx=' + cx;
			var s = document.getElementsByTagName('script')[0];
			s.parentNode.insertBefore(gcse, s);
		})();
	</script>
<?php $scripts = ob_get_clean();?>

<?php require('templates/layout.php') ?>