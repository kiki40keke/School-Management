<?php
$nav='student';
$ul='student';
$allcountry=$params['allcountry'];
$allcommune=$params['allcommune'];
$allprogram=$params['allprogram'];
$allvacation=$params['allvacation'];
$allsession=$params['allsession'];
$allafiliation=$params['allafiliation'];
$countryList=$params['countryList'];
$countrys=$params['countrys'];
$city_person=$params['city_person'];
$place_of_birth_person=$params['place_of_birth_person'];
$personn=$params['personn'];
$student=$params['student'];
$titlePage='Etudiant : '.$personn->first_name_person.' '.$personn->last_name_person.' | ETA';
?>
<?php ob_start(); ?>
    <!-- summernote -->
    <link rel="stylesheet" href="<?=SCRIPTS?>plugins/summernote/summernote-bs4.min.css">
<?php $stylesheets = ob_get_clean(); ?>

<?php ob_start(); ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Profil</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Profil d'étudiant</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <?php if ($student->picture_student != null): ?>
                  <img class="profile-user-img img-fluid img-circle"
                       src="<?=SCRIPTS?>storage/<?= $student->picture_student ?>"
                       alt="<?= $personn->first_name_person.' '.$personn->last_name_person ?>">
                       <?php else: ?>
                        <img class="profile-user-img img-fluid img-circle"
                       src="<?=SCRIPTS?>storage/img/about/default-avatar.webp"
                       alt="User profile picture">

                       <?php endif; ?>
                </div>

                <h3 class="profile-username text-center"><?= $personn->first_name_person.' '.$personn->last_name_person ?></h3>

                <p class="text-muted text-center"><?= $student->id_student ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <b>NIF/CIN</b> <span class="float-right"><?= $personn->nif_or_cin_person ?></span>
                  </li>
                  <li class="list-group-item">
                    <b>Tel : </b> <a class="float-right"  href="tel:+509<?= $personn->tel_person ?>" > +509 <?=$personn->tel_person ?> </a>  
                  </li>
                  <?php if($personn->segond_tel_person != '' || $personn->segond_tel_person != null){ ?>
                  <li class="list-group-item">
                    <b>Tel 2 : </b> <a class="float-right" href="tel:+509<?= $personn->segond_tel_person ?>">+509 <?= $personn->segond_tel_person ?></a>
                  </li>
                  <?php }?>
                  <?php if($personn->tel_ref_person != '' || $personn->tel_ref_person != null){ ?>
                  <li class="list-group-item">
                    <b>Tel reference : </b> <a class="float-right" href="tel:+509<?= $personn->tel_ref_person ?>">+509 <?= $personn->tel_ref_person ?></a>
                  </li>
                  <?php }?>
                  <li class="list-group-item">
                    <b>Couriel </b> <a  class="float-right" href="mailto:<?= $personn->email_person ?>"><?= $personn->email_person ?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Sexe</b> <span class="float-right"><?= $personn->sexe_person?></span>
                  </li>
                  <li class="list-group-item">
                    <b>Statut Matrimonial</b> <span class="float-right"><?= $personn->civil_status_person ?></span>
                  </li>
                  <li class="list-group-item">
                    <b>Groupe sanguin</b> <span class="float-right"><?= $personn->blood_type_person ?></span>
                  </li>
                </ul>
                
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- About Me Box -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">À propos</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <strong><i class="fas fa-book mr-1"></i> Lieu de naissance</strong>

                <p class="text-muted">
                <?= $place_of_birth_person->nom_commune ?>
                </p>

                <hr>

                <strong><i class="fas fa-calendar mr-1"></i> Date de naissance</strong>

                <p class="text-muted">
                  <?php
                    $date = new DateTime($personn->date_of_birth_person);
                    $formatted_date = $date->format('j F Y');
                    echo $formatted_date;
                  ?>
                </p>


                <hr>

                <strong><i class="fas fa-map-marker-alt mr-1"></i> Residence</strong>

                <p class="text-muted"><?= $city_person->nom_commune ?></p>
                

                <hr>

                <strong><i class="fas fa-map-marker-alt mr-1"></i> Adresse</strong>

                <p class="text-muted"><?= $personn->address_person ?></p>


                <hr>

                <strong><i class="fas fa-map-marker-alt mr-1"></i> Passeport valide</strong> 
                <span> <?= $personn->valid_passport_person ?></span>
                <hr>
                
                <?php if (!empty($countryList)) : ?>
                <strong><i class="fas fa-pencil-alt mr-1"></i> Pays visité </strong>

                <p class="text-muted">
                <span class="tag tag-primary"><?= implode(', ', $countryList); ?></span>
                </p>

                <hr>
                <?php endif; ?>
                

                <strong><i class="far fa-file-alt mr-1"></i> Niveau d'etudes</strong>

                <p class="text-muted"><?= $student->study_level_student ?></p>

                <hr>

                <strong><i class="far fa-file-alt mr-1"></i>Dernier établissement</strong>

                <p class="text-muted"><?= $student->last_school_student ?></p>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-9">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Affiliation</a></li>
                  <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab">Informations communes</a></li>
                  <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Informations uniques</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">
                    

                    <div class="card">
                      
                        
                            <!-- /.card-header -->
                            <div class="card-header">
                              <h1 class="card-title">Liste des affiliations </h1>
                              
                            </div>

                            <div class="card-body">
                              <table id="example2" class="table table-bordered table-hover table-responsive">
                                <thead>
                                <tr>
                                  <th>Programme</th>
                                  <th>Session</th>
                                  <th>Vacation</th>
                                  <th>Groupe</th>
                                  <th>Etat</th>
                                  <th>Date Affiliation</th>
                                  <th></th>
                                </tr>
                                </thead>
                                <tbody>

                                  <?php foreach($allafiliation as $affiliation): ?> 
                                    <tr>
                                        <td><?= $affiliation->name_program ?></td>
                                        <td><?= $affiliation->start_session ?></td>
                                        <td><?= $affiliation->name_vaction ?></td>
                                        <td><?= $affiliation->group_session_number ?></td>

                                        
                                        <td><?php if($affiliation->enabled_student==1){ echo 'actif';} else{echo 'suspendu';} ?> </td>
                                        <td><?= $affiliation->registration_date_affiliation ?></td>


                                        <td class="project-actions text-right">
                                        <?php if($can_cud):?>
                                              <button class="deleteaff btn btn-danger btn-sm" type="button" data-id="<?= $affiliation->id_affiliation_student ?>">
                                                  <i class="fas fa-trash">
                                                  </i>
                                                  Supprimer
                                              </button>
                                              <?php endif?>
                                        </td>
                                    </tr>
                                  <?php endforeach; ?>
                                
                                </tbody>
                                
                              </table>
                            </div>
                            <!-- /.card-body -->
                            
                        
                          <!-- /.card -->
                    </div>

                    <div class="card">
                        <div class="card-header">
                          <h1 class="card-title">Formulaire d'affiliation </h1>
                        </div>
                        <form id="form_add_affiliation" name="form_add_affiliation">
                          <div class="card-body">
                                
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label>Session*</label>
                                        <select class="form-control" id="id_session_promo" name="id_session_promo" onchange="resetMenus()">
                                          <option  selected value="">Sélectionner</option>
                                            <?php foreach($allsession as $session): ?> 
                                            <option value="<?= $session->id_session_promo ?>"><?= $session->start_session ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Vacation*</label>
                                        <select class="form-control" id="id_vacation" name="id_vacation" onChange="getGroupSession(this.value);">
                                          <option  value="">-- Sélectionner  --</option>
                                              <?php foreach($allvacation as $vacation): ?> 
                                              <option value="<?= $vacation->id_vacation ?>"><?= $vacation->name_vaction ?></option>
                                              <?php endforeach; ?>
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
                                          <?php foreach($allprogram as $program): ?> 
                                                    <option value="<?= $program->id_program ?>"><?= $program->name_program ?></option>
                                                    <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="registration_date_affiliation"> Date d'affiliation </label>
                                        <input type="date" class="form-control"  id="registration_date_affiliation" name="registration_date_affiliation"
                                            min="<?php echo date('Y-m-d', strtotime('2015-01-01')); ?>" 
                                            max="<?php echo date('Y-m-d', strtotime('+1 year')); ?>"
                                        >
                                    </div>

                                    
                                </div>

                                


                            <div class="form-group">
                                <div class="progress d-none">
                                    <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                            </div>

                          </div>

                         
                          <div class="form-group justify-content-between">
                            <input type="hidden" name="affiliation_student" value="5">
                            <input type="hidden" name="id_member" id="id_member" value="<?= $student->id_student ?>">
                            <input type="hidden" name="newmenbre" id="newmenbre" value="0">
                            <?php if($can_cud):?>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Affilier
                            </button>
                            <?php endif?>
                          </div>
                          

                        </form>
                    </div>
                    
                  </div>
                  <!-- /.tab-pane -->
                  <div class="tab-pane" id="timeline">
                    <div class="card">
                      <div class="card-header">
                          <h1 class="card-title">Modifiez les informations personnelles</h1>
                      </div>
                      <form id="form_update_person">
                        <div class="card-body">
                                <?php
                                    include("modal/form_update_person.php"); 
                                ?>                              
                        </div>
                        <div class="form-group justify-content-between">
                            <input type="hidden" name="update_student" value="5">
                            <?php if($can_cud):?>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Modifier
                            </button>
                            <?php endif?>
                          </div>
                      </form>
                    </div>
                  </div>
                  <!-- /.tab-pane -->

                  <div class="tab-pane" id="settings">
                    <div class="card">
                      <div class="card-header">
                        <h1 class="card-title">Modifiez les informations liées à cet étudiant(e)</h1>
                      </div>
                      <form id="form_update_student" name="form_update_student">
                          <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Niveau d'étude*</label>
                                        <select class="form-control" id="study_level_student" name="study_level_student">
                                            <option value="">Sélectionner</option>
                                            <?= $this->generateOptionsFromConstantArray(STUDYLEVEL,$student->study_level_student); ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="last_school_student">Dernier etablissement *</label>
                                        <input type="text" class="form-control" id="last_school_student" name="last_school_student" value="<?= $student->last_school_student  ?>">
                                    </div>
                                </div>

                                

                    
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="picture_student">Choisissez une photo :</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="picture_student" name="picture_student">
                                            <label class="custom-file-label" for="picture_student"><?php if ($student->picture_student != null): ?>modifier <?php else: ?> ajouter <?php endif; ?></label>
                                        </div>
                                    </div>
                                </div>

                                


                            <div class="form-group">
                                <div class="progress d-none">
                                    <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                            </div>

                          </div>

                         
                          <div class="form-group justify-content-between">
                            <input type="hidden" name="update_student" value="5">
                            <input type="hidden" name="id_student" id="id_member" value="<?= $student->id_student ?>">
                            <input type="hidden" name="v_picture_student" id="v_picture_student" value="<?= $student->picture_student?>">
                            <?php if($can_cud):?>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Modifier
                            </button>
                            <?php endif?>
                          </div>
                          

                       </form>

                    </div>
                  </div>
                  <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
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

   
    
    $('#form_update_person').validate({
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
              type: "post",
              data: {
                v_nif_or_cin_person: function() {
                  return $("#v_nif_or_cin_person").val();
                },
              }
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
              type: "post",
              data: {
                v_email_person: function() {
                  return $("#v_email_person").val();
                },
              }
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
                        $(".progress").removeClass('d-none');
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
                        url:"<?=$this->generatepath('update-student')?>",
                        dataType: "json",
                        data:formdata ,
                        processData: false,
                        contentType: false,
                        cache: false,
                        beforeSend: function()
                        {
                            // Show image container
                            $("#form_update_person :input").prop("disabled", true);
                                $("#spinnerload").removeClass('d-none');
                            $(".progress-bar").width('0%');
                        },
                        success : function(data){
                            if (data.code == "0")
                            {
                              location.reload(true);
            
                            }
                          
                          
                            else {
                              //  $("#errorcategorie").html("<ul>"+data.msg+"</ul>");
                              //  $("#errorcategorie").css("display","block");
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
                            $("#form_update_person :input").prop("disabled", false);
            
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

    $('#form_update_student').validate({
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
            
          },
        submitHandler: function (form,e) {
         e.preventDefault();

               //alert( "Form successful submitted!" );
              
                      
               $(".progress").removeClass('d-none');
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
                  enctype: "multipart/form-data",
                  url:"<?=$this->generatepath('update-student')?>",
                  dataType: "json",
                  data: formdata,
                  processData: false,  // Important: désactive le traitement par défaut de jQuery
                  contentType: false, 
                
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_student :input").prop("disabled", true);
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
                            $("#form_update_student :input").prop("disabled", false);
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

    $('#form_add_affiliation').validate({
        rules: {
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
            remote: {
                url:"<?=$this->generatepath('check-affiliation')?>",
              type: "post",
              data: {
                id_student: function() {
                  return $("#id_member").val();
                },
              }
             }
            },
            registration_date_affiliation: {
            required: true,
            },
        },
        messages: {
          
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
            remote:"Cet  étudiant est deja affilier a ce programme ",
            },
            registration_date_affiliation: {
            required: "entrer la date de l'affiliation",

            },
          },
        submitHandler: function (form,e) {
         e.preventDefault();

             //  alert( "Form successful submitted!" );
              
                   
             $(".progress").removeClass('d-none');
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
                  enctype: "multipart/form-data",
                  url:"<?=$this->generatepath('add-affiliation')?>",
                  dataType: "json",
                  data: formdata,
                  processData: false,  // Important: désactive le traitement par défaut de jQuery
                  contentType: false, 
                
                beforeSend: function()
                {
                    // Show image container

                    $("#form_add_affiliation :input").prop("disabled", true);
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
                            $("#form_add_affiliation :input").prop("disabled", false);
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


<script>
   $(document).ready(function() {
 


 $('.deleteaff').click(function(e){
   e.preventDefault();
   var id_affiliation_student = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!les notes associées à cette affiliation seront supprimées",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-affiliation')?>",
      dataType: "json",
      data: {
        id_affiliation_student: id_affiliation_student,
        delete_affiliation: 'delete'
      },
       beforeSend: function()
            {
              //  $('table').addClass('loading');
              //     table.processing( true );
            },
       success : function(data){
           if (data.code == "0"){
              location.reload();
              //alert(data.msg);
            }
            else{
              toastr.error(data.msg);
            }
            
       }
       
       ,
    complete:function(data){
    // Hide image container
   // $('#listedesproduits').removeClass('loading');
  // table.processing(false);
        } 
        
   });
  }
  })
                
  //fn
 });
 });
</script>


<?php $scripts = ob_get_clean();?>



<?php require('templates/layout.php') ?>