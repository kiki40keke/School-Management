<?php
$nav='programme';
$ul='fee-program';
$titlePage='Liste des frais de programme  de ETA';
$allprogram=$params['allprogram'];
$allsession=$params['allsession'];
$allfee=$params['allfee'];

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
            <h1>Liste des frais de programme</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Liste des frais de programme</li>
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
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_insert_fee_program">
                        Ajouter des frais de programme
                    </button>
                    <?php endif;?>
                </div>
                <!-- /.card-header -->
              <div class="card-body">
                <table id="example2" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th scope="col">Session</th>
                    <th scope="col">Programme</th>
                    <th scope="col">Frais d'inscription</th>
                    <th scope="col">Frais d'entrée</th>
                    <th scope="col">Type de Versement</th>
                    <th scope="col">Versement</th>
                    <th scope="col">Frais Total</th>
                    <th scope="col">Détails  de paiement</th>
                    <th scope="col">Date</th>
                    <th scope="col">Action</th>
                  </tr>
                  </thead>
                  <tbody>

                  <?php foreach($allfee as $fee): ?> 
                    <tr>
                    <td><?= $fee->start_session ?></td>
                    <td><?= $fee->name_program ?></td>
                    <td><?= $fee->registration_fee?> GDES</td>
                    <td><?= $fee->entrance_fee?> GDES</td>
                    <td><?php if($fee->enabled_month_fee=='oui') {echo 'Versement mensuel';} else{echo 'Versement par session';} ?></td>
                    <td><?= $fee->session_or_month_fee?> GDES</td>
                    <td><?= $fee->total_fee_program?> GDES</td>
                    <td>     
                      <button class="viewdetail btn btn-info btn-sm" type="button" data-title="<?= $fee->name_program ?>" data-description="<?= $fee->details_fee_program ?>">
                        <i class="fa fa-search">
                        </i>
                        Voir
                      </button>
                    </td>
                    <td><?= $fee->registration_date_fee_program ?></td>
                    <td>
                    <?php if($can_cud):?>
                      <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                          <button type="button" title="Mettre a jour ce frais" class="btn btn-warning updatefee" data-id="<?= $fee->id_fee_program  ?>"><span class="fas fa-pencil-alt"></span></button>
                          <button type="button" title="Supprimer ce frais" class="btn btn-danger deletefee" data-id="<?= $fee->id_fee_program  ?>"><span class="fas fa-trash"></span></button>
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
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

<?php
include("modal/feeprogram.php"); 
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
    $('#details_fee_program').summernote({
        height: 250,
      });

  })
</script>





