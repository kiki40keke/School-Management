<?php
$nav = 'about';
$ul = 'testiomial';
$titlePage = 'Témoignages des étudiant(e)s  -ETA';
$alltestimonials = $params['alltestimonials'];
?>
<?php ob_start(); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Témoignages</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= $this->generatepath('admin') ?>">Accueil</a></li>
            <li class="breadcrumb-item active">Témoignages</li>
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

          <div class="card">
            <div class="card-header">
              <?php if ($can_cud) : ?>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_insert_testimonial" data-backdrop="static" data-keyboard="false"><i class="fas fa-plus"></i> Ajouter Témoignage</button>
              <?php endif ?>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example2" class="table table-bordered table-hover table-responsive">
                <thead>
                  <tr>
                    <th>Etudiant</th>
                    <th>Profession</th>
                    <th>Photo</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($alltestimonials as $testimonial) : ?>
                    <tr>
                      <th scope="row"><?= $testimonial->name_testimonial ?></th>
                      <td><?= $testimonial->profession_testimonial ?></td>
                      <td>
                        <img class="direct-chat-img" src="<?= SCRIPTS ?>storage/<?= $testimonial->image_testimonial ?>" alt="<?= $testimonial->name_testimonial ?>">
                      </td>
                      <td>
                        <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                          <button class="btn btn-primary btn-sm view" type="button" data-title="<?= $testimonial->name_testimonial ?>" data-description="<?= $testimonial->description_testimonial ?>">
                            <i class="fas fa-folder">
                            </i>
                            Témoignage
                          </button>
                          <?php if ($can_cud) : ?>
                            <button class="btn btn-info btn-sm edittesti" data-id="<?= $testimonial->id_testimonial  ?>" data-profession="<?= $testimonial->profession_testimonial ?>" data-name="<?= $testimonial->name_testimonial ?>" data-description="<?= $testimonial->description_testimonial ?>" data-picture="<?= $testimonial->image_testimonial ?>" type="button">
                              <i class="fas fa-pencil-alt">
                              </i>
                              Editer
                            </button>
                            <button class="btn btn-danger btn-sm deletetesti" data-id="<?= $testimonial->id_testimonial  ?>" data-picture="<?= $testimonial->image_testimonial ?>" type="button">
                              <i class="fas fa-trash">
                              </i>
                              Supprimer
                            </button>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>

              </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer">
              <?php if ($can_cud) : ?>
                <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#modal_insert_testimonial" data-backdrop="static" data-keyboard="false"><i class="fas fa-plus"></i> Ajouter Témoignage</button>
              <?php endif ?>
            </div>
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col-md-6 -->

        <!-- /.col-md-6 -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php
include("modal/modaltestimonial.php");
?>

<!-- /.modal -->
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>

