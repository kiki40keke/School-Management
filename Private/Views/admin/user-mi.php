<?php
$nav='user';
$ul='preuser';
$titlePage='Liste des Pre-utlisalteur  de ETA';
$allrole=$params['allrole']??'';
$registers=$params['registers'];
?>
<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Liste des Pre-utlisalteurs</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
                <li class="breadcrumb-item active">Pre-utlisalteurs</li>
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
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_register">
                        Ajouter un utilisateur
                    </button>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table class="table table-striped table-responsive">
                      <thead>
                          <tr>
                              <th scope="col">Nom complet</th>
                              <th scope="col">Email</th>
                              <th scope="col">Role</th>
                              <th scope="col">Actions </th>
                          </tr>
                      </thead>
                      <tbody>
                        
                      <?php foreach($registers as $register): ?> 
                          <tr>
                              <th scope="row"><?= $register->person_name?></th>
                              <td><?= $register->email_person ?></td>
                              <td><?= $register->role ?></td>
                              <td>
                              <?php if($can_cud):?>
                              <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                  <button type="button" title="Supprimer ce classe" class="btn btn-danger deleteclassroom" data-id="<?= $register->id_user ?>"><span class="fas fa-trash"></span></button>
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
  include("modal/user-mi.php"); 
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
    $('#form_add_register').validate({
        rules: {
          id_role: {
             required: true,
             },
             email_person: {
             required: true,
             remote: {
              url: "<?=$this->generatepath('check-register')?>",
              type: "post"
             }
             },
        },
        messages: {
          id_role: {
                required: 'chossisez un role',
             },
          email_person: {
                required: 'chossisez une personne',
               remote:"Cette personne est déjà enregister",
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
                url:  "<?=$this->generatepath('add-register')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container
                    $("#form_add_register :input").prop("disabled", true);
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
                     $("#form_add_register :input").prop("disabled", false);
    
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
  function getPerson(val) {
    if(val !='' && val!='E'){
      $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('get-info')?>",
      data:'id_role='+val,
      success: function(data){
        $("#email_person").html(data);
      }
      });
    }
    else{
      var email_person = document.getElementById("email_person");
      email_person.innerHTML = '<option  value="">-- Sélectionner --</option>';
    }             
	}
</script>

<script>
   $(document).ready(function() {
 
 $('.deleteclassroom').click(function(e){
   e.preventDefault();
   var id_user = $(this).data('id');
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
      url:  "<?=$this->generatepath('delete-register')?>",
      dataType: "json",
      data: {
        id_user: id_user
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