<script>
  
    (function() {
    'use strict';


    $('#form_insert_fee_program').validate({
       
        rules: {
            id_session_promo: {
                required: true,
                remote: {
                    url: "<?=$this->generatepath('check-fee')?>",
                    type: "post",
                    data: {
                        id_program: function() {
                        return $("#id_program").val();
                        },
                    }
                }
             },
             id_program:{
                required: true,
                remote: {
                    url:  "<?=$this->generatepath('check-fee')?>",
                    type: "post",
                    data: {
                        id_session_promo: function() {
                        return $("#id_session_promo").val();
                        },
                    }
                }
             },
             registration_fee:{
                required: true,
                min:100,
                max:100000,
             },
             
             entrance_fee:{
                required: true,
                min:100,
                max:100000,
             },
             enabled_month_fee:{
                required: true,
             },
             session_or_month_fee:{
                required: true,
                min:100,
                max:100000,
             },
             total_fee_program:{
                required: true,
                min:100,
                max:100000,
             },
             details_fee_program:{
                required: true,
                minlength: 10,
                maxlength: 150,
             },

        },
        messages: {
            id_session_promo: {
                required: "Session academique requise",
                remote: "ce frais de programme existe deja sur le systeme",
             },
             id_program:{
                required: "Programme requise",
                remote: "ce frais de programme existe deja sur le systeme",
             },
             registration_fee:{
                required: "Frais d'inscription requis",
                min:"Veuillez saisir une valeur supérieure ou égale à 100",
                max:"Veuillez saisir une valeur inférieure ou égale à 1000000",
             },
             
             entrance_fee:{
                required: "Frais d'entrée",
                min:"Veuillez saisir une valeur supérieure ou égale à 100",
                max:"Veuillez saisir une valeur inférieure ou égale à 1000000",
             },
             enabled_month_fee:{
                required: "Type de versement requise",
             },
             session_or_month_fee:{
                required: "Montant du versement requis",
                min:"Veuillez saisir une valeur supérieure ou égale à 100",
                max:"Veuillez saisir une valeur inférieure ou égale à 1000000",
             },
             total_fee_program:{
                required: "le Frais total est requis",
                min:"Veuillez saisir une valeur supérieure ou égale à 100",
                max:"Veuillez saisir une valeur inférieure ou égale à 1000000",
             },
             details_fee_program:{
                required: "Detais des prix obligatoires",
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
                url: "<?=$this->generatepath('insert-fee')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_insert_fee_program :input").prop("disabled", true);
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
                     $("#form_insert_fee_program :input").prop("disabled", false);
    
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
      $('.viewdetail').click(function(e){
        e.preventDefault();
    var name_program = $(this).data('title');
    var details_fee_program = $(this).data('description');

     // alert(id); 
     $("#title_testi").html(name_program);
      $("#descript_testi").html(details_fee_program);

    $('#modal_view_price_program').modal('show');
      });
    });
</script>



<script>
  $(document).ready(function() {
      $('.updatefee').click(function(e){
      e.preventDefault();
      
      var id = $(this).data('id');
      //alert(id);
        
      $.ajax({
        type: 'POST',
        url:"<?=$this->generatepath('search-fee')?>",
        data: {id:id,search_fee:"search_fee"},
        dataType: 'json',
        beforeSend: function()
            {
              //   $('#listedesproduits').addClass('loading');
              // table.processing( true );
            
            },
          success: function(data){
            $('#formfee').html(data.msg);
            $('#namefee').html(data.name);
            $('#modal_update_fee_program').modal('show');
            $('#details_fee_programs').summernote({
              height: 250,
            });
        },
        complete:function(data){
        // Hide image container
          // $('#listedesproduits').removeClass('loading');
        //table.processing(false);
        } 

      });
      


    });

    
  });

</script>

<script>
  
    (function() {
    'use strict';


    $('#form_update_fee_program').validate({
       
        rules: {
             registration_fee:{
                required: true,
                min:100,
                max:100000,
             },
             
             entrance_fee:{
                required: true,
                min:100,
                max:100000,
             },
             enabled_month_fee:{
                required: true,
             },
             session_or_month_fee:{
                required: true,
                min:100,
                max:100000,
             },
             total_fee_program:{
                required: true,
                min:100,
                max:100000,
             },
             details_fee_program:{
                required: true,
                minlength: 10,
                maxlength: 150,
             },

        },
        messages: {
             registration_fee:{
                required: "Frais d'inscription requis",
                min:"Veuillez saisir une valeur supérieure ou égale à 100",
                max:"Veuillez saisir une valeur inférieure ou égale à 1000000",
             },
             
             entrance_fee:{
                required: "Frais d'entrée",
                min:"Veuillez saisir une valeur supérieure ou égale à 100",
                max:"Veuillez saisir une valeur inférieure ou égale à 1000000",
             },
             enabled_month_fee:{
                required: "Type de versement requise",
             },
             session_or_month_fee:{
                required: "Montant du versement requis",
                min:"Veuillez saisir une valeur supérieure ou égale à 100",
                max:"Veuillez saisir une valeur inférieure ou égale à 1000000",
             },
             total_fee_program:{
                required: "le Frais total est requis",
                min:"Veuillez saisir une valeur supérieure ou égale à 100",
                max:"Veuillez saisir une valeur inférieure ou égale à 1000000",
             },
             details_fee_program:{
                required: "Detais des prix obligatoires",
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
                url:  "<?=$this->generatepath('update-fee')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_update_fee_program :input").prop("disabled", true);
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
                     $("#form_update_fee_program :input").prop("disabled", false);
    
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
 


 $('.deletefee').click(function(e){
   e.preventDefault();
   var id_fee_program = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à ce frais de programme seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:  "<?=$this->generatepath('delete-fee')?>",
      dataType: "json",
      data: {
        id_fee_program: id_fee_program,
        delete_fee_program: 'delete'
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