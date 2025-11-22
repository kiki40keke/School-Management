<?php
$nav='programme';
$ul='programme';
$titlePage='Liste Programme  de ETA';
$allprogram=$params['allprogram']??'';
$alltypeprogram=$params['alltypeprogram'];
$alltimeprogram=$params['alltimeprogram'];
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
            <h1>Liste Programme </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Liste Programme</li>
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
              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_insert_program">
                  Ajouter une programme
                </button>
                <?php endif?>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example2" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Titre</th>
                    <th scope="col">Domaine</th>
                    <th scope="col">Durer</th>
                    <th scope="col">Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php foreach($allprogram as $program): ?> 
                    <tr>
                      <th scope="row"><?= $program->id_program ?></th>
                      <td><?= $program->name_program ?></td>
                      <td><?= $program->title_program_type ?></td>
                      <td><?= $program->range_program_duration ?> mois</td>

                      <td class="project-actions text-right">

                          <a class="btn btn-info btn-sm" href="<?=$this->generatepath('admin-program-single',['id_program'=>$program->id_program])?>">
                          <i class="fa fa-search"></i>Voir plus
                          </a>
                          <?php if($can_cud):?>
                            <button class="deleteprogram btn btn-danger btn-sm" type="button" data-id="<?= $program->id_program ?>">
                                <i class="fas fa-trash">
                                </i>
                                Supprimer
                            </button>
                            <?php endif?>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
               
                  <tfoot>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Titre</th>
                    <th scope="col">Domaine</th>
                    <th scope="col">Durer</th>
                    <th scope="col">Action</th>
                  </tr>
                  </tfoot>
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
include("modal/modalprogram.php"); 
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


    $('#form_insert_program').validate({
       
        rules: {
          name_program: {
             required: true,
             minlength: 3,
             maxlength: 100,
             remote: {
              url:  "<?=$this->generatepath('check-program')?>",
              type: "post"
             }
             },
             id_program_duration:{
              required: true,
             },
             id_program_type:{
              required: true,
             },
             picture_program:{
              required: true,
              extension: "png|jpeg|webp|gif|jpg",
             },
             file_program:{
              required: true,
              extension: "pdf",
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
                required: 'Titre  programme requis',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 100 carateres',
               remote:"Ce nom de programme existe déjà",
             },

              id_program_duration:{
              required: "durer requis",
             },
             id_program_type:{
              required: "type requis",
             },
             picture_program:{
              required: " image requis",
              extension: "fichier autoriser(png,jpeg,webp,gif,jpg)"
             },
             file_program:{
              required: " Brochure requise",
              extension: "fichier autoriser(PDF)"
             },
             profile_program:{
              required: "une présentation du formation est requise",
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
              required: "le référencement  du formation est requise",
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
                url:"<?=$this->generatepath('insert-program')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_insert_program :input").prop("disabled", true);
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
                     $("#form_insert_program :input").prop("disabled", false);
    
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
      url:"<?=$this->generatepath('delete-program')?>",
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
