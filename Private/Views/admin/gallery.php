<?php
$nav = 'about';
$ul = 'gallery';
$titlePage = 'Gallerie  -ETA';
$allpicture = $params['allpicture'];
?>

<?php ob_start(); ?>
<!-- Ekko Lightbox -->
<link rel="stylesheet" href="<?= SCRIPTS ?>plugins/ekko-lightbox/ekko-lightbox.css">



<?php $stylesheets = ob_get_clean(); ?>

<?php ob_start(); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Gallerie</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= $this->generatepath('admin') ?>">Accueil</a></li>
            <li class="breadcrumb-item active">Gallerie</li>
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
          <div class="card card-primary">
            <div class="card-header">
              <?php if ($can_cud) : ?>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_gallery" data-backdrop="static" data-keyboard="false"><i class="fas fa-plus"></i> Ajouter une image</button>
              <?php endif ?>
            </div>
            <div class="card-body">
              <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <?php foreach ($allpicture as $gallery) : ?>
                  <div class="col">
                    <div class="card shadow-sm">
                      <img src="<?= SCRIPTS ?>storage/<?= $gallery->picture_galery ?>" width="100%" height="225" class="bd-placeholder-img card-img-top" alt="<?= $gallery->title_picture_galery ?>" />
                      <div class="card-body">
                        <p class="card-text"><?= $gallery->title_picture_galery ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                          <div class="btn-group">
                            <a href="<?= SCRIPTS ?>storage/<?= $gallery->picture_galery ?>" data-toggle="lightbox" data-title="<?= $gallery->title_picture_galery ?>" data-gallery="gallery" class="btn btn-sm btn-outline-success"><i class="fa fa-search"></i></a>
                            <?php if($can_cud):?>
                            <button type="button" data-id="<?= $gallery->id_picture_galery ?>" data-title="<?= $gallery->title_picture_galery ?>" class="btn btn-sm btn-outline-warning update"><span class="fas fa-pencil-alt"></span></button>
                              <?php endif?>
                          </div>
                          <?php if($can_cud):?>
                          <button type="button" data-id="<?= $gallery->id_picture_galery ?>" data-link="<?= $gallery->picture_galery ?>" class="btn btn-sm btn-outline-danger delete"><span class="fas fa-trash"></span></button>
                        <?php endif?>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>


              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>

<?php
include("modal/modalgallery.php");
?>

<!-- /.content-wrapper -->
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<!-- jquery-validation -->
<script src="<?= SCRIPTS ?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?= SCRIPTS ?>plugins/jquery-validation/additional-methods.min.js"></script>

<!-- Ekko Lightbox -->
<script src="<?= SCRIPTS ?>plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
<!-- Page specific script -->
<script>
  $(function() {
    $(document).on('click', '[data-toggle="lightbox"]', function(event) {
      event.preventDefault();
      $(this).ekkoLightbox({
        alwaysShowClose: true
      });
    });
  })
</script>






<script>
  const fileInput = document.getElementById('picture_galery');
  const previewImage = document.getElementById('previewImage');

  fileInput.addEventListener('change', function() {
    const file = fileInput.files[0];
    const reader = new FileReader();

    reader.addEventListener('load', function() {
      previewImage.src = reader.result;
      previewImage.style.display = 'block';
    });

    reader.readAsDataURL(file);

    // Update label with selected filename
    const fileName = fileInput.files[0].name;
    const label = fileInput.nextElementSibling;
    label.innerHTML = fileName;
  });
</script>

<script>
  (function() {
    'use strict';

    $.validator.addMethod("validImage", function(value, element) {
      // Récupérer l'extension de fichier à partir du nom de fichier
      var extension = value.split('.').pop().toLowerCase();

      // Vérifier si l'extension est autorisée (png, jpeg, webp, gif, jpg)
      return ["png", "jpeg", "webp", "gif", "jpg"].indexOf(extension) !== -1;
    }, "Veuillez télécharger une image valide (png, jpeg, webp, gif, jpg).");

    $('#form_add_gallery').validate({
      rules: {
        title_picture_galery: {
          required: true,
          minlength: 10,
          maxlength: 100,
        },

        picture_galery: {
          required: true,
          extension: "png|jpeg|webp|gif|jpg",
          validImage: true,
        },



      },
      messages: {
        title_picture_galery: {
          required: 'Entrer le titre de l\'image ',
          minlength: 'Veuillez saisir au moins 10 caractères',
          maxlength: 'Veuillez ne pas saisir plus de 100 caractères.',
        },
        picture_galery: {
          required: 'telecharger l\'image',
          extension: "Veuillez télécharger une image avec une extension de fichier valide (png, jpeg, webp, gif, jpg).",
          validImage: "Veuillez télécharger une image valide (png, jpeg, webp, gif, jpg)",
        },
      },
      submitHandler: function(form, e) {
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
                $(".progress-bar").html(percentComplete + '%');
              }
            }, false);
            return xhr;
          },
          type: "POST",
          url: "<?= $this->generatepath('add-galery') ?>",
          dataType: "json",
          enctype: "multipart/form-data",
          data: formdata,
          processData: false,
          contentType: false,
          cache: false,
          beforeSend: function() {
            // Show image container

            $("#form_add_gallery :input").prop("disabled", true);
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
            $("#form_add_gallery :input").prop("disabled", false);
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

    $('#form_edit_gallery').validate({
      rules: {
        title_picture_galery: {
          required: true,
          minlength: 10,
          maxlength: 100,
        },
      },
      messages: {
        title_picture_galery: {
          required: 'Entrer le titre de l\'image ',
          minlength: 'Veuillez saisir au moins 10 caractères',
          maxlength: 'Veuillez ne pas saisir plus de 100 caractères.',
        },
      },
      submitHandler: function(form, e) {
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
                $(".progress-bar").html(percentComplete + '%');
              }
            }, false);
            return xhr;
          },
          type: "POST",
          url: "<?= $this->generatepath('update-galery') ?>",
          dataType: "json",
          data: formdata,
          processData: false,
          contentType: false,
          cache: false,
          beforeSend: function() {
            // Show image container

            $("#form_edit_gallery :input").prop("disabled", true);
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
            $("#form_edit_gallery :input").prop("disabled", false);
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



    $('.delete').click(function(e) {
      e.preventDefault();
      var id_picture_galery = $(this).data('id');
      var picture_galery = $(this).data('link');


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
            url: "<?= $this->generatepath('delete-galery') ?>",
            dataType: "json",
            data: {
              id_picture_galery: id_picture_galery,
              picture_galery: picture_galery,
              deletepicture: 'delete'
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
  $(document).ready(function() {
    $('.update').click(function(e) {
      e.preventDefault();
      var id_picture_galery = $(this).data('id');
      var title_picture_galery = $(this).data('title');


      // alert(id); 

      var hiddenid_picture_galery = document.getElementById("id_picture_galery");

      // Modifier la valeur du champ
      hiddenid_picture_galery.value = id_picture_galery;

      var hiddentitle_picture_galery = document.getElementById("title_picture_galerys");

      // Modifier la valeur du champ
      hiddentitle_picture_galery.value = title_picture_galery;

      $('#modal_edit_gallery').modal('show');
    });
  });
</script>


<?php $scripts = ob_get_clean(); ?>

<?php require('templates/layout.php') ?>