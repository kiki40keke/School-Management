<?php
$nav='academic';
$ul='classroom';
$titlePage='Salle de classe  de ETA';
$allClassroom=$params['allClassroom'];
?>
<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Liste des salles de classes</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Liste des salles de classes</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <br>
                    <?php if($can_cud):?>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_classroom">
                        Ajouter une salle classe
                    </button>
                    <?php endif?>
                </div>
                <!-- /.card-header -->
                <div class="card-body p-0">
                    <table class="table table-striped">
                      <thead>
                          <tr>
                              <th scope="col">#</th>
                              <th scope="col">Nom </th>
                              <th scope="col">Actions </th>
                          </tr>
                      </thead>
                      <tbody>
                        <?php foreach($allClassroom as $classroom): ?> 
                          <tr>
                              <th scope="row"><?= $classroom->id_classroom ?></th>
                              <td><?= $classroom->name_classroom ?></td>
                              <td>
                              <?php if($can_cud):?>
                              <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                  <button type="button" title="Mettre a jour ce classe" class="btn btn-warning updateclassroom" data-id_classroom="<?= $classroom->id_classroom ?>" data-name_classroom="<?= $classroom->name_classroom ?>"><span class="fas fa-pencil-alt"></span></button>
                                  <button type="button" title="Supprimer ce classe" class="btn btn-danger deleteclassroom" data-id="<?= $classroom->id_classroom ?>"><span class="fas fa-trash"></span></button>
                              </div>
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
          <!-- /.col -->

         
        </div>
        <!-- /.row -->

      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php
  include("modal/classroom.php"); 
  ?>

<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<!-- specific page js -->
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

<script>
    (function() {
    'use strict';
    $('#form_add_classroom').validate({
        rules: {
             name_classroom: {
             required: true,
             minlength: 3,
             maxlength: 100,
             remote: {
              url: "<?=$this->generatepath('check-classroom')?>",
              type: "post"
             }
             },
        },
        messages: {
             name_classroom: {
                required: 'Entrer le nom de la salle de classe',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 100 carateres',
               remote:"Ce nom de salle existe déjà",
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
                url:  "<?=$this->generatepath('add-classroom')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container
                    $("#form_add_classroom :input").prop("disabled", true);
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
                     $("#form_add_classroom :input").prop("disabled", false);
    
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
 
 $('.deleteclassroom').click(function(e){
   e.preventDefault();
   var id_classroom = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à cet salle de classe seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:  "<?=$this->generatepath('delete-classroom')?>",
      dataType: "json",
      data: {
        id_classroom: id_classroom,
        delete_classroom: 'delete'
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
    $(document).ready(function() { 
      $('.updateclassroom').click(function(e){
        e.preventDefault();
    var id_classroom = $(this).data('id_classroom');
    var name_classroom = $(this).data('name_classroom');
    

     var hiddenid_classroom = document.getElementById("id_classroom");

    // Modifier la valeur du champ
    hiddenid_classroom.value = id_classroom;

    var hiddenv_name_classroom = document.getElementById("v_name_classroom");

    // Modifier la valeur du champ
    hiddenv_name_classroom.value = name_classroom;

     var hiddenname_classrooms = document.getElementById("name_classrooms");

    // Modifier la valeur du champ
    hiddenname_classrooms.value = name_classroom;

     $('#modal_edit_classroom').modal('show');

      });
    });
</script>

<script>
    (function() {
    'use strict';
    $('#form_edit_classroom').validate({
        rules: {
             name_classroom: {
             required: true,
             minlength: 3,
             maxlength: 100,
             remote: {
              url:"<?=$this->generatepath('check-classroom')?>",
              type: "post",
              data: {
                v_name_classroom: function() {
                  return $("#v_name_classroom").val();
                },
              }
             }
             },
        },
        messages: {
             name_classroom: {
                required: 'Entrer le nom de la salle de classe',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 100 carateres',
               remote:"Ce nom de salle existe déjà",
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
                url:"<?=$this->generatepath('update-classroom')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container
                    $("#form_edit_classroom :input").prop("disabled", true);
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
                     $("#form_add_classroom :input").prop("disabled", false);
    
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