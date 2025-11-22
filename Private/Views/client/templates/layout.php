<!DOCTYPE html>
<html dir="ltr" lang="fr">
<head>

	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="image" content="<?=SCRIPTS?>storage/<?=$meta_image ?>">
	<meta content="<?php echo $meta_keywords ?>" name="keywords">
	<meta name="title" content="<?= $titlepage?> | ETA">
	<meta name="description" content="<?= $meta_description ?>">
	<meta name="author" content="Ecole de technologie avancée (ETA)">
	<meta name="copyright" content="Ecole de technologie avancée (ETA)"/>
	<meta name="robots" content="<?php echo $meta_robot ?>"/>
	<meta name="language" content="French"> 
	<meta name="google-site-verification" content="Y9c5l4Zmt9piRbEc_glJkEZpv6ceD1C18_-xoewQo8o"/>


	<!-- Schema.org for Google -->
	<meta itemprop="name" content="<?= $titlepage?> | ETA">
	<meta itemprop="description" content="<?php echo $meta_description ?>">
	<meta itemprop="image"content="<?=SCRIPTS?>storage/<?=$meta_image ?>">
	<!-- Twitter -->
	<meta name="twitter:card" content="summary">
	<meta name="twitter:title" content="<?= $titlepage?> | ETA">
	<meta name="twitter:description" content="<?php echo $meta_description ?>">
	<meta name="twitter:site" content="https://eta-edu.org/">
	<meta name="twitter:creator" content="Ecole de technologie avancée (ETA)">
	<meta name="twitter:image:src"content="<?=SCRIPTS?>storage/<?=$meta_image ?>">
	<!-- Open Graph general (Facebook, Pinterest & Google+) -->
	<meta name="og:title" content="<?= $titlepage?> | ETA">
	<meta name="og:description" content="<?= $meta_description ?>">
	<meta name="og:image"content="<?=SCRIPTS?>storage/<?=$meta_image ?>">
	<meta name="og:url" content="https://eta-edu.org/">
	<meta name="og:site_name" content="Ecole de technologie avancée (ETA) ">
	<meta name="og:locale" content="fr_fr">
	<meta name="og:type" content="website">

	<link rel="canonical" href="<?php echo $canonical??'' ?>">

	<!-- Stylesheets
	============================================= -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Istok+Web:wght@400;700&display=swap" rel="stylesheet">	
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<link rel="stylesheet" href="<?=SCRIPTS?>css/style.css" type="text/css"/>
	<link rel="stylesheet" href="<?=SCRIPTS?>css/swiper.css" type="text/css"/>
	<link rel="stylesheet" href="<?=SCRIPTS?>css/font-icons.css" type="text/css"/>
	<link rel="stylesheet" href="<?=SCRIPTS?>css/custom.css" type="text/css" />

	<?php if (isset($stylesheets)) : ?>
            <?= $stylesheets ?>
        <?php endif; ?>
		<?php if (!isset($page)) : ?>
			<!-- Toastr -->
			<link rel="stylesheet" href="<?=SCRIPTS?>plugins/toastr/toastr.min.css">
		<?php endif; ?>
    <link href="<?=STORAGE?>img/about/IconEtaico.ico" rel="shortcut icon">
    <link href="<?=STORAGE?>img/about/IconEtaico.ico"  rel="apple-touch-icon">

	<!-- Document Title
	============================================= -->
	<title><?= $titlepage?> | ETA</title>

