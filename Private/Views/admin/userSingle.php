<?php
$nav = 'user';
$ul = 'user-single';
$users = $params['user'];
$picture = $params['picture'];
$permissions = $params['permissions'];
$titlePage = 'Utilisateur: ' . $users->username . ' | ETA';
?>

<?php ob_start(); ?>
<?php
include("modal/permission.php");
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Profil</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= $this->generatepath('admin') ?>">Accueil</a></li>
            <li class="breadcrumb-item active">Profil de l'utilisateur </li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-3">

          <!-- Profile Image -->
          <div class="card card-primary card-outline">
            <div class="card-body box-profile">
              <div class="text-center">
                <?php if ($picture != null) : ?>
                  <img class="profile-user-img img-fluid img-circle" src="<?= STORAGE ?><?= $picture ?>" alt="User profile picture">
                <?php else : ?>

                  <img class="profile-user-img img-fluid img-circle" src="<?= STORAGE ?>img/about/default-avatar.webp" alt="User profile picture">

                <?php endif; ?>
              </div>

              <h3 class="profile-username text-center"><?= $users->person_name ?></h3>

              <p class="text-muted text-center"><?= $users->username ?></p>
              <p class="text-muted text-center"><?= $users->role ?></p>

              <ul class="list-group list-group-unbordered mb-3">
                <li class="list-group-item">
                  <b>Etat</b> <span class="float-right">
                    <?php if ($users->statut) {
                      echo 'actif';
                    } else {
                      echo 'passif';
                    } ?></span>
                </li>
              </ul>

              <form  method="post" id="form_statut">
              <input type="hidden" name="id_user" value="<?= $users->id_user?>">
                <input type="hidden" name="statut" value="<?php if ($users->statut) {
                      echo '0';
                    } else {
                      echo '1';
                    } ?>">
                <button type="submit" class="btn btn-primary btn-block">
                <?php if ($users->statut) {
                      echo 'bloquer';
                    } else {
                      echo 'debloquer';
                    } ?>
                </button>
              </form>


            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->


        </div>
        <!-- /.col -->
        <div class="col-md-9">
          <div class="card">
            <div class="card-header p-2">
              <ul class="nav nav-pills">
                <li class="nav-item"><a class="nav-link active" href="#timeline" data-toggle="tab">Permission </a></li>
              </ul>
            </div><!-- /.card-header -->
            <div class="card-body">
              <div class="tab-content">

                <div class="active tab-pane" id="timeline">
                  <div class="card">
                    <div class="card-header">
                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_permission">
                        Ajouter un acces a une page
                      </button>
                    </div>
                    <div class="card-body">
                      <table id="example2" class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Page</th>
                            <th>Action(A,M,S)</th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($permissions as $permission) : ?>
                            <tr>
                              <td><?= getTitleForLink($permission->page_name) ?></td>
                           

                              <td><?php if ($permission->can_cud) {
                                    echo 'oui';
                                  } else {
                                    echo 'non';
                                  } ?> </td>
                                   
                              <td class="project-actions text-right">

                              <button class="update_permission btn btn-warning btn-sm" type="button" data-id="<?= $permission->id_permission ?>" data-can_cud="<?= $permission->can_cud ?>">
                                  <i class="fa-pencil">
                                  </i>
                                  modifier
                                </button>
                                <button class="delete_permission btn btn-danger btn-sm" type="button" data-id="<?= $permission->id_permission ?>">
                                  <i class="fas fa-trash">
                                  </i>
                                  Supprimer
                                </button>
                                
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>

                      </table>
                    </div>
                  </div>
                </div>
                <!-- /.tab-pane -->


                <!-- /.tab-pane -->
              </div>
              <!-- /.tab-content -->
            </div><!-- /.card-body -->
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




<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<!-- jquery-validation -->
<script src="<?= SCRIPTS ?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?= SCRIPTS ?>plugins/jquery-validation/additional-methods.min.js"></script>

