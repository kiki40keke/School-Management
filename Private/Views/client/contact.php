<?php 
$titlepage = "Contactez-nous";
$page='img/about/contact';
$meta_image="Bspaecial-23.jpg";
$meta_keywords="contact ETA,rejoindre ETA,école de technologie avancée, ETA";
$meta_description="Contactez notre équipe pour en savoir plus sur nos programmes d'études supérieures, nos options de formation continue et nos services d'orientation professionnelle. Nous sommes là pour répondre à toutes vos questions et vous aider à atteindre vos objectifs professionnels.";
$meta_robot="index,Follow";
$canonical="https://eta-edu.org/contact/";
?>

<?php ob_start(); ?>

		<!-- Page Title
		============================================= -->
		<section id="page-title" style="background-color: #D6EAF8;">

			<div class="container clearfix">
				<h1>Contactez-nous</h1>
				<span>Nous sommes à votre écoute pour toutes vos questions et demandes d'informations sur nos formations professionnelles.</span>
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=$this->generatepath('client')?>">Accueil</a></li>
					<li class="breadcrumb-item active" aria-current="page">Contact</li>
				</ol>
			</div>

		</section><!-- #page-title end -->

    

		<!-- Content
		============================================= -->
		<section id="content">
			<div class="content-wrap">
				<div class="container clearfix">

					<div class="row align-items-stretch col-mb-50 mb-0">
						<!-- Contact Form
						============================================= -->
						<div class="col-lg-6">

							<div class="fancy-title title-border">
								<h3>Envoyez-nous un email</h3>
							</div>

							<div class="form-widget">

								<div class="form-result"></div>

								<form class="row mb-0" id="contact_form_footer_form" name="contact_form_footer_form">

									<div class="form-process">
										<div class="css3-spinner">
											<div class="css3-spinner-scaler"></div>
										</div>
									</div>
									
									<div class="form-group col-md-4">
										<label for="name_contact">Nom et prénom <small>*</small></label>
										<input type="text" id="name_contact" name="name_contact" value="" class="form-control" />
									</div>
									

									<div class="col-md-4 form-group">
										<label for="email_contact">Email <small>*</small></label>
										<input type="email" id="email_contact" name="email_contact" value="" class="form-control" />
									</div>
									

									<div class="w-100"></div>

									<div class="col-12 col-md-8 form-group">
										<label for="message_contact">Message <small>*</small></label>
										<textarea class="form-control" id="message_contact" name="message_contact" rows="6"></textarea>
									</div>

									
									<input type="hidden" name="contact_form_footer" value="5">


									<div class="col-12 form-group">
										<button class="button button-3d m-0" type="submit" id="contact_form_footer_form-submit" name="contact_form_footer_form-submit" value="submit">Envoyer un message</button>
									</div>

								</form>
							</div>

						</div><!-- Contact Form End -->

						<!-- Google Map
						============================================= -->
						<div class="col-lg-6 min-vh-50">
              			<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15131.48830485992!2d-72.2912888!3d18.5346821!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8eb9e7f6e45b1c37%3A0xb83f622b2bb62928!2s%C3%89cole%20de%20technologie%20avanc%C3%A9e%20(ETA)!5e0!3m2!1sen!2sht!4v1685636362280!5m2!1sen!2sht" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
						</div><!-- Google Map End -->
					</div>

					<!-- Contact Info
					============================================= -->
					<div class="row col-mb-50">
						<div class="col-sm-6 col-lg-3">
							<div class="feature-box fbox-center fbox-bg fbox-plain">
								<div class="fbox-icon">
									<a href="#"><i class="uil uil-map-marker"></i></a>
								</div>
								<div class="fbox-content">
								<h3>Siège social:<span class="subtitle"><?= $contact->adress ?></span></h3>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-lg-3">
							<div class="feature-box fbox-center fbox-bg fbox-plain">
								<div class="fbox-icon">
									<a href="tel:+509<?= $contact->phone ?>"><i class="bi-telephone"></i></a>
								</div>
								<div class="fbox-content">
									<h3>Parlez-nous<span class="subtitle"> +509 <?= $contact->phone ?></span></h3>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-lg-3">
							<div class="feature-box fbox-center fbox-bg fbox-plain">
								<div class="fbox-icon">
									<a href="<?= $socialmedia->url_facebook ?>" target="_blank" rel="noopener noreferrer"><i class="bi-facebook"></i></a>
								</div>
								<div class="fbox-content">
									<h3>Rejoignez-nous<span class="subtitle">FaceBook</span></h3>
								</div>
							</div>
						</div>

						<div class="col-sm-6 col-lg-3">
							<div class="feature-box fbox-center fbox-bg fbox-plain">
								<div class="fbox-icon">
									<a href="mailto: <?= $contact->email_domain ?>"><i class="fa-mailbox"></i></a>
								</div>
								<div class="fbox-content">
									<h3>Contactez nous<span class="subtitle"><?= $contact->email_domain ?></span></h3>
								</div>
							</div>
						</div>
					</div><!-- Contact Info End -->

          <div class="row col-mb-50 mb-0">

						

						<div class="col-lg-12">

					
							<p>Si vous souhaitez obtenir plus d'informations sur notre règlement intérieur ou si vous avez des questions spécifiques, nous vous encourageons à télécharger le document en cliquant sur le lien ci-dessous. Notre règlement intérieur énonce les droits, les responsabilités et les attentes des élèves, des parents et du personnel enseignant.</p>
							<p>  <a href="#" id="view-pdf-btn" onclick="previewFile()" class="button button-circle button-xlarge button-reveal text-right ls0 m-0" style="padding-left: 60px;padding-right: 60px;"><span>Voir notre règlement</span><i class="icon-line-arrow-right"></i></a>
              </p>
              <p>N'hésitez pas à nous contacter si vous avez besoin de clarifications supplémentaires. Nous sommes là pour vous aider et garantir un environnement scolaire sûr et propice à l'apprentissage</p>

						</div>


					</div>

				</div>
			</div>
		</section><!-- #content end -->

<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<script src="https://acrobatservices.adobe.com/view-sdk/viewer.js"></script>
<script type="text/javascript" src="<?=SCRIPTS?>js/index.js"></script>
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
  "positionClass": "toast-top-left",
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
                required: 'Entrer votre email',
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
                url:"lolo.php",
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
          element.closest('.form-group').append(error);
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
<?php $scripts = ob_get_clean();?>



<?php require('templates/layout.php') ?>