<?php
$nav='student';
$ul='student-form-affiliation';
$titlePage='Affilier etudiant  -ETA';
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
            <h1>Affilier etudiant</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Affilier etudiant</li>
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
                        

                        <form id="form_code" name="form_code">
                          <div class="row">
                              <div class="col-md-3"></div>
                              <div class="form-group col-md-6">
                                  <label for="id_member">Code de l'étudiant *</label>
                                  <input type="text" class="form-control" id="id_member" name="id_member" placeholder="Ex: ETA-####-E-####">
                              </div>
                              <input type="hidden" name="newmenbre" id="newmenbre" value="O">

                              <div class="col-md-3"></div>
                          </div>
                          <button class="btn btn-primary">Suivant</button>
                        </form>
                    
                    </div>
                    <div id="information-part" class="content" role="tabpanel" aria-labelledby="information-part-trigger">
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

    $.validator.addMethod("etaFormat", function(value, element) {
    // Vérifier le format de la valeur
    return this.optional(element) || /^ETA-\d{4}-(E|e)-\d{4}$/.test(value.toUpperCase());
    }, "Veuillez entrer une valeur au format ETA-xxxx-e-xxxx.");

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
                required: 'Entrer le code de l\'etudiant',
                minlength: 'Veuillez saisir au moins 15 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 15 caractères.',
                etaFormat:"Veuillez entrer une valeur au format ETA-xxxx-E-xxxx.",
                remote:"Ce code ne convient a aucun  étudiant",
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
              
                      // Get form
                    //  $(".progress").removeClass('d-none');
          

            

                   // var mergedData = $('#form_person, #form_add_affiliation').serialize();

                    //alert(mergedData);

                    var mergedData = new FormData();

                 
                  var id_member= $('#form_code input[name="id_member"]').val();

                  if(id_member.length==15){
                    mergedData.append('id_member', $('#form_code input[name="id_member"]').val());
                    mergedData.append('newmenbre', $('#form_code input[name="newmenbre"]').val());
                  }
                 //specific
                 mergedData.append('id_session_promo', $('#form_add_affiliation select[name="id_session_promo"]').val());
                 mergedData.append('id_vacation', $('#form_add_affiliation select[name="id_vacation"]').val());
                 mergedData.append('id_group_session', $('#form_add_affiliation select[name="id_group_session"]').val());
                 mergedData.append('id_program', $('#form_add_affiliation select[name="id_program"]').val());
                 mergedData.append('registration_date_affiliation', $('#form_add_affiliation input[name="registration_date_affiliation"]').val());

                 mergedData.append('affiliation_student', $('#form_add_affiliation input[name="affiliation_student"]').val());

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
                  url:"<?=$this->generatepath('add-affiliation')?>",
                  dataType: "json",
                  data: mergedData,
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



<?php $scripts = ob_get_clean();?>

<?php require('templates/layout.php') ?>