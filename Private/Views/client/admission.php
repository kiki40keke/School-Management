<?php 
$titlepage = "Demande d'admission";
$meta_image="img/about/IMG_4908.JPG";
$meta_keywords="processus d'admission,demande d'admission,école de technologie avancée, ETA";
$meta_description="Soumettez votre demande d'admission dès maintenant pour accéder à des programmes d'études supérieures et de formation professionnelle de qualité supérieure. Découvrez notre processus d'admission, nos critères d'admission et nos délais pour une expérience transparente. Rejoignez notre communauté de professionnels passionnés aujourd'hui.";
$meta_robot="index,Follow";
$canonical="https://eta-edu.org/admission/";
$allvacation=$params['allvacation'];
$allprogram=$params['allprogram'];
?>


<?php ob_start(); ?>
  <!-- Select2 -->
  <link href="<?=SCRIPTS?>css/components/bs-select.css" rel="stylesheet"/>
<?php $stylesheets = ob_get_clean(); ?>


<?php ob_start(); ?>

		<!-- Page Title
		============================================= -->
		<section id="page-title" style="background-color: #D6EAF8;">

			<div class="container clearfix">
				<h1>Demande d'admission</h1>
				<span>Remplissez notre formulaire de demande d'admission et rejoignez notre communauté d'étudiants passionnés. </span>
       
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=$this->generatepath('client')?>">Accueil</a></li>
					<li class="breadcrumb-item active" aria-current="page">Formulaire demande d'admission</li>
				</ol>
			</div>

		</section><!-- #page-title end -->

		<!-- Content
		============================================= -->
		<section id="content">
			<div class="content-wrap">
				<div class="container clearfix">

					<div class="form-widget">

						<div class="form-result"></div>

						<div class="row">
							<div class="col-lg-6">
								
                <form id="contact_form_admission" name="contact_form_admission" class="admission">
                  <div class="form-process">
                    <div class="css3-spinner">
                      <div class="css3-spinner-scaler"></div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="form-group col-md-6">
                      <label>Prénom*:</label>
                      <input type="text" name="first_name_admission_request" id="first_name_admission_request" class="form-control " value="" placeholder="Saisissez votre prénom">
                    </div>
                    <div class="form-group col-md-6">
                      <label>Nom de famille*:</label>
                      <input type="text" name="last_name_admission_request" id="last_name_admission_request" class="form-control " value="" placeholder="Saisissez votre nom de famille">
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 form-group">
                      <label>Téléphone*:</label>
                      <input type="text" name="tel_admission_request" id="ltel_admission_request" class="form-control " value="" placeholder="Entrer sans - Ex:########">
                    </div>
                    <div class="col-md-6 form-group">
                      <label>E-mail:</label>
                      <input type="email" name="email_admission_request" id="email_admission_request" class="form-control " value="" placeholder="Saisissez votre adresse électronique">
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Adresse*:</label>
                    <input type="text" name="address_admission_request" id="address_admission_request" class="form-control " value="" placeholder="Saisissez votre adresse">
                  </div>

                  <div class="row">
                    <div class="col-md-6 form-group">
                      <label>La vacation qui vous convient*: </label>
                      <select class="form-control " name="id_vacation" id="id_vacation">
                        <option value="">-- Sélectionner votre vacation --</option>
                        <?php foreach($allvacation as $vacation): ?> 
                                              <option value="<?= $vacation->id_vacation ?>"><?= $vacation->name_vaction ?></option>
                                              <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Le programme qui vous intéresse*</label>
                      <select class="form-control select2" style="width: 100%;" name="id_program" id="id_program">
                        <option selected value="">-- Sélectionner votre programme --</option>
                        <?php foreach($allprogram as $program): ?> 
                                              <option value="<?= $program->id_program ?>"><?= $program->name_program ?> (<?= $program->range_program_duration ?> mois)</option>
                                              <?php endforeach; ?>
                        
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Comment avez-vous entendu parler de ETA ?*</label>
                    <select class="form-control " name="marketing_about" id="marketing_about">
                      <option value="">-- sélectionner un --</option>
                      <option value="Google">Google</option>
                      <option value="Médias sociaux">Médias sociaux</option>
                      <option value="Agent de marketing">Agent de marketing</option>
                      <option value="Amis">Amis</option>
                      <option value="Autres">Autres</option>
                    </select>
                  </div>
                    

                  <div class="form-group">
                    <label>Remarque:</label>
                    <textarea name="notice_admission_request" id="notice_admission_request" class="form-control " cols="30" rows="5"></textarea>
                  </div>

                  <div class="form-group">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="rules_admission_request" id="rules_admission_request" value="rules">
                      <label class="form-check-label" for="rules_admission_request">
                        j'ai lu et j'accepte <a href="#" id="view-pdf-btn" onclick="previewFile()">Les règlements  de l'établissement</a> 
                      </label>
                    </div>
                  </div>
                  <input type="hidden" name="form_admission" value="form">
                  <button type="submit" class="btn btn-primary">Envoyer ma canditature</button>
                </form>

                <div class="style-msg2 successmsg sucessform d-none">
                  <div class="msgtitle"><i class="icon-thumbs-up"></i> Demande d'admission envoyée :</div>
                  <div class="sb-msg">
                    <p>Votre demande d'admission a été validée avec succès. Nous sommes ravis de vous accueillir au sein de notre école. Notre équipe se tient à votre disposition pour toute question ou information complémentaire. Nous vous contacterons prochainement pour vous fournir tous les détails nécessaires pour votre inscription. Merci de nous avoir choisis et à bientôt!</p>
                    <p>Vous recevrez sous peu un e-mail de confirmation à l'adresse que vous avez fournie lors de votre demande.</p>
                    <a href="<?=$this->generatepath('client-admission')?>">Remplis encore notre formulaire</a>
                  </div>
                </div>
							</div>

							<div class="col-lg-6 pl-lg-4">
								<p><span class="dropcap">E</span>cole de Technologie Avancée (ETA) est une institution de formation professionnelle 
									d'orientation chrétienne et indépendante à but lucratif, située à Port-au-Prince, Haïti.
								</p>

								

								<div class="w-100">
									<p>Avant de soumettre votre demande d'admission à notre école, nous vous invitons à prendre connaissance de notre règlement intérieur. Celui-ci détaille les attentes, les droits et les responsabilités des élèves, ainsi que les procédures à suivre.</p>
              
								</div>

								<div>
									<p>	
                  Veuillez télécharger notre règlement intérieur en cliquant sur le lien ci-dessous. Cela vous permettra d'avoir une idée précise de notre approche éducative et des valeurs que nous promouvons au sein de notre école.
									</p>
								</div>

                <div>
									<p>	
                  <a href="#" id="view-pdf-btn" onclick="previewFile()" class="button button-circle button-xlarge button-reveal text-right ls0 m-0" style="padding-left: 60px;padding-right: 60px;"><span>Voir notre règlement</span><i class="icon-line-arrow-right"></i></a>

									</p>
								</div>

                <div>
									<p>	
                  Nous restons à votre disposition si vous avez des questions supplémentaires concernant notre règlement intérieur ou notre processus d'admission.
									</p>
								</div>
								

							</div>
						</div>

					</div>

				</div>
			</div>
		</section><!-- #content end -->

