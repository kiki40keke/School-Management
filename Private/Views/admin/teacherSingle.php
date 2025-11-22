<?php
$nav='teacher';
$ul='teacher';
$allcountry=$params['allcountry'];
$allcommune=$params['allcommune'];
$allClassroom=$params['allClassroom'];
$allvacation=$params['allvacation'];
$allsession=$params['allsession'];
$allaffiliation=$params['allaffiliation'];
$countryList=$params['countryList'];
$countrys=$params['countrys'];
$city_person=$params['city_person'];
$place_of_birth_person=$params['place_of_birth_person'];
$personn=$params['personn'];
$teacher=$params['teacher'];

$titlePage='Professeur: '.$personn->first_name_person.' '.$personn->last_name_person.' | ETA';
?>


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
              <li class="breadcrumb-item active">Profil du professeur </li>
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
                <?php if ($teacher->picture_teacher != null): ?>
                  <img class="profile-user-img img-fluid img-circle"
                       src=" <?=STORAGE?><?= $teacher->picture_teacher ?>"
                       alt="User profile picture">
                     <?php else: ?>

                        <img class="profile-user-img img-fluid img-circle"
                       src=" <?=STORAGE?>img/about/default-avatar.webp"
                       alt="User profile picture">

                       <?php endif; ?>
                </div>

                <h3 class="profile-username text-center"><?= $personn->first_name_person.' '.$personn->last_name_person ?></h3>

                <p class="text-muted text-center"><?= $teacher->id_teacher ?></p>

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
                    <b>Sexe</b> <span class="float-right"><?= $personn->sexe_person ?></span>
                  </li>
                  <li class="list-group-item">
                    <b>Statut Matrimonial</b> <span class="float-right"><?= $personn->civil_status_person ?></span>
                  </li>
                  <li class="list-group-item">
                    <b>Groupe sanguin</b> <span class="float-right"><?= $personn->blood_type_person ?></span>
                  </li>
                </ul>
               
                <a href="<?php if ($teacher->url_cv_teacher != null): ?> <?=STORAGE?><?= $teacher->url_cv_teacher ?><?php else: ?>javascript:void(0)<?php endif; ?>" 
                  <?php if ($teacher->url_cv_teacher != null): ?> target="_blank"<?php endif; ?>
                  class="btn btn-primary btn-block"><b>CURRICULUM VITAE</b></a>
                 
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

                <strong><i class="far fa-file-alt mr-1"></i> Remarques</strong>

                <p class="text-muted"><?= $teacher->description_teacher ?></p>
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
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Assignation</a></li>
                  <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab">Informations communes </a></li>
                  <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Informations uniques</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">
                    <div class="row">
                      <div class="col-12">
                        <div class="card">
                          <div class="card-header">
                            <?php if($can_cud):?>
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_affiliation_single">
                                Creer une affiliation
                            </button>
                            <?php endif?>
                          </div>
                          <div class="card-body">
                            <h5>Liste des affiliations et horaires</h5>
                            <table id="example2" class="table caption-top table-bordered table-hover table-responsive">
                              <caption>Liste des affiliations et horaires</caption>
                              <thead>
                                <tr>
                                    <th>Programme</th>
                                    <th>Cours</th>
                                    <th>Vacation</th>
                                    <th>Session</th>
                                    <th>Groupe</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php foreach($allaffiliation as $affiliation): ?> 
                                  <tr>
                                        <td><?= $affiliation->name_program ?></td>
                                        <td><?= $affiliation->name_course ?></td>
                                        <td><?= $affiliation->name_vaction ?></td>
                                        <td><?= $affiliation->start_session ?></td>
                                        <td><?= $affiliation->group_session_number ?></td>
                                        <td><?= $affiliation->registration_date_affiliate ?></td>

                                        <td>
                                            
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <button type="button" title="Mettre a jour ce type" class="btn btn-success viewschedule" data-id="<?= $affiliation->id_affiliate ?>">voir horaire</button>
                                                <?php if($can_cud):?>
                                                <button type="button" title="Mettre a jour ce type" class="btn btn-primary addschedule" data-id="<?= $affiliation->id_affiliate ?>">ajouter horaire</button>
                                                <button type="button" title="Supprimer ce type" class="btn btn-danger deleteaffiliation" data-id="<?= $affiliation->id_affiliate ?>">supprimer</button>
                                                <?php endif?>
                                            </div>
                                        </td>
                                  </tr>
                                <?php endforeach; ?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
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
                            <input type="hidden" name="update_teacher" value="5">
                            <?php if($can_cud):?>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Modiffiez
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
                                  <h1 class="card-title">Modifiez les informations liées à ce professeur</h1>
                      </div>
                      <form id="form_update_teacher">
                        <div class="card-body">
                            <div class="row">
                              <div class="form-group col-md-6">
                                  <label for="picture_teacher">Photo</label>
                                  <div class="input-group">
                                      <div class="custom-file">
                                          <input type="file" class="custom-file-input" id="picture_teacher" name="picture_teacher">
                                          <label class="custom-file-label" for="picture_teacher"><?php if ($teacher->picture_teacher != null): ?>modifier <?php else: ?> ajouter <?php endif; ?> image</label>
                                      </div>
                                      
                                  </div>
                              </div>
                              <div class="form-group col-md-6">
                                  <label for="url_cv_teacher">CURRICULUM VITAE</label>
                                  <div class="input-group">
                                  <div class="custom-file">
                                      <input type="file" class="custom-file-input" id="url_cv_teacher" name="url_cv_teacher">
                                      <label class="custom-file-label" for="url_cv_teacher"><?php if ($teacher->url_cv_teacher != null): ?>modifier <?php else: ?> ajouter <?php endif; ?> CV</label>
                                  </div>
                                  
                              </div>
                            </div>

                            <div class="row">
                      
                              <div class="form-group col-md-12">
                                  <label for="description_teacher"> Courte description </label>
                                  <textarea name="description_teacher" id="description_teacher" class="form-control" rows="4" cols="180"  placeholder="Enter ..."><?= html_entity_decode ( $teacher->description_teacher) ?> </textarea>
                              </div>
                            </div>

                            <div class="form-group"> 
                                <div class="progress d-none">
                                    <div class="progress-bar" style="width:0%">0%</div>
                                </div>
                            </div>

                          </div>
                          <div class="form-group justify-content-between">
                            <input type="hidden" name="update_teacher" value="5">
                            <input type="hidden" name="id_teacher" value="<?= $teacher->id_teacher ?>">
                            <input type="hidden" name="v_url_cv_teacher" id="v_url_cv_teacher" value="<?= $teacher->url_cv_teacher?>">
                              <input type="hidden" name="v_picture_teacher" id="v_picture_teacher" value="<?= $teacher->picture_teacher ?>">
                              <?php if($can_cud):?>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Modiffiez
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

  <?php
    include("modal/schedule.php"); 
    ?>
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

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
  function getCourse(val) {
    if(val !==''){
      $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('get-course')?>",
      data:'id_program='+val,
      success: function(data){
        $("#id_course_program").html(data);
      }
      });


    }
    else{
      var id_course_program = document.getElementById("id_course_program");
      id_course_program.innerHTML = '<option  value="">-- Sélectionner --</option>';
    }             
	}
