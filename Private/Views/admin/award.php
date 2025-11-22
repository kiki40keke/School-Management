<?php
$nav='skill';
$ul='award';
$titlePage='Gestion Palmarès  |ETA';
$allprogram=$params['allprogram'];
$allsession=$params['allsession'];
$allAward=$params['allAward'];
$allvacation=$params['allvacation'];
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
            <h1 class="m-0">Gestion Palmarès </h1>
            
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Gestion Palmarès</li>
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
              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_award">
                  Creer une palmarès
                </button>

            </div>

            <div class="card">
                
                <div class="card-body">
                    <table id="example2" class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Programme</th>
                        <th>Cours</th>
                        <th>Vacation</th>
                        <th>Session</th>
                        <th>Groupe</th>
                        <th>Date Creation</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                        
                        <?php foreach($allAward as $award): ?> 
                          <tr>
                                <th scope="row"><?= $award->id_awards ?></th>
                                <td><?= $award->name_program ?></td>
                                <td><?= $award->name_course ?></td>
                                <td><?= $award->name_vaction ?></td>
                                <td><?= $award->start_session ?></td>
                                <td><?= $award->group_session_number ?></td>
                                <td><?= $award->registration_date_awards ?></td>

                                

                                <td class="project-actions text-right">

                                  <a class="btn btn-info btn-sm" href="<?= $this->generatepath('admin-award-single',['id_awards'=>$award->id_awards]) ?>">
                                  <i class="fa fa-search"></i>Voir plus
                                  </a>
                                  <?php if($can_cud):?>
                                    <button class="deleteaward btn btn-danger btn-sm" type="button" data-id_awards="<?= $award->id_awards ?>">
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
    include("modal/modalaward.php"); 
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
    $('#form_add_award').validate({
        rules: {
            id_program: {
             required: true,
             },
             id_course_program: {
             required: true,
             remote: {
                url:"<?=$this->generatepath('check-award')?>",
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
        },
        messages: {
            id_program: {
             required: "Sélectionner un programme",
             },
             id_course_program: {
             required: "Sélectionner un cours",
             remote: "il existe deja un palmares pour ce cours avec ce groupe d'etudiant",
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
                url:"<?=$this->generatepath('delete-request')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_add_award :input").prop("disabled", true);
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
                     $("#form_add_award :input").prop("disabled", false);
    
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
 


 $('.deleteaward').click(function(e){
   e.preventDefault();
   var id_awards = $(this).data('id_awards');
   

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
      url:"<?=$this->generatepath('delete-award')?>",
      dataType: "json",
      data: {
        id_awards: id_awards,
        delete_award: 'delete'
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