<?php $content = ob_get_clean(); ?>


<?php ob_start(); ?>
<script src="<?=SCRIPTS?>js/components/bs-select.min.js"></script>
<script>
    $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

  })
</script>

<script src="https://acrobatservices.adobe.com/view-sdk/viewer.js"></script>
<script type="text/javascript" src="<?=SCRIPTS?>js/index.js"></script>

<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

<script>
    (function() {
    'use strict';
    $.validator.addMethod("onlyLetters", function(value, element) {
      // Expression régulière pour vérifier si la valeur ne contient que des lettres, des accents, des tirets et des espaces
      var pattern = /^[a-zA-ZÀ-ÿ'-\s]+$/;
      
      // Vérifier si la valeur correspond au motif
      return pattern.test(value);
    }, "Le nom ne doit contenir que des lettres, des accents, des tirets et des espaces.");

    $.validator.addMethod("startsWith2345", function(value, element) {
      // Vérifier si la valeur est vide
      if (!value) {
        return true;
      }
      // Vérifier si la valeur commence par "2", "3" ou "4"
      return /^2|^3|^4|^5/.test(value);
    }, "Veuillez saisir un numéro commençant par 2, 3, 4 ou 5");

    $('#contact_form_admission').validate({
        rules: {
			first_name_admission_request: {
             required: true,
             minlength: 3,
             maxlength: 50,
             onlyLetters: true,
             },
			 last_name_admission_request: {
             required: true,
             minlength: 3,
             maxlength: 50,
             onlyLetters: true,
             },
			 tel_admission_request: {
             required: true,
             minlength: 8,
             maxlength: 8,
             startsWith2345: true,
             },
			 email_admission_request: {
             required: true,
			 email:true,
             },
			 address_admission_request: {
             required: true,
             minlength: 5,
             maxlength: 200,
             },
			 id_vacation: {
             required: true,
             },
			 id_program: {
             required: true,
             },
			 marketing_about: {
             required: true,
             },
			 notice_admission_request: {
             minlength: 5,
             maxlength: 500,
             },
			 rules_admission_request: {
             required: true,
             },
			 
             
        },
        messages: {
			first_name_admission_request: {
             required: "votre prénom est obligatoire",
             minlength: "Veuillez saisir au moins 3 caractères.",
             maxlength: "Veuillez ne pas saisir plus de 50 caractères.",
             onlyLetters: "Votre prénom ne doit contenir que des lettres, des accents, des tirets et des espaces.",
             },
			 last_name_admission_request: {
				required: "votre nom est obligatoire",
             	minlength: "Veuillez saisir au moins 3 caractères.",
             	maxlength: "Veuillez ne pas saisir plus de 50 caractères.",
               onlyLetters: "Votre prénom ne doit contenir que des lettres, des accents, des tirets et des espaces.",
             },
			 tel_admission_request: {
				required: 'Votre numero de téléphone est obligatoire.',
                minlength: 'Veuillez saisir au moins 8 caractères.',
                maxlength: 'Veuillez ne pas saisir plus de 8 caractères.',
                startsWith2345: 'Veuillez saisir un numéro commençant par 2, 3, 4 ou 5',
             },
			 email_admission_request: {
				required: 'Votre e-mail est obligatoire',
                email:'Votre e-mail est  invalide',
             },
			 address_admission_request: {
				required: "votre adresse est obligatoire",
             minlength: "Veuillez saisir au moins 5 caractères.",
             maxlength: "Veuillez ne pas saisir plus de 200 caractères.",
             },
			 id_vacation: {
             required: "Votre préférence de vacation est obligatoire",
             },
			 id_program: {
             required: "Vous devez choisir l'un des programmes",
             },
			 marketing_about: {
             required: "Distes nous comment avez vous su ETA",
             },
			 notice_admission_request: {
				minlength: "Veuillez saisir au moins 5 caractères.",
             maxlength: "Veuillez ne pas saisir plus de 500 caractères.",
             },
			 rules_admission_request: {
             required: "Veuillez acceptez nos règlements",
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
                url:"<?=$this->generatepath('save-request')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container
				
					$(".progress").removeClass('d-none');
                    $("#contact_form_admission :input").prop("disabled", true);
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
                    $(".admission").addClass('d-none');
                    $(".sucessform").removeClass('d-none');
                    
     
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
                     $("#contact_form_admission :input").prop("disabled", false);
					 $('#contact_form_admission')[0].reset();
					 $(".progress").addClass('d-none');
					 $('.form-process').hide();

					 
					$('#contact_form_admission :input').removeClass('is-valid');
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