</head>
<body class="stretched">

	<!-- Document Wrapper
	============================================= -->
	<div id="wrapper" class="clearfix">

       <?php include('navbar.php');?>

       <!-- content
	============================================= -->

      <!-- content -->
      <?= $content ?>
		
	<!-- Footer
		============================================= -->
		<footer id="footer" class="dark">
			<div class="container">
				<!-- Footer Widgets
				============================================= -->
				<div class="footer-widgets-wrap">

					<div class="row col-mb-50">
						<div class="col-md-6 col-lg-6">

							<div class="widget">

								<img src="<?=SCRIPTS?>storage/img/about/IconEta-01.png" alt="ETA Logo" height="90px" width="116px" class="footer-logo">

								<p><strong>Travaillez sur des projets professionnalisants</strong> <br> Réalisez des projets concrets, issus de scénarios métiers, directement applicables en entreprise.</p>

								<div  style="background: url('<?=SCRIPTS?>storage/img/about/world-map.png') no-repeat center center; background-size: 100%;">
									<div class="row col-mb-30">
										<div class="col-md-6">
											<address class="mb-0">
												<abbr title="Siège social" style="display: inline-block;margin-bottom: 7px;"><strong>Siège social:</strong></abbr><br>
												<?= $contact->adress ?><br>
											</address>
										</div>
										<div class="col-md-6">
											<abbr title="Numéro de téléphone"><strong>Téléphone:</strong></abbr> +509 <?= $contact->phone ?><br>
											<abbr title="Numéro de téléphone secondaire"><strong>Téléphone secondaire:</strong></abbr> +509 <?= $contact->segond_phone ?><br>
											<abbr title="Couriel"><strong>Couriel:</strong></abbr> <?= $contact->email_domain ?><br>
											<abbr title="Couriel secondaire "><strong>Couriel:</strong></abbr> <?= $contact->email_gmail ?>
										</div>
									</div>
								</div>
								<a href="<?= $socialmedia->url_facebook ?>" class="social-icon si-small rounded-circle text-white bg-facebook" target="_blank" title="facebook ETA" >
										<i class="fa-brands fa-facebook-f"></i>
										<i class="fa-brands fa-facebook-f"></i>
									</a>

									<a href="<?= $socialmedia->url_youtube ?>" class="social-icon si-small rounded-circle text-white bg-youtube" target="_blank" title="Youtube ETA" >
										<i class="fa-brands fa-youtube"></i>
										<i class="fa-brands fa-youtube"></i>
									</a>

									<a href="<?= $socialmedia->url_instagram ?>" class="social-icon si-small rounded-circle text-white bg-instagram" target="_blank" title="Instagram ETA" >
										<i class="fa-brands fa-instagram"></i>
										<i class="fa-brands fa-instagram"></i>
									</a>
							</div>

						</div>

						<div class="col-md-6 col-lg-3">

							<div class="widget clearfix">
							<div class="promo  promo-mini p-5">
								<div class="row align-items-center">
									<div class="col-12">
										<h3>Nouvelle Session : <span><?= $startSession??''?></span></h3>
									</div>
								</div>
							</div>

							</div>

						</div>

						<div class="col-md-6 col-lg-3">
							<?php if (!isset($page)) : ?>

								<div class="widget quick-contact-widget form-widget">

									<h4>Send Message</h4>

									<div class="form-result"></div>

									<form id="contact_form_footer_form" name="contact_form_footer_form"  method="post" class="quick-contact-form mb-0">

										<div class="form-process">
											<div class="css3-spinner">
												<div class="css3-spinner-scaler"></div>
											</div>
										</div>

										<div class="input-group mx-auto">
											<div class="input-group-text"><i class="uil uil-user"></i></div>
											<input type="text" class="form-control" id="quick-contact-form-name" name="name_contact" value="" placeholder="Nom complet">
										</div>
										<div class="input-group mx-auto">
											<div class="input-group-text"><i class="bi-envelope-plus"></i></div>
											<input type="text" class="form-control email" id="quick-contact-form-email" name="email_contact" value="" placeholder="Email Address">
										</div>
										<textarea class="form-control mb-2 short-textarea" id="quick-contact-form-message" name="message_contact" rows="4" cols="30" placeholder="Message"></textarea>
										<input type="text" class="d-none" id="quick-contact-form-botcheck" name="quick-contact-form-botcheck" value="">
										<input type="hidden" name="prefix" value="quick-contact-form-">
										<button type="submit" id="quick-contact-form-submit" name="quick-contact-form-submit" class="btn btn-danger m-0" value="submit">Send Email</button>

									</form>

								</div>
							<?php else: ?>
								<div class="widget">
									<div class="row col-mb-30">
										<div class="col-lg-6">
											<div class="counter counter-small"><span data-from="0" data-to="2500" data-refresh-interval="50" data-speed="2000" data-comma="true"></span></div>
											<h5 class="mb-0">Étudiants de 2017 à 2023</h5>
										</div>

										<div class="col-lg-6">
											<div class="counter counter-small"><span data-from="0" data-to="1000" data-refresh-interval="25" data-speed="2500" data-comma="true"></span></div>
											<h5 class="mb-0">Étudiants diplômés</h5>
										</div>
									</div>
									<div class="row col-mb-30">
										<div class="col-lg-6">
											<div class="counter counter-small"><span data-from="50" data-to="500" data-refresh-interval="15" data-speed="3500" data-comma="true"></span></div>
											<h5 class="mb-0">Étudiants intégrant le marché haïtien</h5>
										</div>

										<div class="col-lg-6">
											<div class="counter counter-small"><span data-from="0" data-to="300" data-refresh-interval="10" data-speed="2700" data-comma="true"></span></div>
											<h5 class="mb-0">Étudiants travaillant à l'échelle internationale</h5>
										</div>
									</div>
								</div>
							<?php endif; ?>

						</div>
					</div>

				</div><!-- .footer-widgets-wrap end -->
			</div>

			<!-- Copyrights
			============================================= -->
			<div id="copyrights">
				<div class="container">

					<div class="w-100 text-center">
						<div class="copyrights-menu copyright-links clearfix">
							<a href="<?=$this->generatepath('client')?>">Accueil</a>/
							<a href="<?=$this->generatepath('client-about')?>">À Propos</a>/
							<a href="<?=$this->generatepath('client-admission')?>">Admissions</a>/
							<a href="<?=$this->generatepath('client-program')?>">Programmes</a>/
							<a href="<?=$this->generatepath('client-galery')?>">Galerie</a>/
							<a href="<?=$this->generatepath('client-contact')?>">Contact</a>/
							
							<a href="<?=$this->generatepath('admin')?>">Membre</a>
						</div>
						Droits d'auteur &copy; <?php echo date("Y"); ?> Tous droits réservés par ETA.
						<br>
						
						Créé par <a href="mailto:laguerrekelly.k@gmail.com">Kely Kensky Laguerre</a>
					</div>


				</div>
			</div><!-- #copyrights end -->
		</footer><!-- #footer end -->

	</div><!-- #wrapper end -->

		<!-- Go To Top
	============================================= -->
	<div id="gotoTop" class="uil uil-angle-up"></div>

	<!-- JavaScripts
	============================================= -->
	<script src="<?=SCRIPTS?>js/jquery.js"></script>
	<script src="<?=SCRIPTS?>js/plugins.min.js"></script>
	

	<!-- Footer Scripts
	============================================= -->

	<?php if (!isset($page)) : ?>
