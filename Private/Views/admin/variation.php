<?php
$nav='programme';
$ul='variation';
$titlePage='Domaine et  durée des programmes  -ETA';
$alltype=$params['alltype']??'';
$alltime=$params['alltime']??'';
?>

<?php ob_start();
  include("includes/css/datatable.php");
?>
<?php $stylesheets = ob_get_clean(); ?>

<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Domaine et  durée des programmes</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Domaine et  durée des programmes</li>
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
                    <h3 class="card-title">Liste des type de programmes</h3>
                    <br>
                    <?php if($can_cud):?>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modaltypeprogrammes">
                        Ajouter une type 
                    </button>
                    <?php endif?>
                </div>
                <!-- /.card-header -->
                <div class="card-body p-0">
                    <table class="table table-striped" id="example2">
                      <thead>
                          <tr>
                              <th scope="col">Titre </th>
                              <th scope="col">Actions </th>
                          </tr>
                      </thead>
                      <tbody>
                        <?php foreach($alltype as $typrogramme): ?> 
                          <tr>
                              <td><?= $typrogramme->title_program_type ?></td>
                              <td>
                              <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                  <?php if($can_cud):?>
                                  <button type="button" title="Mettre a jour ce type" class="btn btn-warning updatetype" data-id="<?= $typrogramme->id_program_type ?>" data-title="<?= $typrogramme->title_program_type ?>"><span class="fas fa-pencil-alt"></span></button>
                                  <button type="button" title="Supprimer ce type" class="btn btn-danger deletetype" data-id="<?= $typrogramme->id_program_type ?>"><span class="fas fa-trash"></span></button>
                                  <?php endif; ?>
                                </div>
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

          <div class="col-md-6">


            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Liste des Intervalles de mois </h3>
                <br>
                <?php if($can_cud):?>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modaldureprogrammes">
                  Ajouter un interval
                </button>
                <?php endif?>
              </div>
              <!-- /.card-header -->
              <div class="card-body p-0">
                <table class="table table-striped">
                  <thead>
                    <tr>
                    
                            <th scope="col">Intervalle</th>
                            <th scope="col">Actions </th>
                    </tr>
                  </thead>
                  <tbody>
                            <?php foreach($alltime as $durerprogramme): ?>
                          <tr>
                            <td><?= $durerprogramme->range_program_duration?> mois</td>
                            <td>
                              <?php if($can_cud):?>
                              <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                  <button type="button" title="Mettre a jour cet intervalle" data-id="<?= $durerprogramme->id_program_duration ?>" data-range="<?= $durerprogramme->range_program_duration ?>" class="btn btn-warning updatetime"><span class="fas fa-pencil-alt"></span></button>
                                  <button type="button" title="Supprimer cet intervalle" data-id="<?= $durerprogramme->id_program_duration ?>" class="btn btn-danger deletetime"><span class="fas fa-trash"></span></button>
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

      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php
include("modal/variation.php"); 
?>

<?php $content = ob_get_clean(); ?>

<?php ob_start();
  include("includes/js/datatable.php");
 ?>
<!-- specific page js -->
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

