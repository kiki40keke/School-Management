<?php
$nav='about';
$ul='about';
$titlePage='A propos de ETA';
$about=$params['about'];
$contact=$params['contact'];
$socialmedia=$params['socialmedia'];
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
            <h1>
                A propos de
            </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">A propos de</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <div class="card card-primary card-outline">
          <div class="card-header">
            <h3 class="card-title"> A propos </h3>
          </div>
          <div class="card-body">
            <h4>Custom Content Below</h4>
            <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="custom-content-below-home-tab" data-toggle="pill" href="#custom-content-below-home" role="tab" aria-controls="custom-content-below-home" aria-selected="true">Objectif</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-content-below-profile-tab" data-toggle="pill" href="#custom-content-below-profile" role="tab" aria-controls="custom-content-below-profile" aria-selected="false">Mission</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-content-below-messages-tab" data-toggle="pill" href="#custom-content-below-messages" role="tab" aria-controls="custom-content-below-messages" aria-selected="false">Vision</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-content-below-settings-tab" data-toggle="pill" href="#custom-content-below-settings" role="tab" aria-controls="custom-content-below-settings" aria-selected="false">Presentation</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-content-below-setting-tab" data-toggle="pill" href="#custom-content-below-setting" role="tab" aria-controls="custom-content-below-setting" aria-selected="false">Philosophie</a>
              </li>
            </ul>
            <div class="tab-content" id="custom-content-below-tabContent">
              <div class="tab-pane fade show active" id="custom-content-below-home" role="tabpanel" aria-labelledby="custom-content-below-home-tab">
                  <?= $about->objective ?>
                 <br>
                 <br>
                 <?php if($can_cud):?>
                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_update_objective" data-backdrop="static" data-keyboard="false">
                  <i class="fas fa-edit"></i>  modifier
                  </button>
                  <?php endif?>
                  <br>
              </div>
              <div class="tab-pane fade" id="custom-content-below-profile" role="tabpanel" aria-labelledby="custom-content-below-profile-tab">
                  <?= $about->mission ?>                 <br>
                 <br>
                 <?php if($can_cud):?>
                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_update_mission" data-backdrop="static" data-keyboard="false">
                  <i class="fas fa-edit"></i>  modifier
                  </button>
                  <?php endif?>
                  <br>
              </div>
              <div class="tab-pane fade" id="custom-content-below-messages" role="tabpanel" aria-labelledby="custom-content-below-messages-tab">
                <?= $about->vision ?>                 <br>
                 <br>
                 <?php if($can_cud):?>
                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_update_vision" data-backdrop="static" data-keyboard="false">
                  <i class="fas fa-edit"></i>  modifier
                  </button>
                  <?php endif ?>
                  <br>
              </div>
              <div class="tab-pane fade" id="custom-content-below-settings" role="tabpanel" aria-labelledby="custom-content-below-settings-tab">
                  <div class="row  align-items-stretch bottommargin-lg">
                    <div class="col-md-5 col-padding min-vh-75">
                    <img src="<?=SCRIPTS?>storage/<?= $about->image_presentation ?>" class="product-image" alt="Presentation" style=" width: 337px; height: 412px;">
                    </div>
                    <div class="col-md-7 col-padding">
                    <?= $about->presentation ?>
                    </div>
                  </div>
                 <br>
                 <?php if($can_cud):?>
                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_update_presentation" data-backdrop="static" data-keyboard="false">
                  <i class="fas fa-edit"></i>  modifier
                  </button>
                  <?php endif ?>
                  <br>
              </div>
              <div class="tab-pane fade" id="custom-content-below-setting" role="tabpanel" aria-labelledby="custom-content-below-setting-tab">
                  <div class="row  align-items-stretch bottommargin-lg">
                    <div class="col-md-5 col-padding min-vh-75 order-md-last">
                    <img src="<?=SCRIPTS?>storage/<?= $about->image_philosophie ?>" class="product-image" alt="Product Image" style=" width: 337px; height: 412px;">
                    </div>
                    <div class="col-md-7 col-padding">
                    <?= $about->philosophy ?>
                    </div>
                  </div>
                  <?php if($can_cud):?>
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_update_philosophy" data-backdrop="static" data-keyboard="false">
                  <i class="fas fa-edit"></i>  modifier
                  </button>
                  <?php endif?>
                  <br>
              </div>
            </div>
            <div class="tab-custom-content">
              <p class="lead mb-0">Ecole de technologie avancee </p>
            </div>
           
          </div>
          <!-- /.card -->
        </div>
        <!-- /.card -->

        <div class="card">
          <div class="card-header">
            <h3 class="card-title"> Moyen de  contact </h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table class="table table-responsive">
                  <thead>
                    <tr>
                      <th></th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>

                    <tr>
                      <td><i class="fas fa-lg fa-phone"></i> Téléphone:</td>
                      <td><?= $contact->phone ?></td>

                    <tr>
                      <td><i class="fas fa-lg fa-phone"></i> Autre Téléphone:</td>
                      <td><?= $contact->segond_phone ?></td>
                      
                    <tr>
                      <td><i class="far fa-envelope"></i> Courriel domaine :</td>
                      <td><?= $contact->email_domain ?></td>
                    
                    <tr>
                      <td><i class="far fa-envelope"></i> couriel gmail:</td>
                      <td><?= $contact->email_gmail ?></td>
                      
                    
                      <tr>
                      <td><i class="fas fa-map-marker-alt mr-1"></i> Adresse</td>
                      <td><?= $contact->adress ?></td>
                    <tr>

                  </tbody>
            </table>
          </div>
          <!-- /.card-body -->
          <div class="card-footer">
            <?php if($can_cud):?>
            <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#modal_update_contact" data-backdrop="static" data-keyboard="false"><i class="fas fa-pencil-alt"></i> Mettre à jour les contacts</button>
            <?php endif?>
          </div>
            
        </div>
        <!-- /.card -->

        
        <div class="card">
              <div class="card-header">
                <h3 class="card-title"> Social Media </h3>
              </div>
               <!-- /.card-header -->
               <div class="card-body">
                <table class="table table-responsive">
                      <thead>
                        <tr>
                          <th>Réseaux</th>
                          <th>Lien</th>
                        </tr>
                      </thead>
                      <tbody>

                        <tr>
                          <td><i class="fab fa-facebook-square"></i></td>
                          <td> <a href="<?= $socialmedia->url_facebook ?>" target="_blank" rel="noopener noreferrer"><?= $socialmedia->url_facebook ?></a> </td>
                          
                        <tr>
                          <td><i class="fab fa-linkedin"></i></td>
                          <td> <a href="<?= $socialmedia->url_linkedin ?>" target="_blank" rel="noopener noreferrer"><?= $socialmedia->url_linkedin ?></a> </td>


                        <tr>
                          <td><i class="fab fa-twitter-square"></i></td>
                          <td> <a href="<?= $socialmedia->url_twitter ?>" target="_blank" rel="noopener noreferrer"><?= $socialmedia->url_twitter ?></a> </td>

                        
                        <tr>
                          <td><i class="fab fa-instagram-square"></i></td>
                          <td> <a href="<?= $socialmedia->url_instagram ?>" target="_blank" rel="noopener noreferrer"><?= $socialmedia->url_instagram ?></a> </td>


                        <tr>
                          <td><i class="fab fa-youtube-square"></i></td>
                          <td> <a href="<?= $socialmedia->url_youtube ?>" target="_blank" rel="noopener noreferrer"><?= $socialmedia->url_youtube ?></a> </td>

                        
                        <tr>
                          <td><i class="fab fa-github-square"></i></td>
                          <td> <a href="<?= $socialmedia->url_github ?>" target="_blank" rel="noopener noreferrer"><?= $socialmedia->url_github ?></a> </td>


                        <tr>
                          <td><i class="fab fa-vimeo-square"></i></td>
                          <td> <a href="<?= $socialmedia->url_vimeo ?>" target="_blank" rel="noopener noreferrer"><?= $socialmedia->url_vimeo ?></a> </td>

                      </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer">
                <?php if($can_cud):?>
                <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#modal_update_socialmedia" data-backdrop="static" data-keyboard="false"><i class="fas fa-pencil-alt"></i> Mettre à jour les réseaux sociaux</button>
                  <?php endif?>
              </div>
            
        </div>
        <!-- /.card -->

        


      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

  <!-- /.content-wrapper -->
  <?php
  include("modal/modalabout.php"); 
  ?>
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>

