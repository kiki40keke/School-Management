<?php
$nav='programme';
$ul='course';
$titlePage='Liste cours  de ETA';
$allcourse=$params['allcourse'];
?>

<?php ob_start();
  include("includes/css/datatable.php");
?>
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
            <h1>Liste cours</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Liste cours</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            

            <div class="card">
              <div class="card-header">
              <?php if($can_cud):?>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_insert_course">
                  Ajouter un cours
                </button>
                <?php endif?>

              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example2" class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Cours</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($allcourse as $course): ?>
                          <tr>
                            <th scope="row"><?= $course->id_course ?></th>
                            <td><?= $course->name_course ?></td>
                            <td>
                            <?php if($can_cud):?>
                              <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                <button type="button" title="Mettre a jour ce cours" class="btn btn-warning updatecourse" data-id_course="<?= $course->id_course ?>" data-name_course="<?= $course->name_course ?>"><span class="fas fa-pencil-alt"></span></button>
                                  <button type="button" title="Supprimer ce cours" data-id="<?= $course->id_course ?>" class="deletecourse btn btn-danger"><span class="fas fa-trash"></span></button>
                              </div>
                              <?php endif;?>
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
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

<?php
include("modal/course.php"); 
?>

<?php $content = ob_get_clean(); ?>
  
  <?php ob_start();
  include("includes/js/datatable.php");
   ?>

<!-- Summernote -->
<script src="<?=SCRIPTS?>plugins/summernote/summernote-bs4.min.js"></script>
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>
<!-- Page specific script -->

<script>
    (function() {
    'use strict';
    $('#form_insert_course').validate({
        rules: {
          name_course: {
             required: true,
             minlength: 3,
             maxlength: 150,
             remote: {
                url: "<?=$this->generatepath('check-course')?>",
              type: "post",
             }
             },
             
        },
        messages: {
          name_course: {
                required: 'Entrer le nom du cours',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 150 caracteres',
               remote:"Ce cours existe déjà dans cette formation",
             },

          },
        submitHandler: function (form,e) {
         e.preventDefault();

         //alert( "Form successful submitted!" );
         
                // Get form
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
                url:"<?=$this->generatepath('insert-course')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_insert_course :input").prop("disabled", true);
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
                     $("#form_insert_course :input").prop("disabled", false);
    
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
      $('.updatecourse').click(function(e){
        e.preventDefault();
    var id_course = $(this).data('id_course');
    var name_course = $(this).data('name_course');
    

     var hiddenid_course = document.getElementById("id_course");

    // Modifier la valeur du champ
    hiddenid_course.value = id_course;

    var hiddenv_name_course = document.getElementById("v_name_course");

    // Modifier la valeur du champ
    hiddenv_name_course.value = name_course;

     var hiddenname_courses = document.getElementById("name_courses");

    // Modifier la valeur du champ
    hiddenname_courses.value = name_course;

     $('#modal_edit_course').modal('show');

      });
    });
</script>

<script>
    (function() {
    'use strict';
    $('#form_edit_course').validate({
        rules: {
          name_course: {
             required: true,
             minlength: 3,
             maxlength: 150,
             remote: {
                url: "<?=$this->generatepath('check-course')?>",
              type: "post",
              data: {
                v_name_course: function() {
                  return $("#v_name_course").val();
                },
              }
             }
             },

        },
        messages: {
          name_course: {
                required: 'Entrer le nom du cours',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 150 caracteres',
               remote:"Ce cours existe déjà",
             },

          },
        submitHandler: function (form,e) {
         e.preventDefault();

         //alert( "Form successful submitted!" );
         
                // Get form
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
                url:  "<?=$this->generatepath('update-course')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_edit_course :input").prop("disabled", true);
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
                     $("#form_edit_course :input").prop("disabled", false);
    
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

 $('.deletecourse').click(function(e){
   e.preventDefault();
   var id_course = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à ce cours seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-course')?>",
      dataType: "json",
      data: {
        id_course: id_course,
        delete_course: 'delete'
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