<?php
$nav='programme';
$ul='programme';

$program=$params['program'];
$session=$params['session'];
$allsession=$params['allsession'];
$alltypeprogram=$params['alltypeprogram'];
$alltimeprogram=$params['alltimeprogram'];
$allcourse=$params['allcourse'];
$allcourseprogram=$params['allcourseprogram'];
$numbercourse=$params['numbercourse'];

$titlePage='Programme: '.$program->name_program.' -ETA';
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
            <h1>Formation</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Formation</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="card card-solid">
        <div class="card-body">
          <div class="row">
            <div class="col-12 col-sm-6">
              <h3 class="d-inline-block d-sm-none"></h3>
              <div class="col-12">
                <img src="<?=SCRIPTS?>storage/<?= $program->picture_program ?>" class="product-image" alt="Product Image">
              </div>
              
            </div>
            <div class="col-12 col-sm-6">
              <h3 class="my-3"><?= $program->name_program ?> <small>(<?= $program->id_program ?>)</small></h3>
              <?php if($program->file_program!=null):?>
                <a href="<?=SCRIPTS?>storage/<?= $program->file_program ?>" target="_blank" rel="noopener noreferrer">Voir Brochure</a>
              <?php endif?>

              <hr>
              <h4 class="mt-3">Domaine : <small><?= $program->title_program_type ?></small></h4>


              <h4 class="mt-3">Durée : <small><?= $program->range_program_duration?> mois</small></h4>
              <h4 class="mt-3">Session : <small><?=$session?> </small></h4>
              <h4 class="mt-3">Cours : <small> <?=$numbercourse?> </small></h4>


              <?php if($can_cud):?>

              <div class="mt-4">
                <button class="btn btn-warning btn-flat" data-toggle="modal" data-target="#modal_update_program">
                  <i class="fas fa-pencil-alt fa-lg mr-2"></i>
                  Modifier cette Formation
                </button>

                <button class="deleteprogram btn btn-danger  btn-flat" type="button" data-id="<?= $program->id_program ?>">
                  <i class="fas fa-trash fa-lg mr-2"></i>
                  Supprimer cette Formation
                </button>

                
              </div>
         


              <div class="mt-4">
                
                <button class="insert btn btn-success btn-flat" type="button" data-id="<?= $program->id_program ?>">
                  <i class="fas fa-plus fa-lg mr-2"></i>
                Ajouter une session <?=$session +1 ?>
                </button>

                <button class="deletesession btn btn-danger  btn-flat" type="button" data-id="<?= $program->id_program ?>">
                  <i class="fas fa-trash fa-lg mr-2"></i>
                  Supprimer la  session <?=$session?>
                </button>
              </div>
              <?php endif?>


            </div>
          </div>
          <div class="row mt-4">
            <nav class="w-100">
              <div class="nav nav-tabs" id="product-tab" role="tablist">
              <a class="nav-item nav-link active" id="product-pres-tab" data-toggle="tab" href="#product-pres" role="tab" aria-controls="product-pres" aria-selected="true">Presentation</a>
                <a class="nav-item nav-link" id="product-desc-tab" data-toggle="tab" href="#product-desc" role="tab" aria-controls="product-desc" aria-selected="false">Description</a>
                <a class="nav-item nav-link" id="product-comments-tab" data-toggle="tab" href="#product-comments" role="tab" aria-controls="product-comments" aria-selected="false">Grille de cours</a>
                <a class="nav-item nav-link" id="product-rating-tab" data-toggle="tab" href="#product-rating" role="tab" aria-controls="product-rating" aria-selected="false">Vos Cours</a>
              </div>
            </nav>
            <div class="tab-content p-3" id="nav-tabContent">
                <div class="tab-pane fade show active" id="product-pres" role="tabpanel" aria-labelledby="product-pres-tab">
                  
                  <?= $program->profile_program?>
                  </div>

                  <div class="tab-pane fade" id="product-desc" role="tabpanel" aria-labelledby="product-desc-tab">
                    <?= $program->description_program ?>
                </div>
                
                <div class="tab-pane fade" id="product-comments" role="tabpanel" aria-labelledby="product-comments-tab">
                <?= $program->course_grid_program ?>
                </div>
                
                <div class="tab-pane fade" id="product-rating" role="tabpanel" aria-labelledby="product-rating-tab"> 
                <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
              <?php if($can_cud):?>
              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_affiliate_course">
              <i class="fas fa-plus fa-lg mr-2"></i>
                  Affilier cours
                </button>
                <?php endif?>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                  <tr>
                    <th scope="col">Cours</th>
                    <th scope="col">Session</th>
                    <th scope="col">Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php foreach($allcourseprogram as $courseprogram): ?>
                          <tr>
                            <th scope="row"><?= $courseprogram->name_course ?></th>
                            <td><?= $courseprogram->number_session_program ?></td>
                            <td>
                            <?php if($can_cud):?>
                              <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                  <button type="button" title="Desaffilier ce cours" data-id="<?= $courseprogram->id_course_program ?>" class="deaffiliate btn btn-danger"><span class="fas fa-trash"></span></button>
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
            </div>
          </div>
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php
include("modal/updateprogram.php"); 
?>

<?php $content = ob_get_clean(); ?>

  <?php ob_start(); ?>

  <!-- Summernote -->
<script src="<?=SCRIPTS?>plugins/summernote/summernote-bs4.min.js"></script>
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

<script>
  $(function () {
    // Summernote
    $('#profile_program').summernote({
        height: 250,
      });
      $('#description_program').summernote({
        height: 250,
      });
      $('#course_grid_program').summernote({
        height: 250,
      });
  })
