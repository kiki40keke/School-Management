<?php
$nav='student';
$ul='student-form';
$titlePage='Insertion etudiant  -ETA';
$allcommune=$params['allcommune'];
$allcountry=$params['allcountry'];
$allprogram=$params['allprogram'];
$allsession=$params['allsession'];
$allvacation=$params['allvacation'];
?>

<?php ob_start(); ?>
     <!-- BS Stepper -->
  <link rel="stylesheet" href="<?=SCRIPTS?>plugins/bs-stepper/css/bs-stepper.min.css">
<?php $stylesheets = ob_get_clean(); ?>

<?php ob_start(); ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Ajouter etudiant</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Ajouter etudiant</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
      <div class="row">
          <div class="col-md-12">
            <div class="card card-default">
              
              <div class="card-body p-0">
                <div class="bs-stepper">
                  <div class="bs-stepper-header" role="tablist">
                    <!-- your steps here -->
                    <div class="step" data-target="#logins-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="logins-part" id="logins-part-trigger">
                        <span class="bs-stepper-circle">1</span>
                      </button>
                    </div>
                    <div class="line"></div>
                    <div class="step" data-target="#information-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="information-part" id="information-part-trigger">
                        <span class="bs-stepper-circle">2</span>
                      </button>
                    </div>
                  </div>
                  <div class="bs-stepper-content">
                    <!-- your steps content here -->
                    <div id="logins-part" class="content" role="tabpanel" aria-labelledby="logins-part-trigger">
                        <div class="form-group">
                          <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="switchmenber">
                            <label class="custom-control-label" for="switchmenber">Déjà membre</label>
                          </div>
                        </div>
                        <form id="form_person" name="form_person">
                                <?php
                                    include("modal/modalperson.php"); 
                                ?>

                                <button class="btn btn-primary">Suivant</button>

                        </form>

                        <form id="form_code" name="form_code">
                          <div class="row">
                              <div class="col-md-3"></div>
                              <div class="form-group col-md-6">
                                  <label for="id_member">Code du membre *</label>
                                  <input type="text" class="form-control" id="id_member" name="id_member" placeholder="Ex: ETA-####-X-####">
                              </div>
                              <input type="hidden" name="newmenbre" id="newmenbre" value="E">

                              <div class="col-md-3"></div>
                          </div>
                          <button class="btn btn-primary">Suivant</button>
                        </form>
                    
                    </div>
                    <div id="information-part" class="content" role="tabpanel" aria-labelledby="information-part-trigger">
                       <form id="form_add_student" name="form_add_student">
                          <div class="card-body">
                          <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Niveau d'étude*</label>
                                        <select class="form-control" id="study_level_student" name="study_level_student">
                                            <option value="">Sélectionner</option>
                                            <?= $this->generateOptionsFromConstantArray(STUDYLEVEL); ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="last_school_student">Dernier etablissement *</label>
                                        <input type="text" class="form-control" id="last_school_student" name="last_school_student">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label>Session*</label>
                                        <select class="form-control" id="id_session_promo" name="id_session_promo" onchange="resetMenus()">
                                          <option  selected value="">Sélectionner</option>
                                          <?= $this->generateOptions($allsession, 'id_session_promo', 'start_session'); ?>
                                           
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Vacation*</label>
                                        <select class="form-control" id="id_vacation" name="id_vacation" onChange="getGroupSession(this.value);">
                                          <option  value="">-- Sélectionner  --</option>
                                          <?= $this->generateOptions($allvacation, 'id_vacation', 'name_vaction'); ?>
                                              
                                         </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Groupe de session*</label>
                                        <select class="form-control" id="id_group_session" name="id_group_session">
                                          <option  value="">Sélectionner</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Programme*</label>
                                        <select class="form-control select2" id="id_program" name="id_program"  style="width: 100%;">
                                          <option  value="">-- Sélectionner --</option>
                                          <?= $this->generateOptions($allprogram, 'id_program', 'name_program'); ?>
                                         
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="picture_student">Choisissez une photo :</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="picture_student" name="picture_student">
                                            <label class="custom-file-label" for="picture_student">Sélectionner un fichier</label>
                                        </div>
                                        <img id="previewImage" class="img-fluid mt-3" style="display: none;">
                                    </div>
                                </div>

                                <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="registration_date_affiliation"> Date d'affiliation </label>
                                    <input type="date" class="form-control"  id="registration_date_affiliation" name="registration_date_affiliation"
                                    min="<?php echo date('Y-m-d', strtotime('2015-01-01')); ?>" 
                                    max="<?php echo date('Y-m-d', strtotime('+1 year')); ?>" >
                                </div>
                                </div>


                            <div class="form-group">
                                <div class="progress d-none">
                                    <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                            </div>

                          </div>

                         
                          <div class="form-group justify-content-between">
                            <input type="hidden" name="add_student" value="5">
                            <button class="btn btn-primary" type="button" onclick="stepper.previous()">Précédent</button>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Inscrire
                            </button>
                          </div>
                          

                       </form>
                        
                        
                    </div>
                  </div>
                </div>
              </div>
              <!-- /.card-body -->
              
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<!-- BS-Stepper -->
<script src="<?=SCRIPTS?>plugins/bs-stepper/js/bs-stepper.min.js"></script>
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