<!-- specific page js -->
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

<script src="<?=SCRIPTS?>plugins/toastr/toastr.min.js"></script>
<script>
  toastr.options = {
  "closeButton": true,
  "debug": false,
  "newestOnTop": false,
  "progressBar": false,
  "positionClass": "toast-bottom-right",
  "preventDuplicates": false,
  "onclick": null,
  "showDuration": "300",
  "hideDuration": "1000",
  "timeOut": "5000",
  "extendedTimeOut": "1000",
  "showEasing": "swing",
  "hideEasing": "linear",
  "showMethod": "fadeIn",
  "hideMethod": "fadeOut"
}
</script>

<script>
    (function() {
    'use strict';
    $('#contact_form_footer_form').validate({
        rules: {
			name_contact: {
             required: true,
             minlength: 3,
             maxlength: 50,
             },
			 email_contact: {
             required: true,
			 email:true,
             },
			 message_contact: {
             required: true,
             minlength: 5,
             maxlength: 200,
             },
        },
        messages: {
			name_contact: {
                required: 'Entrer votre nom',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 50 carateres',
             },
			 email_contact: {
                required: 'Entrer un email',
                email: 'Email non valide',
             },
			 message_contact: {
                required: 'Entrer votre message',
                minlength: 'minimum 5 caracteres',
                maxlength: 'maximum 200 carateres',
             },
          },
        submitHandler: function (form,e) {
         e.preventDefault();

         // alert( "Form successful submitted!" );
         
                // Get form
                e.preventDefault();
                
     
     // Create an FormData object 
      var formdata = new FormData(form);
     
     
            $.ajax({
                xhr: function() {
        var xhr = new window.XMLHttpRequest();
        xhr.upload.addEventListener("progress", function(evt) {
            if (evt.lengthComputable) {
                var percentComplete = ((evt.loaded / evt.total) * 100);
                $(".progress-bar").width(percentComplete + '%');
                $(".progress-bar").html(percentComplete+'%');
            }
        }, false);
        return xhr;
    },
                type: "POST",
                url:"<?=$this->generatepath('send-message')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container
				
					$(".progress").removeClass('d-none');
                    $("#contact_form_footer_form :input").prop("disabled", true);
                        $("#spinnerload").removeClass('d-none');
                     $(".progress-bar").width('0%');
					 $('.form-process').show();
                },
                success : function(data){
                    if (data.code == "0")
                    {
                     // location.reload(true);
					 //alert(data.msg);
					 toastr.success(data.msg);
     
                    }
                   
                  
                    else {
                      //  $("#errorcategorie").html("<ul>"+data.msg+"</ul>");
                      //  $("#errorcategorie").css("display","block");
					  toastr.error(data.msg);
                    }

						
					
                    
                },
                error: function(jqXHR, textStatus, errorThrown) {
        // Handle errors here
        console.error("AJAX Error: " + textStatus, errorThrown);
        if (jqXHR.textStatus == 0) {
      alert('Vous avez perdu la connexion Internet. Veuillez réessayer plus tard.');
    } else {
      //alert('Erreur : ' + jqXHR.textStatus + ' - ' + errorThrown);
    }
    },
            complete:function(data){
        // Hide image container
                       $("#spinnerload").addClass('d-none');
                     $("#contact_form_footer_form :input").prop("disabled", false);
					 $('#contact_form_footer_form')[0].reset();
					 $(".progress").addClass('d-none');
					 $('.form-process').hide();

					 
					$('#contact_form_footer_form :input').removeClass('is-valid');
					  form.validate().resetForm();



					  
    
            } 
            }).fail(function(jqXHR, textStatus, errorThrown) {
    // Handle errors here
    console.error("AJAX Fail: " + textStatus, errorThrown);
  });
            
            
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group,.mx-auto').append(error);
        },
        highlight: function (element, errorClass, validClass) {
          $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
          $(element).removeClass('is-invalid');
          $(element).addClass('is-valid');
    
        },
    });

    })();