</script>

<script>
    function resetMenuss() {
        var id_vacation = document.getElementById("id_vacations");
        var id_group_session = document.getElementById("id_group_sessions");
        
        // Réinitialiser le menu B
        id_vacation.selectedIndex = 0;
        
        // Effacer le contenu du menu C
        id_group_session.innerHTML = '<option selected value="">Sélectionner</option>';
    }
</script>

<script>
    (function() {
    'use strict';
    $('#form_add_affiliation_single').validate({
        rules: {
            id_program: {
             required: true,
             },
             id_course_program: {
             required: true,
             remote: {
                url:  "<?=$this->generatepath('check-assignement')?>",
              type: "post",
              data: {
                id_group_session: function() {
                  return $("#id_group_session").val();
                },
              }
             }
             },
             id_session_promo: {
             required: true,
             },
            id_vacation: {
             required: true,
             },
             id_group_session: {
            required: true, 
            },
            id_teacher: {
            required: true, 
            },
        },
        messages: {
            id_program: {
             required: "Sélectionner un programme",
             },
             id_course_program: {
             required: "Sélectionner un cours",
             remote: "Ce cours avec le groupe sélectionné est déjà attribué",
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
            id_teacher: {
            required: "Sélectionner un professeur", 
            },
          },
        submitHandler: function (form,e) {
         e.preventDefault();

         // alert( "Form successful submitted!" );
         
                // Get form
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
                url:"<?=$this->generatepath('insert-assignement')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_add_affiliation_single :input").prop("disabled", true);
                        $("#spinnerload").removeClass('d-none');
                     $(".progress-bar").width('0%');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                      location.reload(true);

                     // alert(data.msg);
     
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
                     $("#form_add_affiliation_single :input").prop("disabled", false);
    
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

    // Gestion du clic sur le bouton "Voir l'horaire"
    $('.viewschedule').click(function(e) {
      e.preventDefault();
      var id = $(this).data('id');

      $.ajax({
        type: "POST",
        url:"<?=$this->generatepath('get-schedule')?>",
        data: 'id_affiliate=' + id,
        success: function(data) {
          $("#body_shedule").html(data);
          $('#modal_view_schedule').modal('show');

          // Après avoir affiché le modal, ajoutez le gestionnaire de clic pour les boutons de suppression
          $('.deleteschedule').click(function(e) {
            e.preventDefault();
            var id_schedule = $(this).data('id');


            // Affichez la boîte de dialogue de confirmation
            Swal.fire({
              title: 'Voulez-vous vraiment l\'effacer ?',
              text: "Cette Action est Irréversible! Toutes les autres informations associées à cet horaire seront supprimées",
              icon: 'question',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'Oui, supprimez-le !'
            }).then((result) => {
              if (result.isConfirmed) {
                // Effectuez la requête AJAX pour supprimer l'horaire
                $.ajax({
                  type: "POST",
                  url:"<?=$this->generatepath('delete-schedule')?>",
                  dataType: "json",
                  data: {
                    id_schedule: id_schedule,
                    delete_schedule: 'delete'
                  },
                  beforeSend: function() {
                    // Ajoutez un indicateur de chargement si nécessaire
                  },
                  success: function(data) {
                    if (data.code == "0") {
                      location.reload();
                      //alert(data.msg);
                    } else {
                      toastr.error(data.msg);
                    }
                  },
                  complete: function(data) {
                    // Masquez l'indicateur de chargement si nécessaire
                  }
                });
              }
            });
          });
        }
      });
    });
  });
</script>

<script>
    $(document).ready(function() { 
      $('.addschedule').click(function(e){
        e.preventDefault();
    var id = $(this).data('id');
     // alert(id); 
        
     var hiddenInput = document.getElementById("id_affiliate");

    // Modifier la valeur du champ
    hiddenInput.value = id;

    $('#modal_add_schedule').modal('show');
      });
    });
</script>

<script>
  function submitFormAddSchedule(form) {
    // Get form
    var formdata = new FormData(form);

    $.ajax({
      xhr: function() {
        var xhr = new window.XMLHttpRequest();
        xhr.upload.addEventListener("progress", function(evt) {
          if (evt.lengthComputable) {
            var percentComplete = ((evt.loaded / evt.total) * 100);
            $(".progress-bar").width(percentComplete + '%');
            $(".progress-bar").html(percentComplete + '%');
          }
        }, false);
        return xhr;
      },
      type: "POST",
      url:"<?=$this->generatepath('add-schedule')?>",
      dataType: "json",
      data: formdata,
      processData: false,
      contentType: false,
      cache: false,
      beforeSend: function() {
        // Show image container
        $("#form_add_schedule :input").prop("disabled", true);
        $("#spinnerload").removeClass('d-none');
        $(".progress").removeClass('d-none');
        $(".progress-bar").width('0%');
      },
      success: function(data) {
        if (data.code == "0") {
          location.reload(true);
          //alert(data.msg);
        } else {
          $("#viewerrors").html("<ul>"+data.msg+"</ul>").removeClass("d-none");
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
      complete: function(data) {
        // Hide image container
        $("#spinnerload").addClass('d-none');
        $("#form_add_schedule :input").prop("disabled", false);
        $(".progress-bar").width('0%');
        $(".progress").addClass('d-none');
      }
    }).fail(function(jqXHR, textStatus, errorThrown) {
      // Handle errors here
      console.error("AJAX Fail: " + textStatus, errorThrown);
    });
  }




    $.validator.addMethod("checkTimeInterval", function(value, element) {
    var start_time = $("#start_time").val();
    var end_time = $("#end_time").val();

    if (start_time && end_time) {
      // Convertir les heures de début et de fin en objets Date
      var startTime = new Date("01/01/2023 " + start_time);
      var endTime = new Date("01/01/2023 " + end_time);

      // Calculer la différence en millisecondes entre les deux heures
      var timeDiff = endTime.getTime() - startTime.getTime();

      // Convertir la différence en heures
      var hoursDiff = timeDiff / (1000 * 3600);

      // Vérifier si l'intervalle est supérieur ou égal à 1 heure et inférieur ou égal à 4 heures
      return hoursDiff >= 1 && hoursDiff <= 4;
    }

    // Retourner true si l'un des champs est vide ou si la validation est réussie
    return true;
  }, "L'heure de fin doit être supérieure ou égale de 1h à l'heure de début et ne doit pas dépasser 4 heures.");



  $('#form_add_schedule').validate({
    rules: {
      id_classroom: {
        required: true,
      },
      day_of_week: {
        required: true,
      },
      start_time: {
        required: true,
        time: true, // Vérifie si la valeur est une heure valide
        min: "07:00", // Définit l'heure minimale
        max: "20:00" // Définit l'heure maximale
      },
      end_time: {
        required: true,
        time: true, // Vérifie si la valeur est une heure valide
        min: "07:00", // Définit l'heure minimale
        max: "20:00", // Définit l'heure maximale
        greaterThan: "#start_time",
        checkTimeInterval: true,
      },
    },
    messages: {
      id_classroom: {
        required: "Sélectionner une salle de classe",
      },
      day_of_week: {
        required: "Sélectionner un jour dans la semaine",
      },
      start_time: {
        required: "Donner l'heure de début",
        time: "La valeur n'est pas une heure valide",
        min: "L'heure minimale est 07:00", 
        max: "L'heure maximale est 20:00" 
      },
      end_time: {
        required: "Donner l'heure de fin",
        time: "La valeur n'est pas une heure valide",
        min: "L'heure minimale est 07:00", 
        max: "L'heure maximale est 20:00",
        greaterThan: "L'heure de fin doit être supérieure à l'heure de début.",
        checkTimeInterval: "L'heure de fin doit être supérieure ou égale de 1h à l'heure de début et ne doit pas dépasser 4 heures."
      },
    },
    submitHandler: function(form, e) {
      e.preventDefault();

      // alert( "Form successful submitted!" );

      // Get form
      e.preventDefault();
      

      // Call the submitForm function
      submitFormAddSchedule(form);
    },
    errorElement: 'span',
    errorPlacement: function(error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function(element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function(element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
      $(element).addClass('is-valid');
    },
  });

</script>

<script>
   $(document).ready(function() {
 


 $('.deleteaffiliation').click(function(e){
   e.preventDefault();
   var id_affiliate = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à cet affiliation seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-assignement')?>",
      dataType: "json",
      data: {
        id_affiliate: id_affiliate,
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
            required: true,
            minlength:10,
            maxlength:10,
            remote: {
              url: "<?=$this->generatepath('check-nif')?>",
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
            required: true,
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
                required: 'Entrer le CIN/NIF de la personne ',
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
                required: 'Entrer l\'email de la personne',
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
                        url:"<?=$this->generatepath('update-teacher')?>",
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

    })();
</script>

<script>
    (function() {
    'use strict';

    $('#form_update_teacher').validate({
        rules: {
            picture_teacher: {
            extension: "png|jpeg|webp|gif|jpg",
            },
            url_cv_teacher: {
              extension: "pdf",
            },
            description_teacher: {
            required:true,
            minlength:10,
            maxlength:500,
            },
        },
        messages: {
             picture_teacher: {
              extension: "Veuillez télécharger une image avec une extension de fichier valide (png, jpeg, webp, gif, jpg).",
             },
             url_cv_teacher: {
              extension: "Veuillez télécharger un fichier PDF",
             },
             description_teacher: {
              required:"true",
                minlength: 'Veuillez saisir au moins 10 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 500 caractères.',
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
                  url: "<?=$this->generatepath('update-teacher')?>",
                  dataType: "json",
                  data: formdata,
                  processData: false,  // Important: désactive le traitement par défaut de jQuery
                  contentType: false, 
                
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_teacher :input").prop("disabled", true);
                        $("#spinnerload").removeClass('d-none');
                     $(".progress-bar").width('0%');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                      location.reload(true);
                       ///alert(data.msg);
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
                            $("#form_update_teacher :input").prop("disabled", false);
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