</script>

<script>
  
    (function() {
    'use strict';


    $('#form_update_program').validate({
       
        rules: {
          name_program: {
             required: true,
             minlength: 3,
             maxlength: 100,
             remote: {
              url:"<?=$this->generatepath('check-program')?>",
              type: "post",
              data: {
                v_name_program: function() {
                  return $("#vname_program").val();
                },
              }
             }
             },
             id_program_duration:{
              required: true,
             },
             id_program_type:{
              required: true,
             },
             picture_program:{
              extension: "png|jpeg|webp|gif|jpg",
             },
             profile_program:{
              required: true,
              minlength: 10,
             },
             description_program:{
              required: true,
              minlength: 10,
             },
             course_grid_program:{
              required: true,
              minlength: 10,
             },
             seo_program:{
              required: true,
              minlength: 10,
             maxlength: 150,
             },

        },
        messages: {
          name_program: {
                required: 'Titre  formation requis',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 100 carateres',
               remote:"Ce nom  existe déjà",
             },

              id_program_duration:{
              required: "durer requis",
             },
             id_program_type:{
              required: "type requis",
             },
             picture_program:{
              extension: "fichier autoriser(png,jpeg,webp,gif,jpg)"
             },
             profile_program:{
              required: "une prensentation du formation est requise",
              minlength: 'minimum 10 caracteres',
             },
             description_program:{
              required: "une description du formation est requise",
              minlength: 'minimum 10 caracteres',
             },
             course_grid_program:{
              required: "une grille de cours du formation est requise",
              minlength: 'minimum 10 caracteres',
             },
             seo_program:{
              required: "le referencement du formation est requise",
              minlength: 'minimum 10 caracteres',
              maxlength: 'maximum 150 carateres',
             },
             
          },
        submitHandler: function (form,e) {
         e.preventDefault();

          //alert( "Form successful submitted!" );
         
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
                url:"<?=$this->generatepath('update-program')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_program :input").prop("disabled", true);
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
                     $("#form_update_program :input").prop("disabled", false);
    
            } 
            }).fail(function(jqXHR, textStatus, errorThrown) {
    // Handle errors here
    console.error("AJAX Fail: " + textStatus, errorThrown);
  });
            
            
        },
        ignore: ':hidden:not(.summernote),.note-editable.card-block',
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
 


 $('.deleteprogram').click(function(e){
   e.preventDefault();
   var id_program = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à ce programme seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:  "<?=$this->generatepath('delete-program')?>",
      dataType: "json",
      data: {
        id_program: id_program,
        deleteprogram: 'delete'
      },
       beforeSend: function()
            {
              //  $('table').addClass('loading');
              //     table.processing( true );
            },
       success : function(data){
           if (data.code == "0"){
              //location.reload();
              //alert(data.msg);
              window.location.href = "<?=$this->generatepath('admin-program')?>";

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
   $(document).ready(function() {
 

 $('.insert').click(function(e){
   e.preventDefault();
   var id_program = $(this).data('id');
 //alert(id); 

 //cm

  Swal.fire({
  title: 'Voulez vous vraiment ajouter une session ?',
  text: "Cette Action est Irreversible!",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, ajouter-la!'
  }).then((result) => {
  if (result.isConfirmed) {
  //  var table = $('#listedesproduits').DataTable();
   $.ajax({
       type: "POST",
       url: "<?=$this->generatepath('insert-program-session')?>",
       data: {id_program:id_program,insertsession:"insertsession"},
      dataType: 'json',
       beforeSend: function()
            {
              //  $('table').addClass('loading');
              //     table.processing( true );
            },
       success : function(data){
           if (data.code == "0"){
            location.reload();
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
   $(document).ready(function() {
 


 $('.deletesession').click(function(e){
   e.preventDefault();
   var id_program = $(this).data('id');
 //alert(id); 

 //cm

  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est irreversible!!! Si vous supprimez cette derniere session tous ce qui depend de lui s'effaceront aussi",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-la !'
  }).then((result) => {
  if (result.isConfirmed) {
  //  var table = $('#listedesproduits').DataTable();
   $.ajax({
    type: "POST",
      url:  "<?=$this->generatepath('delete-program-session')?>",
      dataType: "json",
      data: {
        id_program: id_program,
        deletesession: 'delete'
      },
       beforeSend: function()
            {
              //  $('table').addClass('loading');
         //     table.processing( true );
            },
       success : function(data){
           if (data.code == "0"){
            location.reload();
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
    $('#form_affiliate_course').validate({
        rules: {
          id_course: {
             required: true,
             remote: {
                url:"<?=$this->generatepath('check-course-affiliate')?>",
              type: "post",
              data: {
                id_session_program: function() {
                  return $("#id_session_program").val();
                },
              }
             }
             },
          id_session_program:{
            required: true,
          }
        },
        messages: {
          id_course: {
                required: 'Chosissez un cours',
               remote:"Ce cours existe déjà dans cette formation",
             },
          id_session_program:{
            required: "Selectionner une session",
          }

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
                url:"<?=$this->generatepath('insert-course-affiliate')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_affiliate_course :input").prop("disabled", true);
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
                     $("#form_affiliate_course :input").prop("disabled", false);
    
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
 


 $('.deaffiliate').click(function(e){
   e.preventDefault();
   var id_course_program = $(this).data('id');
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
      url:"<?=$this->generatepath('delete-course-affiliate')?>",
      dataType: "json",
      data: {
        id_course_program: id_course_program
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