</script>

<?php endif; ?>

<?php if (isset($scripts)) : ?>
            <?= $scripts ?>
<?php endif; ?>

<script type="application/ld+json">
	{
	"@context": "https://schema.org",
	"@type": "EducationalOrganization",
	"name": "école de technologie avancée ETA",
	"url": "https://eta-edu.org/",
	"logo": "https://eta-edu.org/Public/storage/img/about/IconEta-01.png",
	"description": "L'école professionnelle ETA est un établissement d'enseignement supérieur qui offre des formations professionnelles de qualité.",
	"address": {
		"@type": "PostalAddress",
		"streetAddress": "#3,Delmas 75 , Haïti",
		"addressLocality": "Delmas",
		"postalCode": "6120",
		"addressCountry": "HT"
	},
	"telephone": "+50948367589",
	"email": "contact@eta-edu.org",
	"sameAs": [
		"https://web.facebook.com/ecoletechnologie",

	],
	"brand": {
		"@type": "Brand",
		"name": "école de technologie avancée ETA"
	},
	"numberOfEmployees": "50",
	"founders": [
		{
		"@type": "Person",
		"name": "Shevens JACQUES",
		"jobTitle": "Directeur général"
		},
		{
		"@type": "Person",
		"name": "Kely Kensky Laguerre",
		"jobTitle": "Responsable informatique"
		}
	],
	"foundingDate": "2015-06-01"
	}
</script>
<script src="<?=SCRIPTS?>js/functions.bundle.js"></script>


</body>
</html>