<!-- Summernote -->
<script src="<?= SCRIPTS ?>plugins/summernote/summernote-bs4.min.js"></script>
<!-- jquery-validation -->
<script src="<?= SCRIPTS ?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?= SCRIPTS ?>plugins/jquery-validation/additional-methods.min.js"></script>
<!-- Page specific script -->
<script>
  const fileInput = document.getElementById('image_testimonial');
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

    $.validator.addMethod("onlyLetters", function(value, element) {
      // Expression régulière pour vérifier si la valeur ne contient que des lettres, des accents et des tirets
      var pattern = /^[a-zA-ZÀ-ÿ'-\s]+$/;

      // Vérifier si la valeur correspond au motif
      return pattern.test(value);
    }, "Le nom ne doit contenir que des lettres, des accents et des tirets.");

    $.validator.addMethod("validImage", function(value, element) {
      // Vérifier si le champ est vide
      if (element.files.length === 0) {
        return true; // Retourner true pour indiquer que le champ est valide
      }

      // Récupérer l'extension de fichier à partir du nom de fichier
      var extension = value.split('.').pop().toLowerCase();

      // Vérifier si l'extension est autorisée (png, jpeg, webp, gif, jpg)
      return ["png", "jpeg", "webp", "gif", "jpg"].indexOf(extension) !== -1;
    }, "Veuillez télécharger une image valide (png, jpeg, webp, gif, jpg).");

    $('#form_insert_testimonial').validate({
      rules: {
        name_testimonial: {
          required: true,
          minlength: 3,
          maxlength: 80,
          onlyLetters: true,
          remote: {
            url: "<?= $this->generatepath('check-testimonial') ?>",
            type: "post"
          }
        },
        profession_testimonial: {
          required: true,
          minlength: 3,
          maxlength: 50,
          onlyLetters: true,
        },
        description_testimonial: {
          required: true,
          minlength: 10,
          maxlength: 1000,
        },

        image_testimonial: {
          required: true,
          extension: "png|jpeg|webp|gif|jpg",
          validImage: true,
        },



      },
      messages: {
        name_testimonial: {
          required: 'Entrer le nom de l\' etudiant',
          minlength: 'Veuillez saisir au moins 3 caractères',
          maxlength: 'Veuillez ne pas saisir plus de 80 caractères.',
          onlyLetters: "Le nom complet ne doit contenir que des lettres, des accents et des tirets.",
          remote: "Ce nom d\'etudiant  existe déjà dans un témoignage",
        },
        profession_testimonial: {
          required: 'Entrer la profession de l\' etudiant',
          minlength: 'Veuillez saisir au moins 3 caractères',
          maxlength: 'Veuillez ne pas saisir plus de 80 caractères.',
          onlyLetters: "La profession ne doit contenir que des lettres, des accents et des tirets.",
        },
        description_testimonial: {
          required: 'Entrer le témoignage de l\' etudiant',
          minlength: 'Veuillez saisir au moins 10 caractères',
          maxlength: 'Veuillez ne pas saisir plus de 300 caractères.',
        },
        image_testimonial: {
          required: 'telecharger la photo de l\' etudiant',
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
          url: "<?= $this->generatepath('add-testimonial') ?>",
          dataType: "json",
          enctype: "multipart/form-data",
          data: formdata,
          processData: false,
          contentType: false,
          cache: false,
          beforeSend: function() {
            // Show image container

            $("#form_insert_testimonial :input").prop("disabled", true);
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
            $("#form_insert_testimonial :input").prop("disabled", false);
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

    $('#form_edit_testimonial').validate({
      rules: {
        name_testimonial: {
          required: true,
          minlength: 3,
          maxlength: 80,
          onlyLetters: true,
          remote: {
            url: "<?= $this->generatepath('check-testimonial') ?>",
            type: "post",
            data: {
              v_name_testimonial: function() {
                return $("#v_name_testimonial").val();
              },
            }
          }
        },
        profession_testimonial: {
          required: true,
          minlength: 3,
          maxlength: 50,
          onlyLetters: true,
        },
        description_testimonial: {
          required: true,
          minlength: 10,
          maxlength: 1000,
        },

        image_testimonial: {
          extension: "png|jpeg|webp|gif|jpg",
          validImage: true,
        },



      },
      messages: {
        name_testimonial: {
          required: 'Entrer le nom de l\' etudiant',
          minlength: 'Veuillez saisir au moins 3 caractères',
          maxlength: 'Veuillez ne pas saisir plus de 80 caractères.',
          onlyLetters: "Le nom complet ne doit contenir que des lettres, des accents et des tirets.",
          remote: "Ce nom d\'etudiant  existe déjà dans un témoignage",
        },
        profession_testimonial: {
          required: 'Entrer la profession de l\' etudiant',
          minlength: 'Veuillez saisir au moins 3 caractères',
          maxlength: 'Veuillez ne pas saisir plus de 80 caractères.',
          onlyLetters: "La profession ne doit contenir que des lettres, des accents et des tirets.",
        },
        description_testimonial: {
          required: 'Entrer le témoignage de l\' etudiant',
          minlength: 'Veuillez saisir au moins 10 caractères',
          maxlength: 'Veuillez ne pas saisir plus de 300 caractères.',
        },
        image_testimonial: {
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
          url: "<?= $this->generatepath('update-testimonial') ?>",
          dataType: "json",
          enctype: "multipart/form-data",
          data: formdata,
          processData: false,
          contentType: false,
          cache: false,
          beforeSend: function() {
            // Show image container

            $("#form_edit_testimonial :input").prop("disabled", true);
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
            $("#form_edit_testimonial :input").prop("disabled", false);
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
    $('.view').click(function(e) {
      e.preventDefault();
      var name_testimonial = $(this).data('title');
      var description_testimonial = $(this).data('description');

      // alert(id); 
      $("#title_testi").html(name_testimonial);
      $("#descript_testi").html(description_testimonial);

      $('#modal_view_testimonial').modal('show');
    });
  });
</script>

<script>
  $(document).ready(function() {
    $('.edittesti').click(function(e) {
      e.preventDefault();
      var id_testimonial = $(this).data('id');
      var profession_testimonial = $(this).data('profession');
      var name_testimonial = $(this).data('name');
      var description_testimonial = $(this).data('description');
      var image_testimonial = $(this).data('picture');


      // alert(id); 

      var hiddenname_testimonial = document.getElementById("name_testimonials");
      hiddenname_testimonial.value = name_testimonial;

      var hiddenv_name_testimonial = document.getElementById("v_name_testimonial");
      hiddenv_name_testimonial.value = name_testimonial;

      var hiddenprofession_testimonial = document.getElementById("profession_testimonials");
      hiddenprofession_testimonial.value = profession_testimonial;

      var hiddendescription_testimonial = document.getElementById("description_testimonials");
      hiddendescription_testimonial.value = description_testimonial;

      var hiddenid_testimonial = document.getElementById("id_testimonial");
      hiddenid_testimonial.value = id_testimonial;

      var hiddenimage_testimonial = document.getElementById("v_image_testimonial");
      hiddenimage_testimonial.value = image_testimonial;

      $('#modal_edit_testimonial').modal('show');
    });
  });
</script>

<script>
  $(document).ready(function() {



    $('.deletetesti').click(function(e) {
      e.preventDefault();
      var id_testimonial = $(this).data('id');
      var image_testimonial = $(this).data('picture');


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
            url: "<?= $this->generatepath('delete-testimonial') ?>",
            dataType: "json",
            data: {
              id_testimonial: id_testimonial,
              image_testimonial: image_testimonial,
              delete_testimonial: 'delete'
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

<?php $scripts = ob_get_clean(); ?>


<?php require('templates/layout.php') ?>