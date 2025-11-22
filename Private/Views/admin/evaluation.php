<?php
$nav='skill';
$ul='evaluation';
$titlePage='Gestion Evaluation  |ETA';
$vieweavaluation=$params['vieweavaluation'];
$allRatingStudent=$params['allRatingStudent']?? '';
$allevaluation=$params['allevaluation']?? '';
$award=$params['award']?? '';
$allvacation=$params['allvacation'];
$allsession=$params['allsession'];
$allprogram=$params['allprogram'];
?>
<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Gestion Evaluation </h1>
            
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Gestion Evaluation</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row" id="search-award">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h2>Rechercher un Palmarès</h2>
                    </div>
                    <div class="card-body">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_search_award_code">
                            <i class="fa fa-search"></i> Rechercher par code
                        </button>

                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_search_award_critera">
                            <i class="fa fa-search"></i> Rechercher par critères
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <?php if($vieweavaluation) :?>

        <div class="row" id="viewevaluation">
          <div class="col-12">
            <div class="card">

              <div class="card-header">
                  <h2>Palmarès : <?= $award->id_awards ?> </h2>
                  <span>Programme : <strong><?= $award->name_program ?></strong></span>
                  <span>Cours : <strong><?= $award->name_course ?></strong></span>
                  <span>Session : <strong><?= $award->start_session ?></strong></span>
                  <span>Vacation : <strong><?= $award->name_vaction ?></strong></span>
                  <span>Groupe : <strong><?= $award->group_session_number ?></strong></span>
                  <p></p>
                  <?php if($can_cud):?>
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_evaluation">
                  Ajouter une évaluation dans ce Palmarès
                  </button>
                  <?php endif?>

              </div>
                    
              <div class="card-body">
                <div class="card card-primary card-outline card-outline-tabs">
                  <div class="card-header p-0 border-bottom-0">
                    <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                      <li class="nav-item">
                        <a class="nav-link active" id="custom-tabs-four-home-tab" data-toggle="pill" href="#custom-tabs-four-home" role="tab" aria-controls="custom-tabs-four-home" aria-selected="true">Liste évaluations</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" id="custom-tabs-four-profile-tab" data-toggle="pill" href="#custom-tabs-four-profile" role="tab" aria-controls="custom-tabs-four-profile" aria-selected="false">Liste étudiants</a>
                      </li>
                      
                    </ul>
                  </div>
                  <div class="card-body">
                    <div class="tab-content" id="custom-tabs-four-tabContent">
                      <div class="tab-pane fade show active" id="custom-tabs-four-home" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">
                        <table id="example2" class="table table-bordered table-hover table-responsive">
                          <thead>
                            <tr>
                                <th>#</th>
                                <th>Type d'évaluation</th>
                                <th>Date Creation</th>
                                <th></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php foreach($allevaluation as $evaluation): ?> 
                            <tr>
                                  <th scope="row"><?= $evaluation->id_evaluation ?></th>
                                  <td><?= $evaluation->type_evaluation ?></td>
                                  <td><?= $evaluation->registration_date_evaluation ?></td>

                                  

                                  <td class="project-actions text-right">

                                    <a class="btn btn-info btn-sm" href="<?= $this->generatepath('admin-evaluation-single',['id_evaluation'=>$evaluation->id_evaluation])?>">
                                    <i class="fa fa-search"></i>Voir plus
                                    </a>
                                    <?php if($can_cud):?>
                                      <button class="btn btn-danger btn-sm delete_evaluation" type="button" data-id_evaluation="<?= $evaluation->id_evaluation ?>">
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
                      <div class="tab-pane fade" id="custom-tabs-four-profile" role="tabpanel" aria-labelledby="custom-tabs-four-profile-tab">
                        <table id="example2" class="table table-bordered table-hover table-responsive">
                          <thead>
                            <tr>
                                <th>Code étudiant</th>
                                <th>Nom Complet</th>
                                <th>Intra</th>
                                <th>Final</th>
                                <th>Resultat</th>
                            </tr>
                          </thead>
                          <tbody>
                          <?php foreach($allRatingStudent as $rate): ?> 
                            <tr>
                              <th scope="row"><?= $rate['id_student'] ?></th>
                              <td><?= $rate['first_name_person'] ?> <?= $rate['last_name_person'] ?></td>
                              <td><?= $rate['ratingIntra'] ?></td>
                              <td><?= $rate['ratingFinal'] ?></td>
                              <td><?= $rate['ratingTotal'] ?></td>

                            </tr>
                            <?php endforeach; ?>
                          </tbody>                     
                        </table>
                      </div>
                      
                    </div>
                  </div>
                  <!-- /.card -->
                </div>
              </div>
              <!-- /.card-body -->
                    
            </div>
            <!-- /.card -->
            
          </div> <!-- /.col12 -->

        </div>
        <?php endif; ?>

        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


    <?php
    include("modal/modalevaluation.php"); 
    ?>