<!-- Summernote -->
<script src="<?=SCRIPTS?>plugins/summernote/summernote-bs4.min.js"></script>
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>
<!-- Page specific script -->
<script>
  const fileInput = document.getElementById('image_presentation');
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
  $(function () {
      // Summernote
      $('#objective').summernote({
        height: 250,
      });

      $('#mission').summernote({
        height: 250,
      });

      $('#vision').summernote({
        height: 250,
      });

      $('#presentation').summernote({
        height: 250,
      });

      $('#philosophy').summernote({
        height: 250,
      });
  })
</script>

<script>
    (function() {
    'use strict';
    $('#form_update_objective').validate({
        rules: {
             objective: {
             required: true,
             minlength: 50
             },
             
          

        },
        messages: {
             objective: {
                required: 'Votre objectif est requis',
                minlength: 'minimum 20 caracteres',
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
                url:"<?=$this->generatepath('update-objective')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_objective :input").prop("disabled", true);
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
              $("#form_update_objective :input").prop("disabled", false);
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
    (function() {
    'use strict';
    $('#form_update_mission').validate({
        rules: {
            mission: {
             required: true,
             minlength: 50
             },
             
          

        },
        messages: {
          mission: {
                required: 'Votre mission est requis',
                minlength: 'minimum 20 caracteres',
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
                url:"<?=$this->generatepath('update-mission')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_mission :input").prop("disabled", true);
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
              $("#form_update_mission :input").prop("disabled", false);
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
    (function() {
    'use strict';
    $('#form_update_vision').validate({
        rules: {
          vision : {
             required: true,
             minlength: 50
             },
             
          

        },
        messages: {
          vision: {
                required: 'Votre vision est requis',
                minlength: 'minimum 20 caracteres',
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
                url:"<?=$this->generatepath('update-vision')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_vision :input").prop("disabled", true);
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
              $("#form_update_vision :input").prop("disabled", false);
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
    (function() {
    'use strict';

    $('#form_update_presentation').validate({
        rules: {
          presentation : {
             required: true,
             minlength: 50
             },
             image_presentation: {
            extension: "png|jpeg|webp|gif|jpg",
            },
             
          

        },
        messages: {
          presentation: {
                required: 'Votre présentation est requis',
                minlength: 'minimum 20 caracteres',
             },
             image_presentation: {
              extension: "Veuillez télécharger une image avec une extension de fichier valide (png, jpeg, webp, gif, jpg).",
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
                url:"<?=$this->generatepath('update-presentation')?>",
                dataType: "json",
                enctype:"multipart/form-data",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_presentation :input").prop("disabled", true);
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
              $("#form_update_presentation :input").prop("disabled", false);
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
    (function() {
    'use strict';

    $('#form_update_philosophy').validate({
        rules: {
          philosophy : {
             required: true,
             minlength: 50
             },
             image_philosophie: {
            extension: "png|jpeg|webp|gif|jpg",
            },
             
          

        },
        messages: {
          philosophy: {
                required: 'Votre philosophie est requis',
                minlength: 'minimum 20 caracteres',
             },
             image_philosophie: {
              extension: "Veuillez télécharger une image avec une extension de fichier valide (png, jpeg, webp, gif, jpg).",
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
                url:"<?=$this->generatepath('update-philosophy')?>",
                dataType: "json",
                enctype:"multipart/form-data",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_philosophy :input").prop("disabled", true);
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
              $("#form_update_philosophy :input").prop("disabled", false);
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
    (function() {
    'use strict';

    $.validator.addMethod("startsWith234", function(value, element) {
      // Vérifier si la valeur est vide
      if (!value) {
        return true;
      }
      // Vérifier si la valeur commence par "2", "3" ou "4"
      return /^2|^3|^4/.test(value);
    }, "Veuillez saisir un numéro commençant par 2, 3 ou 4");


    $.validator.addMethod("notEqualToPhone", function(value, element, param) {
      // Vérifier si le champ est vide
      if (!value) {
        return true;
      }
      // Vérifier si la valeur est différente de celle du champ paramètre
      return this.optional(element) || value !== $(param).val();
    }, "Veuillez saisir une valeur différente de celle du champ précédent");

    $.validator.addMethod("gmail", function(value, element) {
      // Vérifier si l'email se termine par "@gmail" ou "@googlemail"
     return this.optional(element) || /@gmail\.|@googlemail\./i.test(value);
    }, "Veuillez saisir une adresse email Gmail valide");

    
    $('#form_update_contact').validate({
        rules: {
          phone: {
            required: true,
            minlength:8,
            maxlength:8,
            startsWith234: true
          },
          segond_phone: {
            required: true,
            minlength:8,
            maxlength:8,
            startsWith234: true,
            notEqualToPhone: "#phone"
          },
          email_domain: {
            required: true,
            email:true,
          },
          email_gmail: {
            required: true,
            email:true,
            gmail: true
          },
          adress: {
            required: true,
            minlength: 10,
            maxlength: 100,
          },
             
          

        },
        messages: {
          phone: {
                required: 'Entrer le premier numéro de téléphone de l\'ecole ',
                minlength: 'Veuillez saisir au moins 8 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 8 caractères.',
                startsWith234: "Le numéro doit commencer par 2, 3 ou 4"
          },
          segond_phone: {
                required: 'Entrer le deuxième numéro de téléphone de l\'ecole',
                minlength: 'Veuillez saisir au moins 8 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 8 caractères.',
                startsWith234: "Le numéro doit commencer par 2, 3 ou 4",
                notEqualToPhone: "Le deuxième numéro de téléphone ne doit pas être identique au premier"
          },
          email_domain: {
                required: 'Entrer l\'email du domaine  de l\'ecole',
                email:'email non valide',
          },
          email_gmail: {
                required: 'Entrer l\'email  gmail de l\'ecole',
                email:'email non valide',
                gmail: "Veuillez saisir une adresse email Gmail valide"
          },
          adress: {
                required: 'Entrer l\'adresse de l\'ecole ',
                minlength: 'Veuillez saisir au moins 10 caractères',
                maxlength: 'Veuillez ne pas saisir plus de 100 caractères.',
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
                url:"<?=$this->generatepath('update-contact')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_contact :input").prop("disabled", true);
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
              $("#form_update_contact :input").prop("disabled", false);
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
    (function() {
    'use strict';

    $.validator.addMethod("facebook", function(value, element) {
      // Vérifier si l'URL commence par "https://www.web.facebook.com/"
      return this.optional(element) || /^https?:\/\/(www\.)?web\.facebook\.com(\/.*)?$/i.test(value);
    }, "Veuillez saisir une URL Facebook valide");


    $.validator.addMethod("instagram", function(value, element) {
      // Vérifier si l'URL commence par "https://www.instagram.com/"
      return this.optional(element) || /^https?:\/\/(www\.)?instagram\.com\//i.test(value);
    }, "Veuillez saisir une URL Instagram valide");

    $.validator.addMethod("twitter", function(value, element) {
      // Vérifier si l'URL commence par "https://twitter.com/"
      return this.optional(element) || /^https?:\/\/(www\.)?twitter\.com\//i.test(value);
    }, "Veuillez saisir une URL Twitter valide");

    $.validator.addMethod("linkedin", function(value, element) {
      // Vérifier si l'URL commence par "https://www.linkedin.com/"
      return this.optional(element) || /^https?:\/\/(www\.)?linkedin\.com\//i.test(value);
    }, "Veuillez saisir une URL LinkedIn valide");

    $.validator.addMethod("youtube", function(value, element) {
      // Vérifier si l'URL commence par "https://www.youtube.com/"
      return this.optional(element) || /^https?:\/\/(www\.)?youtube\.com\//i.test(value);
    }, "Veuillez saisir une URL YouTube valide");

    $.validator.addMethod("github", function(value, element) {
      // Vérifier si l'URL commence par "https://github.com/"
      return this.optional(element) || /^https?:\/\/(www\.)?github\.com\//i.test(value);
    }, "Veuillez saisir une URL GitHub valide");

    $.validator.addMethod("vimeo", function(value, element) {
      // Vérifier si l'URL commence par "https://vimeo.com/"
      return this.optional(element) || /^https?:\/\/(www\.)?vimeo\.com\//i.test(value);
    }, "Veuillez saisir une URL Vimeo valide");


    
    $('#form_update_socialmedia').validate({
        rules: {
          url_facebook: {
            required: true,
            url: true,
            facebook: true
          },
          url_instagram: {
            required: true,
            url: true,
            instagram: true
          },
          url_twitter: {
            required: true,
            url: true,
            twitter: true
          },
          url_linkedin: {
            required: true,
            url: true,
            linkedin: true
          },
          url_youtube: {
            required: true,
            url: true,
            youtube: true
          },
          url_github: {
            required: true,
            url: true,
            github: true
          },
          url_vimeo: {
            required: true,
            url: true,
            vimeo: true
          }
             
          

        },
        messages: {
          url_facebook: {
            required: "Le champ URL Facebook est obligatoire.",
            url: "Veuillez saisir une URL Facebook valide.",
            facebook: "L'URL saisie ne correspond pas à Facebook."
          },
          url_instagram: {
            required: "Le champ URL Instagram est obligatoire.",
            url: "Veuillez saisir une URL Instagram valide.",
            instagram: "L'URL saisie ne correspond pas à Instagram."
          },
          url_twitter: {
            required: "Le champ URL Twitter est obligatoire.",
            url: "Veuillez saisir une URL Twitter valide.",
            twitter: "L'URL saisie ne correspond pas à Twitter."
            
          },
          url_linkedin: {
            required: "Le champ URL LinkedIn est obligatoire.",
            url: "Veuillez saisir une URL LinkedIn valide.",
            linkedin: "L'URL saisie ne correspond pas à LinkedIn."
          },
          url_youtube: {
            required: "Le champ URL YouTube est obligatoire.",
            url: "Veuillez saisir une URL YouTube valide.",
            youtube: "L'URL saisie ne correspond pas à YouTube."
          },
          url_github: {
            required: "Le champ URL Github est obligatoire.",
            url: "Veuillez saisir une URL Github valide.",
            github: "L'URL saisie ne correspond pas à Github."
          },
          url_vimeo: {
            required: "Le champ URL Vimeo est obligatoire.",
            url: "Veuillez saisir une URL Vimeo valide.",
            vimeo: "L'URL saisie ne correspond pas à Vimeo."
          }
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
                url:"<?=$this->generatepath('update-media')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_socialmedia :input").prop("disabled", true);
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
              $("#form_update_socialmedia :input").prop("disabled", false);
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