<script>
   // BS-Stepper Init
   document.addEventListener('DOMContentLoaded', function () {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  })
</script>

<script>
    // Récupération des éléments du DOM
  const switchElement = document.getElementById('switchmenber');
  const formPersonElement = document.getElementById('form_person');
  const formCodeElement = document.getElementById('form_code');

  // Fonction pour afficher le formulaire des informations personnelles
  function showFormPerson() {
    formPersonElement.style.display = 'block';
    formCodeElement.style.display = 'none';
    document.getElementById('form_code').reset();
  }

  // Fonction pour afficher le formulaire du code existant
  function showFormCode() {
    formPersonElement.style.display = 'none';
    formCodeElement.style.display = 'block';
    document.getElementById('form_code').reset();
  }

  // Écouteur d'événement pour le changement d'état du switch
  switchElement.addEventListener('change', function() {
    if (this.checked) {
      showFormCode(); // Si le switch est activé, affiche le formulaire du code existant
    } else {
      showFormPerson(); // Sinon, affiche le formulaire des informations personnelles par défaut
    }
  });

  // Appel initial pour afficher le formulaire des informations personnelles au chargement de la page
  showFormPerson();

</script>

<script>
  function getGroupSession(val) {
    var id_session_promo = $("#id_session_promo").val();
    // alert(id_group_session);
    if(id_session_promo!=='' || val !==''){
      $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('get-group')?>",
      data:'id_vacation='+val+'&id_session_promo='+id_session_promo,
      success: function(data){
        $("#id_group_session").html(data);
      }
      });

    }             
	}
</script>

<script>
    function resetMenus() {
        var id_vacation = document.getElementById("id_vacation");
        var id_group_session = document.getElementById("id_group_session");
        
        // Réinitialiser le menu B
        id_vacation.selectedIndex = 0;
        
        // Effacer le contenu du menu C
        id_group_session.innerHTML = '<option selected value="">Sélectionner</option>';
    }