<script>
    (function() {
    'use strict';
    $('#insert_type_program').validate({
        rules: {
             title_program_type: {
             required: true,
             minlength: 3,
             maxlength: 100,
             remote: {
              url:  "<?=$this->generatepath('check-type')?>",
              type: "post"
             }
             },
             
          

        },
        messages: {
             title_program_type: {
                required: 'Entrer un type de programme',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 100 carateres',
               remote:"Cet type existe déjà",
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
                url:"<?=$this->generatepath('insert-type')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#insert_type_program :input").prop("disabled", true);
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
                     $("#insert_type_program :input").prop("disabled", false);
    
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
    $('#insert_duration_program').validate({
        rules: {
          range_program_duration: {
             required: true,
             min: 1,
             max: 60,
             remote: {
                url:"<?=$this->generatepath('check-time')?>",
              type: "post"
             }
             },
             
          

        },
        messages: {
          range_program_duration: {
                required: 'Entrer un intervalle de programme',
                min: 'minimum 1 mois',
                max: 'maximum 50 mois',
               remote:"Cet intervalle existe déjà",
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
                url:"<?=$this->generatepath('insert-time')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#insert_duration_program :input").prop("disabled", true);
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
                     $("#insert_duration_program :input").prop("disabled", false);
    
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
      $('.updatetime').click(function(e){
        e.preventDefault();
    var id_program_duration = $(this).data('id');
    var range_program_duration = $(this).data('range');
    

     var hiddenid_program_duration = document.getElementById("id_program_duration");

    // Modifier la valeur du champ
    hiddenid_program_duration.value = id_program_duration;

    var hiddenv_range_program_duration = document.getElementById("v_range_program_duration");

    // Modifier la valeur du champ
    hiddenv_range_program_duration.value = range_program_duration;

     var hiddenrange_program_durations = document.getElementById("range_program_durations");

    // Modifier la valeur du champ
    hiddenrange_program_durations.value = range_program_duration;

     $('#modal_update_time').modal('show');

      });
    });
</script>
<script>
    (function() {
    'use strict';
    $('#edit_duration_program').validate({
        rules: {
          range_program_duration: {
             required: true,
             min: 1,
             max: 60,
             remote: {
                url:"<?=$this->generatepath('check-time')?>",
              type: "post",
              data: {
                v_range_program_duration: function() {
                  return $("#v_range_program_duration").val();
                },
              }
             }
             },
             
          

        },
        messages: {
          range_program_duration: {
                required: 'Entrer un intervalle de programme',
                min: 'minimum 1 mois',
                max: 'maximum 50 mois',
               remote:"Cet intervalle existe déjà",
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
                url:"<?=$this->generatepath('update-time')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#edit_duration_program :input").prop("disabled", true);
                        $("#spinnerload").removeClass('d-none');
                     $(".progress-bar").width('0%');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                      location.reload(true);
                      
     
                    }
                   
                  
                    else {
                      alert(data.msg);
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
                     $("#edit_duration_program :input").prop("disabled", false);
    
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
 


 $('.deletetime').click(function(e){
   e.preventDefault();
   var id_program_duration = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à cet intervalle  de programme seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-time')?>",
      dataType: "json",
      data: {
        id_program_duration: id_program_duration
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
      $('.updatetype').click(function(e){
        e.preventDefault();
      var id_program_type = $(this).data('id');
      var title_program_type = $(this).data('title');
    
      var hiddenid_program_type = document.getElementById("id_program_type");

      // Modifier la valeur du champ
      hiddenid_program_type.value = id_program_type;

        var hiddenv_title_program_type = document.getElementById("v_title_program_type");

      // Modifier la valeur du champ
      hiddenv_title_program_type.value = title_program_type;

     var hiddentitle_program_types = document.getElementById("title_program_types");

      // Modifier la valeur du champ
      hiddentitle_program_types.value = title_program_type;

     $('#modal_update_type').modal('show');

      });
    });
</script>

<script>
    (function() {
    'use strict';
    $('#edit_type_program').validate({
        rules: {
             title_program_type: {
             required: true,
             minlength: 3,
             maxlength: 100,
             remote: {
              url:  "<?=$this->generatepath('check-type')?>",
              type: "post",
               data: {
                v_title_program_type: function() {
                  return $("#v_title_program_type").val();
                },
              }
             }
             },
             
          

        },
        messages: {
             title_program_type: {
                required: 'Entrer un type de programme',
                minlength: 'minimum 3 caracteres',
                maxlength: 'maximum 100 carateres',
               remote:"Cet type existe déjà",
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
                url: "<?=$this->generatepath('update-type')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#edit_type_program :input").prop("disabled", true);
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
                     $("#edit_type_program :input").prop("disabled", false);
    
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
 


 $('.deletetype').click(function(e){
   e.preventDefault();
   var id_program_type = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à ce type  de programme seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-type')?>",
      dataType: "json",
      data: {
        id_program_type: id_program_type,
        deletetype: 'delete'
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