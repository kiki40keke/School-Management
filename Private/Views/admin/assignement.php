<?php
$nav='teacher';
$ul='assignement';
$titlePage='Gestion Horaire et affiliation |ETA';
$allteacher=$params['allteacher'];
$allprogram=$params['allprogram'];
$allsession=$params['allsession'];
$allvacation=$params['allvacation'];
$allClassroom=$params['allClassroom'];
$allaffiliation=$params['allaffiliation'];
?>
<?php ob_start();
  include("includes/css/datatable.php");
?>
<?php $stylesheets = ob_get_clean(); ?>
<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header"> 
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Gestion Horaire et affiliation</h1>
            
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Gestion Horaire et affiliation</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <div class="card-header">
              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_affiliation">
                  Creer une affiliation
                </button>

            </div>

            <div class="card">
                
                <div class="card-body">
                    <table id="example2" class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Professeur</th>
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
                                <th scope="row"><?= $affiliation->first_name_person ?> <?= $affiliation->last_name_person ?></th>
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
                <!-- /.card-body -->
                
                </div>
                <!-- /.card -->
            </div>

        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


    <?php
    include("modal/schedule.php"); 
    ?>


<?php $content = ob_get_clean(); ?>

<?php ob_start(); 
include("includes/js/datatable.php");
?>

<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

  

<script>
    (function() {
    'use strict';
    $('#form_add_affiliation').validate({
        rules: {
            id_program: {
             required: true,
             },
             id_course_program: {
             required: true,
             remote: {
                url:"<?=$this->generatepath('check-assignement')?>",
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

                    $("#form_add_affiliation :input").prop("disabled", true);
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
    function resetMenus() {
        var id_vacation = document.getElementById("id_vacation");
        var id_group_session = document.getElementById("id_group_session");
        
        // Réinitialiser le menu B
        id_vacation.selectedIndex = 0;
        
        // Effacer le contenu du menu C
        id_group_session.innerHTML = '<option selected value="">Sélectionner</option>';
    }
</script>

<!-- Ajoutez le code suivant après l'inclusion de votre bibliothèque JavaScript (par exemple, jQuery) -->

<script>
  $(document).ready(function() {

    // Gestion du clic sur le bouton "Voir l'horaire"
    $('.viewschedule').click(function(e) {
      e.preventDefault();
      var id = $(this).data('id');

      $.ajax({
        type: "POST",
        url: "<?=$this->generatepath('get-schedule')?>",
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
                  url: "<?=$this->generatepath('delete-schedule')?>",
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



<?php $scripts = ob_get_clean();?>


<?php require('templates/layout.php') ?>