<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>

<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

<script>
    (function() {
    'use strict';
    $('#form_search_award_critera').validate({
        rules: {
            id_program: {
             required: true,
             },
             id_course_program: {
             required: true,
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
        },
        messages: {
            id_program: {
             required: "Sélectionner un programme",
             },
             id_course_program: {
             required: "Sélectionner un cours",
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
                url:"<?=$this->generatepath('check-award-critearia')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_search_award_critera :input").prop("disabled", true);
                    $("#spinnerload").removeClass('d-none');
                     $(".progress").removeClass('d-none');
                    $(".progress-bar").width('0%');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                        // location.reload(true);
                    // alert(data.msg);

                     window.location.href ="/admin/award/single/"+data.msg+"/evaluation";
                    }
                   
                  
                    else {
                       // alert(data.msg);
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
            complete:function(data){
        // Hide image container
                       $("#spinnerload").addClass('d-none');
                     $("#form_search_award_critera :input").prop("disabled", false);
                     $(".progress-bar").width('0%');
                    $(".progress").addClass('d-none');
    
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
    $('#form_search_award_code').validate({
        rules: {
            id_awards: {
             required: true,
             },
             
        },
        messages: {
            id_awards: {
             required: "Entrer le code du palmarès",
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
                url:"<?=$this->generatepath('check-award-code')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_search_award_code :input").prop("disabled", true);
                    $("#spinnerload").removeClass('d-none');
                     $(".progress").removeClass('d-none');
                    $(".progress-bar").width('0%');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                        // location.reload(true);

                     //alert(data.msg);

                     window.location.href ="/admin/award/single/"+data.msg+"/evaluation";
     
                    }
                   
                  
                    else {
                       // alert(data.msg);
                        $("#viewerrorscode").html("<ul>"+data.msg+"</ul>").removeClass("d-none");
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
                     $("#form_search_award_code :input").prop("disabled", false);
                     $(".progress-bar").width('0%');
                    $(".progress").addClass('d-none');
    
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
    $('#form_add_evaluation').validate({
        rules: {
            type_evaluation: {
             required: true,
             },
             
             
        },
        messages: {
            type_evaluation: {
             required: "Sélectionner un type d'évaluation",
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
                url:"<?=$this->generatepath('add-evaluation')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_add_evaluation :input").prop("disabled", true);
                    $("#spinnerload").removeClass('d-none');
                     $(".progress").removeClass('d-none');
                    $(".progress-bar").width('0%');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                        location.reload(true);

                        //alert(data.msg);

     
                    }
                   
                  
                    else {
                       // alert(data.msg);
                        $("#viewerrorsevaluation").html("<ul>"+data.msg+"</ul>").removeClass("d-none");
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
                     $("#form_add_evaluation :input").prop("disabled", false);
                     $(".progress-bar").width('0%');
                    $(".progress").addClass('d-none');
    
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

<script>
   $(document).ready(function() {
 


 $('.delete_evaluation').click(function(e){
   e.preventDefault();
   var id_evaluation = $(this).data('id_evaluation');
   

 //cm

  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-evaluation')?>",
      dataType: "json",
      data: {
        id_evaluation: id_evaluation,
        delete_evaluation: 'delete'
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