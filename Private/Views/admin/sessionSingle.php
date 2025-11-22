<?php
$nav='academic';
$ul='session';
$session=$params['session'];
$allvacation=$params['allvacation'];
$allgroup=$params['allgroup'];
$titlePage='Session '.$session->start_session.'  -ETA';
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
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
            
                <div class="card-body">
                    
                    <h4 class="mt-5 ">Details de la session</h4>
                    <ul class="nav nav-tabs" id="custom-content-above-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="custom-content-above-home-tab" data-toggle="pill" href="#custom-content-above-home" role="tab" aria-controls="custom-content-above-home" aria-selected="true">Groupe</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="custom-content-above-profile-tab" data-toggle="pill" href="#custom-content-above-profile" role="tab" aria-controls="custom-content-above-profile" aria-selected="false">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="custom-content-above-messages-tab" data-toggle="pill" href="#custom-content-above-messages" role="tab" aria-controls="custom-content-above-messages" aria-selected="false">Messages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="custom-content-above-settings-tab" data-toggle="pill" href="#custom-content-above-settings" role="tab" aria-controls="custom-content-above-settings" aria-selected="false">Settings</a>
                    </li>
                    </ul>
                    
                    <div class="tab-content" id="custom-content-above-tabContent">
                        <div class="tab-pane fade show active" id="custom-content-above-home" role="tabpanel" aria-labelledby="custom-content-above-home-tab">
                            <div class="tab-custom-content">
                            <p class="lead mb-0">liste des groupes d'etudiant dans la session </p>
                            <hr>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header"> 
                                        <?php if($can_cud):?>
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_group" data-backdrop="static" data-keyboard="false">
                                        <i class="fas fa-plus"></i>  Nouvelle groupe 
                                        </button>
                                        <?php endif?>
                                        </div>
                                        <!-- /.card-header -->
                                        <div class="card-body p-0">
                                            <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Vacation</th>
                                                    <th scope="col">Groupe</th>
                                                    <th scope="col"> </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($allgroup as $group): ?> 
                                                <tr>
                                                    <td><?= $group->name_vaction ?></td>
                                                    <td><?= $group->group_session_number ?></td>
                                                    <td>
                                                    <?php if($can_cud):?>
                                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                        <button type="button" title="Supprimer ce groupe" class="btn btn-danger deletegroupe" data-id="<?= $group->id_group_session ?>"><span class="fas fa-trash"></span></button>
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
                        <div class="tab-pane fade" id="custom-content-above-profile" role="tabpanel" aria-labelledby="custom-content-above-profile-tab">
                            <div class="tab-custom-content">
                            <p class="lead mb-0">Custom Content goes here</p>
                            <hr>
                            </div>
                            Mauris tincidunt mi at erat gravida, eget tristique urna bibendum. Mauris pharetra purus ut ligula tempor, et vulputate metus facilisis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Maecenas sollicitudin, nisi a luctus interdum, nisl ligula placerat mi, quis posuere purus ligula eu lectus. Donec nunc tellus, elementum sit amet ultricies at, posuere nec nunc. Nunc euismod pellentesque diam.
                        </div>
                        <div class="tab-pane fade" id="custom-content-above-messages" role="tabpanel" aria-labelledby="custom-content-above-messages-tab">
                            Morbi turpis dolor, vulputate vitae felis non, tincidunt congue mauris. Phasellus volutpat augue id mi placerat mollis. Vivamus faucibus eu massa eget condimentum. Fusce nec hendrerit sem, ac tristique nulla. Integer vestibulum orci odio. Cras nec augue ipsum. Suspendisse ut velit condimentum, mattis urna a, malesuada nunc. Curabitur eleifend facilisis velit finibus tristique. Nam vulputate, eros non luctus efficitur, ipsum odio volutpat massa, sit amet sollicitudin est libero sed ipsum. Nulla lacinia, ex vitae gravida fermentum, lectus ipsum gravida arcu, id fermentum metus arcu vel metus. Curabitur eget sem eu risus tincidunt eleifend ac ornare magna.
                        </div>
                        <div class="tab-pane fade" id="custom-content-above-settings" role="tabpanel" aria-labelledby="custom-content-above-settings-tab">
                            Pellentesque vestibulum commodo nibh nec blandit. Maecenas neque magna, iaculis tempus turpis ac, ornare sodales tellus. Mauris eget blandit dolor. Quisque tincidunt venenatis vulputate. Morbi euismod molestie tristique. Vestibulum consectetur dolor a vestibulum pharetra. Donec interdum placerat urna nec pharetra. Etiam eget dapibus orci, eget aliquet urna. Nunc at consequat diam. Nunc et felis ut nisl commodo dignissim. In hac habitasse platea dictumst. Praesent imperdiet accumsan ex sit amet facilisis.
                        </div>
                    </div>
                </div>
                <!-- /.card -->
            </div>
            <!-- /.card -->
        </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->


  </div>
  <!-- /.content-wrapper -->
  <div class="modal fade" id="modal_add_group">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Nouvelle groupe</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
               <!-- general form elements -->
            <div class="card card-primary">
              
              <!-- form start -->
              <form id="form_add_group">
                <div class="card-body">
                    <div class="form-group">
                        <label>Vacation</label>
                        <select class="form-control" id="id_vacation" name="id_vacation">
                            <option selected value="">Choisir une vacation</option>
                            <?php foreach($allvacation as $vacation): ?> 
                            <option value="<?= $vacation->id_vacation ?>"><?= $vacation->name_vaction ?></option>
                            <?php endforeach; ?>
                        </select>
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
              <input type="hidden" name="add_group" value="5">
              <input type="hidden" name="id_session_promo" value="<?= $session->id_session_promo ?>">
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
    $('#form_add_group').validate({
        rules: {
            id_vacation: {
             required: true, 
             },
        },
        messages: {
            id_vacation: {
                required: 'Choissisez une  vacation',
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
                url:"<?=$this->generatepath('insert-group')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_add_group :input").prop("disabled", true);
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
                     $("#form_add_group :input").prop("disabled", false);
    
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
 


 $('.deletegroupe').click(function(e){
   e.preventDefault();
   var id_group_session = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à ce groupe de session de classe seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-group')?>",
      dataType: "json",
      data: {
        id_group_session: id_group_session,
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
<?php require('templates/layout.php'); ?>