<script>
  (function() {
    'use strict';
    $('#form_add_permission').validate({
      rules: {
        page_name: {
          required: true,
          remote: {
            url: "<?= $this->generatepath('chek-user-permission') ?>",
            type: "post",
            data: {
              id_user: function() {
                  return $("#user_id").val();
                },
              }
          }
        },
      },
      messages: {
        page_name: {
          required: 'chossisez une page',
          remote: "Cette page est deja permise",
        },
      },
      submitHandler: function(form, e) {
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
                $(".progress-bar").html(percentComplete + '%');
              }
            }, false);
            return xhr;
          },
          type: "POST",
          url: "<?= $this->generatepath('add-user-permission') ?>",
          dataType: "json",
          data: formdata,
          processData: false,
          contentType: false,
          cache: false,
          beforeSend: function() {
            // Show image container
            $("#form_add_permission :input").prop("disabled", true);
            $("#spinnerload").removeClass('d-none');
            $(".progress-bar").width('0%');
          },
          success: function(data) {
            if (data.code == "0") {
             location.reload(true);

            } else {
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
          complete: function(data) {
            // Hide image container
            $("#spinnerload").addClass('d-none');
            $("#form_add_permission :input").prop("disabled", false);

          }
        }).fail(function(jqXHR, textStatus, errorThrown) {
          // Handle errors here
          console.error("AJAX Fail: " + textStatus, errorThrown);
        });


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

  })();
</script>

<script>
    $(document).ready(function() { 
      $('.update_permission').click(function(e){
        e.preventDefault();
    let id_permission = $(this).data('id');
    let can_update = $(this).data('can_update');
    let can_delete = $(this).data('can_delete');

    
     //alert(value_rating); 

    document.getElementById("id_permission").value=id_permission;

   


    if (can_update==1) {
      document.getElementById("v_update").checked=true;
    }
    else{
      document.getElementById("v_update").checked=false;
    }
  

     $('#modal_edit_permission').modal('show');

      });
    });
</script>

<script>
  (function() {
    'use strict';
    $('#form_edit_permission').validate({
      rules: {
        
      },
      messages: {
       
      },
      submitHandler: function(form, e) {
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
                $(".progress-bar").html(percentComplete + '%');
              }
            }, false);
            return xhr;
          },
          type: "POST",
          url: "<?= $this->generatepath('edit-user-permission') ?>",
          dataType: "json",
          data: formdata,
          processData: false,
          contentType: false,
          cache: false,
          beforeSend: function() {
            // Show image container
            $("#form_edit_permission :input").prop("disabled", true);
            $("#spinnerload").removeClass('d-none');
            $(".progress-bar").width('0%');
          },
          success: function(data) {
            if (data.code == "0") {
              location.reload(true);

            } else {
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
          complete: function(data) {
            // Hide image container
            $("#spinnerload").addClass('d-none');
            $("#form_edit_permission :input").prop("disabled", false);

          }
        }).fail(function(jqXHR, textStatus, errorThrown) {
          // Handle errors here
          console.error("AJAX Fail: " + textStatus, errorThrown);
        });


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

  })();
</script>

<script>
    $(document).ready(function() {

        $('.delete_permission').click(function(e) {
            e.preventDefault();
            var id_permission = $(this).data('id');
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
                        url: "<?= $this->generatepath('delete-user-permission') ?>",
                        dataType: "json",
                        data: {
                          id_permission: id_permission
                        },
                        beforeSend: function() {
                            //  $('table').addClass('loading');
                            //     table.processing( true );
                        },
                        success: function(data) {
                                if (data.code == "0") {
                                    location.reload();
                                    //alert(data.msg);
                                } else {
                                    toastr.error(data.msg);
                                }

                            }

                            ,
                        complete: function(data) {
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
    $('#form_statut').validate({
      rules: {
        
      },
      messages: {
       
      },
      submitHandler: function(form, e) {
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
                $(".progress-bar").html(percentComplete + '%');
              }
            }, false);
            return xhr;
          },
          type: "POST",
          url: "<?= $this->generatepath('update-user-statut') ?>",
          dataType: "json",
          data: formdata,
          processData: false,
          contentType: false,
          cache: false,
          beforeSend: function() {
            // Show image container
            $("#form_statut :input").prop("disabled", true);
            $("#spinnerload").removeClass('d-none');
            $(".progress-bar").width('0%');
          },
          success: function(data) {
            if (data.code == "0") {
              location.reload(true);

            } else {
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
          complete: function(data) {
            // Hide image container
            $("#spinnerload").addClass('d-none');
            $("#form_statut :input").prop("disabled", false);

          }
        }).fail(function(jqXHR, textStatus, errorThrown) {
          // Handle errors here
          console.error("AJAX Fail: " + textStatus, errorThrown);
        });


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

  })();
</script>

<?php $scripts = ob_get_clean(); ?>

<?php require('templates/layout.php') ?>