</script>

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


    $.validator.addMethod("notEqualToPhone", function(value, element, param) {
      // Vérifier si le champ est vide
      if (!value) {
        return true;
      }
      // Vérifier si la valeur est différente de celle du champ paramètre
      return this.optional(element) || value !== $(param).val();
    }, "Veuillez saisir une valeur différente de celle du champ précédent");

    $.validator.addMethod("notEqualToPhoneref", function(value, element, param) {
      // Vérifier si le champ est vide
      if (!value) {
        return true;
      }
      // Vérifier si la valeur est différente de celle du champ paramètre
      return this.optional(element) || value !== $(param).val();
    }, "Veuillez saisir une valeur différente de celle du champ précédent");

    $.validator.addMethod("etaFormat", function(value, element) {
      // Vérifier le format de la valeur
      return this.optional(element) || /^ETA-\d{4}-[a-zA-Z]-\d{4}$/.test(value.toUpperCase());
    }, "Veuillez entrer une valeur au format ETA-xxxx-x-xxxx.");

    $('#form_code').validate({
        rules: {
          id_member: {
            required: true,
            minlength: 15,
            maxlength: 15,
            etaFormat:true,
            remote: {
                url:"<?=$this->generatepath('check-code')?>",
              type: "post",
              data: {
                newmenbre: function() {
                  return $("#newmenbre").val();
                },
              }
             }
            },
        },
        messages: {
          id_member: {
                required: 'Entrer le code du membre existant',
                minlength: 'Veuillez saisir au moins 15 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 15 caractères.',
                etaFormat:"Veuillez entrer une valeur au format ETA-xxxx-x-xxxx.",
                remote:"Soit ce code ne convient a aucun administrateur ,  professeur ou employé soit cet étudiant  existe déjà",
             },
             
          },
        submitHandler: function (form,e) {
         e.preventDefault();

       //  alert( "Form successful submitted!" );
         stepper.next();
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

    $('#form_person').validate({
        rules: {
            last_name_person: {
            required: true,
            minlength: 3,
            maxlength: 50,
            onlyLetters: true,
            },

            first_name_person: {
            required: true,
            minlength: 3,
            maxlength: 50,
            onlyLetters: true,
            },
            nif_or_cin_person: {
            minlength:10,
            maxlength:10,
            remote: {
              url:"<?=$this->generatepath('check-nif')?>",
              type: "post"
            }
            },
             sexe_person: {
            required: true,
            },
             civil_status_person: {
            required: true,
            },
             blood_type_person: {
            required: true,
            },
            tel_person: {
            required: true,
            minlength:8,
            maxlength:8,
            startsWith2345: true
            },
            segond_tel_person: {
            minlength:8,
            maxlength:8,
            startsWith2345: true,
            notEqualToPhone: "#tel_person"
            },
            tel_ref_person: {
            minlength:8,
            maxlength:8,
            startsWith2345: true,
            notEqualToPhone: "#tel_person",
            notEqualToPhoneref: "#segond_tel_person"
            },
            email_person: {
            email:true,
            remote: {
              url:"<?=$this->generatepath('check-email')?>",
              type: "post"
             }
      
            },
            city_person: {
            required: true,
            },
            address_person: {
            required: true,
            minlength: 10,
            maxlength: 100,
            },
             place_of_birth_person: {
            required: true,
            },
             date_of_birth_person: {
            required: true,
            },
             valid_passport_person: {
            required: true, // (radio box oui ou non)
            },
        },
        messages: {
             last_name_person: {
                required: 'Entrer le prénom de la personne',
                minlength: 'Veuillez saisir au moins 3 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 50 caractères.',
                onlyLetters: "Le prénom ne doit contenir que des lettres, des accents et des tirets.",
             },
             first_name_person: {
                required: 'Entrer le nom de la personne',
                minlength: 'Veuillez saisir au moins 3 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 50 caractères.',
                onlyLetters: "Le nom ne doit contenir que des lettres, des accents et des tirets.",
             },
             nif_or_cin_person: {
                minlength: 'Veuillez saisir au moins 10 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 10 caractères',
                remote:"Ce NIF/CIN  existe déjà sur le système",
             },
             sexe_person: {
                required: 'chosissez le sexe de la personne ',
             },
             civil_status_person: {
                required: 'choisissez le statut de la personne ',
             },
             blood_type_person: {
                required: 'chosissez le groupe sanguin de la personne ',
             },
             tel_person: {
                required: 'Entrer le téléphone de la personne ',
                minlength: 'Veuillez saisir au moins 8 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 8 caractères.',
                startsWith2345: "Le numéro doit commencer par 2, 3 , 4 ou 5"
             },
             segond_tel_person: {
                minlength: 'Veuillez saisir au moins 8 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 8 caractères.',
                startsWith2345: "Le numéro doit commencer par 2, 3 , 4 ou 5",
                notEqualToPhone: "Le deuxième numéro de téléphone ne doit pas être identique au premier"
             },
             tel_ref_person: {
                minlength: 'Veuillez saisir au moins 8 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 8 caractères.',
                startsWith2345: "Le numéro doit commencer par 2, 3 , 4 ou 5",
                notEqualToPhone: "Le  numéro de téléphone référencé   ne doit pas être identique au premier numéro",
                notEqualToPhoneref: "Le  numéro de téléphone référencé   ne doit pas être identique au deuxième numéro",
                
             },
             email_person: {
                email:'email non valide',
                remote:"Cet email existe déjà sur le système",
             },
             city_person: {
                required: 'chosissez la ville de la personne ',
             },
             address_person: {
                required: 'Entrer l\'adresse de la personne ',
                minlength: 'Veuillez saisir au moins 10 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 100 caractères.',
             },
             place_of_birth_person: {
                required: 'Entrer le lieu de naissance de la personne ',
             },
             date_of_birth_person: {
                required: 'Entrer la date de naissance de la personne ',
             },
             valid_passport_person: {
                required: 'chosissez oui ou non ',
             },
          },
        submitHandler: function (form,e) {
         e.preventDefault();

       //  alert( "Form successful submitted!" );
         stepper.next();

         
  
            
           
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

    $('#form_add_student').validate({
        rules: {
            picture_student: {
            extension: "png|jpeg|webp|gif|jpg",
            },
            study_level_student: {
            required:true,
            },
            last_school_student: {
            required:true,
            minlength: 3,
            maxlength: 100,
            onlyLetters: true,
            },
            id_session_promo: {
            required:true,
            },
            id_vacation: {
            required:true,
            },
            id_group_session: {
            required:true,
            },
            id_program: {
            required:true,
            },
            registration_date_affiliation: {
            required: true,
            },
        },
        messages: {
          picture_student: {
              extension: "Veuillez télécharger une image avec une extension de fichier valide (png, jpeg, webp, gif, jpg).",
             },
             study_level_student: {
              required:"Entrer le niveau d'étude",
            },
            last_school_student: {
            required:"entrer le dernier etablissement",
            minlength: 'Veuillez saisir au moins 3 caractères',
            maxlength: 'Veuillez ne pas saisir plus de 50 caractères.',
            onlyLetters: "Le nom ne doit contenir que des lettres, des accents et des tirets.",
            },
            id_session_promo: {
             required: "Sélectionner une session",
             },
            id_vacation: {
             required: "Sélectionner une vacation",
             },
             id_group_session: {
            required: "Sélectionner un groupe", 
            },
            id_program: {
            required: "Sélectionner un programme",
            },
            registration_date_affiliation: {
            required: "entrer la date de l'affiliation",
            },
          },
        submitHandler: function (form,e) {
         e.preventDefault();

               //alert( "Form successful submitted!" );

                    var mergedData = new FormData();

                 mergedData.append('last_name_person', $('#form_person input[name="last_name_person"]').val());
                 mergedData.append('first_name_person', $('#form_person input[name="first_name_person"]').val());
                 mergedData.append('nif_or_cin_person', $('#form_person input[name="nif_or_cin_person"]').val());
                 mergedData.append('sexe_person', $('#form_person select[name="sexe_person"]').val());
                 mergedData.append('civil_status_person', $('#form_person select[name="civil_status_person"]').val());
                 mergedData.append('blood_type_person', $('#form_person select[name="blood_type_person"]').val());
                 mergedData.append('tel_person', $('#form_person input[name="tel_person"]').val());
                 mergedData.append('segond_tel_person', $('#form_person input[name="segond_tel_person"]').val());
                 mergedData.append('tel_ref_person', $('#form_person input[name="tel_ref_person"]').val());
                 mergedData.append('email_person', $('#form_person input[name="email_person"]').val());
                 mergedData.append('city_person', $('#form_person select[name="city_person"]').val());
                 mergedData.append('address_person', $('#form_person input[name="address_person"]').val());
                 mergedData.append('place_of_birth_person', $('#form_person select[name="place_of_birth_person"]').val());
                 mergedData.append('date_of_birth_person', $('#form_person input[name="date_of_birth_person"]').val());
                 mergedData.append('valid_passport_person', $('#form_person input[name="valid_passport_person"]:checked').val());
                 var selectedValues = $('#form_person select[name="id_country[]"]').val();
                  if (selectedValues && selectedValues.length > 0) {
                    for (var i = 0; i < selectedValues.length; i++) {
                      mergedData.append('id_country[]', selectedValues[i]);
                    }
                  }
                  var id_member= $('#form_code input[name="id_member"]').val();

                  if(id_member.length==15){
                    mergedData.append('id_member', $('#form_code input[name="id_member"]').val());
                    mergedData.append('newmenbre', $('#form_code input[name="newmenbre"]').val());
                  }
                 //specific
                 mergedData.append('picture_student', $('#form_add_student input[name="picture_student"]')[0].files[0]);
                 mergedData.append('study_level_student', $('#form_add_student select[name="study_level_student"]').val());
                 mergedData.append('last_school_student', $('#form_add_student input[name="last_school_student"]').val());
                 mergedData.append('id_session_promo', $('#form_add_student select[name="id_session_promo"]').val());
                 mergedData.append('id_vacation', $('#form_add_student select[name="id_vacation"]').val());
                 mergedData.append('id_group_session', $('#form_add_student select[name="id_group_session"]').val());
                 mergedData.append('id_program', $('#form_add_student select[name="id_program"]').val());
                 mergedData.append('registration_date_affiliation', $('#form_add_student input[name="registration_date_affiliation"]').val());

                 mergedData.append('add_student', $('#form_add_student input[name="add_student"]').val());

                  //alert(mergedData);
    
     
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
                  enctype: "multipart/form-data",
                  url:"<?=$this->generatepath('add-student')?>",
                  dataType: "json",
                  data: mergedData,
                  processData: false,  // Important: désactive le traitement par défaut de jQuery
                  contentType: false, 
                
                beforeSend: function()
                {
                    // Show image container

                    $("#form_add_student :input").prop("disabled", true);
                        $("#spinnerload").removeClass('d-none');
                     $(".progress-bar").width('0%');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                        location.reload(true);
                       //alert(data.msg);
                    }
                   
                  
                    else {
                      //  $("#errorcategorie").html("<ul>"+data.msg+"</ul>");
                      //  $("#errorcategorie").css("display","block");
                      alert(data.msg);
                    }
                    
                },
                error: function(jqXHR, textStatus, errorThrown) {
         // Handle errors here
                console.error("AJAX Error: " + textStatus, errorThrown);
                if (jqXHR.textStatus == 0) {
                alert('Vous avez perdu la connexion Internet. Veuillez réessayer plus tard.');
            } else {
              alert('Erreur : ' + jqXHR.textStatus + ' - ' + errorThrown);
            }
            },
                    complete:function(data){
                // Hide image container
                              $("#spinnerload").addClass('d-none');
                            $("#form_add_student :input").prop("disabled", false);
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