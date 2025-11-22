<?php
$nav='skill';
$ul='report-individual';
$titlePage='Bulletin Individuel  |ETA';
$allprogram=$params['allprogram']??'';
$allsession=$params['allsession'];
$allvacation=$params['allvacation'];
?>

<?php ob_start(); ?>
     <!-- BS Stepper -->
  <link rel="stylesheet" href="<?=SCRIPTS?>plugins/bs-stepper/css/bs-stepper.min.css">
<?php $stylesheets = ob_get_clean(); ?>

<?php ob_start();?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Bulletin étudiant</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Bulletin étudiant</li>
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
                    <div class="step" data-target="#affiliation-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="affiliation-part" id="affiliation-part-trigger">
                        <span class="bs-stepper-circle">1</span>
                      </button>
                    </div>
                    <div class="line"></div>
                    <div class="step" data-target="#student-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="student-part" id="student-part-trigger">
                        <span class="bs-stepper-circle">2</span>
                      </button>
                    </div>
                    <div class="line"></div>
                    <div class="step" data-target="#report-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="report-part" id="report-part-trigger">
                        <span class="bs-stepper-circle">3</span>
                      </button>
                    </div>
                  </div>
                  <div class="bs-stepper-content">
                    <!-- your steps content here -->
                    <div id="affiliation-part" class="content" role="tabpanel" aria-labelledby="affiliation-part-trigger">
                        <h3>rechercher le groupe dont l'etudiant est assigner</h3>

                        <form id="form_affiliation" name="form_affiliation">
                          <div class="card-body">
                                
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Session*</label>
                                        <select class="form-control" id="id_session_promo" name="id_session_promo" onchange="resetMenus()">
                                          <option  selected value="">Sélectionner</option>
                                            <?php foreach($allsession as $session): ?> 
                                            <option value="<?= $session->id_session_promo ?>"><?= $session->start_session ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Vacation*</label>
                                        <select class="form-control" id="id_vacation" name="id_vacation" onChange="getGroupSession(this.value);">
                                          <option  value="">-- Sélectionner  --</option>
                                              <?php foreach($allvacation as $vacation): ?> 
                                              <option value="<?= $vacation->id_vacation ?>"><?= $vacation->name_vaction ?></option>
                                              <?php endforeach; ?>
                                         </select>
                                    </div>

                                    

                                </div>

                                <div class="row">

                                    <div class="form-group col-md-6">
                                        <label>Groupe de session*</label>
                                        <select class="form-control" id="id_group_session" name="id_group_session">
                                          <option  value="">Sélectionner</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Programme*</label>
                                        <select class="form-control select2" id="id_program" name="id_program"  style="width: 100%;">
                                          <option  value="">-- Sélectionner --</option>
                                          <?php foreach($allprogram as $program): ?> 
                                                    <option value="<?= $program->id_program ?>"><?= $program->name_program ?></option>
                                                    <?php endforeach; ?>
                                        </select>
                                    </div>

                                    

                                    
                                </div>

                                <p>
                                  <ul id="viewerrors"  class="bg-danger d-none">
                                
                                  </ul>
                                </p>

                          </div>

                         
                          <div class="form-group justify-content-between">
                            <input type="hidden" name="check_affiliation_student" value="5">
                           
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Suivant
                            </button>
                          </div>
                          

                       </form>
                    </div>
                    <div id="student-part" class="content" role="tabpanel" aria-labelledby="student-part-trigger">
                      <h3>critères de bulletin</h3>

                      <form id="form_student" name="form_student">
                        <div class="card-body">
                              
                              
                              <div class="row">

                                  <div class="form-group col-md-3">
                                      <label>Session*</label>
                                      <select class="form-control" id="id_session_program" name="id_session_program">
                                        
                                      </select>
                                  </div>

                                  <div class="form-group col-md-3">
                                        <label>Type *</label>
                                        <select class="form-control" id="type_evaluation" name="type_evaluation">
                                          <option  value="">Sélectionner</option>
                                          <option  value="Intra">Intra</option>
                                          <option  value="Final">Final</option>
                                          <option  value="Palmarès">Palmarès</option>
                                          <option  value="Bulletin">Bulletin</option>
                                        </select>
                                    </div>

                                  <div class="form-group col-md-6">
                                      <label>Etudiants*</label>
                                      <select class="form-control select2" id="id_student" name="id_student"  style="width: 100%;">
                                      
                                      </select>
                                  </div>

                                  
                              </div>

                              <p>
                                <ul id="viewerrorsstudent"  class="bg-danger d-none">
                              
                                </ul>
                              </p>

                        </div>

                      
                        <div class="form-group justify-content-between">
                          <input type="hidden" name="search_report_single" value="5">
                          <button class="btn btn-primary" type="button" onclick="stepper.previous()">Précédent</button>

                          <button type="submit" class="btn btn-primary">
                              <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                              Suivant
                          </button>
                        </div>
                        

                      </form>
                    </div>
                    <div id="report-part" class="content" role="tabpanel" aria-labelledby="report-part-trigger">
                     
                            <div class="row">
                                  <div class="col-md-3">
                                    <div class="card">
                                      <div class="card-header">
                                        <h3 class="card-title">
                                          <i class="fas fa-text-width"></i>
                                          Informations de l'étudiant
                                        </h3>
                                      </div>
                                      <!-- /.card-header -->
                                      <div class="card-body">
                                        <dl class="row" id="viewinfo">
                                            
                                          
                                        </dl>
                                      </div>
                                      <!-- /.card-body -->
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header text-center">
                                          <h3 id="viewTypeEvaluation"></h3>
                                        </div>
                                        <!-- /.card-header -->
                                        <div class="card-body" id="viewReport">
                                          
                                        </div>
                                        <!-- /.card-body -->
                                        <div class="card-footer clearfix">
                                            <form id="report-single" method="post" action="<?=$this->generatepath('generate-report-single')?>">
                                                <input type="hidden"  name="report" value="single">
                                                <input type="hidden" id="report_id_session_program" name="id_session_program" value="5">
                                                <input type="hidden" id="report_id_student" name="id_student" value="5">
                                                <input type="hidden" id="report_type_evaluation" name="type_evaluation" value="5">
                                                <input type="hidden" id="report_id_group_session" name="id_group_session" value="5">
                                                <input type="hidden" id="report_id_program" name="id_program" value="5">
                                                <button type="submit" class="btn btn-primary">Generer ce rapport <i class="far fa-file-pdf"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                  </div>
                                  <div class="col-md-3">
                                    <div class="card">
                                      <div class="card-header">
                                        <h3 class="card-title">
                                          <i class="fas fa-text-width"></i>
                                          a propos des résultats
                                        </h3>
                                      </div>
                                      <!-- /.card-header -->
                                      <div class="card-body">
                                        <dl class="row" id="viewResult">
                                          
                                        </dl>
                                      </div>
                                      <!-- /.card-body -->
                                    </div>
                                  </div>
                            </div>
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

    $('#form_affiliation').validate({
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
            },
            
          },
        submitHandler: function (form,e) {
         e.preventDefault();

               //alert( "Form successful submitted!" );
              
                    
                 // Create an FormData object 
                var formdata = new FormData(form);
                  
            $.ajax({
                        
                  type: "POST",
                  url:"<?=$this->generatepath('check-report')?>",
                  dataType: "json",
                  data:formdata ,
                  processData: false,
                  contentType: false,
                  cache: false,
                
                beforeSend: function()
                {
                    // Show image container

                    $("#form_affiliation :input").prop("disabled", true);
                        $("#spinnerload").removeClass('d-none');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                       // location.reload(true);
                       //alert(data.msg);
                       $("#id_session_program").html(data.listSession);
                       $("#id_student").html(data.listStudent);
                       

                       stepper.next();
                    }
                   
                    else {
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
                            $("#form_affiliation :input").prop("disabled", false);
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

    $('#form_student').validate({
        rules: {
          id_session_program: {
            required:true,
            },
            
            id_student: {
            required:true,
            },
            type_evaluation: {
            required:true,
            },
            
        },
        messages: {
          
          id_session_program: {
             required: "Sélectionner une session",
             },
            
             id_student: {
            required: "Sélectionner un étudiant",
            },
            type_evaluation: {
             required: "Sélectionner un type d'évaluation",
             },
            
          },
        submitHandler: function (form,e) {
              e.preventDefault();

                 // Create an FormData object 
                //var formdata = new FormData(form);
                var mergedData = new FormData();

                mergedData.append('id_group_session', $('#form_affiliation select[name="id_group_session"]').val());
                mergedData.append('id_program', $('#form_affiliation select[name="id_program"]').val());
                mergedData.append('id_session_program', $('#form_student select[name="id_session_program"]').val());
                mergedData.append('id_student', $('#form_student select[name="id_student"]').val());
                mergedData.append('type_evaluation', $('#form_student select[name="type_evaluation"]').val());

                mergedData.append('search_report_single', $('#form_student input[name="search_report_single"]').val());

                  
            $.ajax({
                        
                  type: "POST",
                  url:"<?=$this->generatepath('view-report-single')?>",
                  dataType: "json",
                  data:mergedData ,
                  processData: false,
                  contentType: false,
                  cache: false,
                
                beforeSend: function()
                {
                    // Show image container

                    $("#form_student :input").prop("disabled", true);
                        $("#spinnerload").removeClass('d-none');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                       // location.reload(true);
                       //alert(data.msg);
                       var type_evaluation = $("#type_evaluation").val();

                       $("#viewTypeEvaluation").html(type_evaluation);
                       $("#viewinfo").html(data.infoStudent);
                       $("#viewReport").html(data.infoReport);
                       $("#viewResult").html(data.infoMention);

                        var id_group_session = $("#id_group_session").val();
                        $("#report_id_group_session").val(id_group_session);

                        var id_session_program = $("#id_session_program").val();
                        $("#report_id_session_program").val(id_session_program);

                        var id_student = $("#id_student").val();
                        $("#report_id_student").val(id_student);

                        var type_evaluation = $("#type_evaluation").val();
                        $("#report_type_evaluation").val(type_evaluation);

                        var id_program = $("#id_program").val();
                        $("#report_id_program").val(id_program);

                       stepper.next();
                    }
                   
                    else {
                      $("#viewerrorsstudent").html("<ul>"+data.msg+"</ul>").removeClass("d-none");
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
                            $("#form_student :input").prop("disabled", false);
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



