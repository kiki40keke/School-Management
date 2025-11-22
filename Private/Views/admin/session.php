<?php
$nav='academic';
$ul='session';
$titlePage='Session academique  -ETA';
$allsession=$params['allsession'];
?>
<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Session Academiques</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Session Academiques</li>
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
          <div class="col-md-6">
            <div class="card">
                <div class="card-header"> 
                  <?php if($can_cud):?>
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_session" data-backdrop="static" data-keyboard="false">
                  <i class="fas fa-plus"></i>  Nouvelle session 
                  </button>
                  <?php endif?>
                </div>
                <!-- /.card-header -->
                <div class="card-body p-0">
                    <table class="table table-striped">
                      <thead>
                          <tr>
                              <th scope="col">Date Commencement</th>
                              <th scope="col"> </th>
                              <th scope="col"> </th>
                          </tr>
                      </thead>
                      <tbody>
                        <?php foreach($allsession as $session): ?> 
                          <tr>
                              <td><?= $session->start_session ?></td>
                              <td>
                              <a class="btn btn-info btn-sm" href="<?=$this->generatepath('admin-session-single',['id_session_promo'=>$session->id_session_promo])?>">
                                <i class="fa fa-search"></i>Voir plus
                               </a>
                              </td>
                              <td>
                              <?php if($can_cud):?>
                              <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                  <button type="button" title="Supprimer cette session" class="btn btn-danger deletesession" data-id="<?= $session->id_session_promo ?>"><span class="fas fa-trash"></span></button>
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
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <div class="modal fade" id="modal_add_session">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Nouvelle Session</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
               <!-- general form elements -->
            <div class="card card-primary">
              
              <!-- form start -->
              <form id="form_add_session">
                <div class="card-body">
                  <div class="form-group">
                    <label for="start_session">Date de commencement</label>
                    <input type="date" id="start_session" class="form-control" name="start_session" min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+1 year')); ?>">
                  </div>
                 
                </div>
                <!-- /.card-body -->

                
              
            </div>
            <!-- /.card -->
                <div class="form-group">
                    <div class="progress d-none">
                        <div class="progress-bar" style="width:0%">0%</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <input type="hidden" name="add_session" value="5">
              <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
              <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
            </form>
            <div class="d-none" id="sync">
                <i class="fas fa-2x fa-sync-alt"></i>
              </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
  </div>


<?php $content = ob_get_clean(); ?>
<?php ob_start(); ?>
<!-- specific page js -->
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>

<script>
    (function() {
    'use strict';
    $('#form_add_session').validate({
        rules: {
             start_session: {
             required: true,
             min: "<?php echo date('Y-m-d'); ?>",
             max: "<?php echo date('Y-m-d', strtotime('+1 year')); ?>",
             remote: {
              url:"<?=$this->generatepath('check-session')?>",
              type: "post"
             }
             
             },
        },
        messages: {
             start_session: {
                required: 'Entrer la date du nouvelle session',
                min: 'date minimal <?php echo date('Y-m-d'); ?>',
                max: 'date maximal <?php echo date('Y-m-d', strtotime('+1 year')); ?>',
                remote:"il existe déjà une session avec une date superieur",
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
                url:"<?=$this->generatepath('insert-session')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_add_session :input").prop("disabled", true);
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
                     $("#form_add_session :input").prop("disabled", false);
    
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
 


 $('.deletesession').click(function(e){
   e.preventDefault();
   var id_session_promo = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à cet session de classe seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-session')?>",
      dataType: "json",
      data: {
        id_session_promo: id_session_promo,
        delete_session: 'delete'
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