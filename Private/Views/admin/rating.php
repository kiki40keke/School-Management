<?php
$nav='skill';
$ul='rating';
$titlePage='Notes etudiants par evaluation  |ETA';
$viewrating=$params['viewrating'];
$allevaluation=$params['allevaluation']?? '';
$award=$params['award'] ?? '';
$allrating=$params['allrating'] ?? '';
$evaluation=$params['evaluation'] ?? '';
?>
<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Gestion Notes </h1>
            
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Gestion Notes</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row" id="search-evaluation">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h2>Rechercher une évaluation</h2>
                    </div>
                    <div class="card-body">
                        <div class="col-md-6">

                        <form id="form_search_evaluation" name="form_search_evaluation">
                          <div class="row">
                                <div class="col-md-3">
                                    <label>Code évaluation </label>
                                </div>
                              
                                <div class="form-group col-md-6">
                                  <input type="text" class="form-control" id="id_evaluation" name="id_evaluation" >
                                </div>

                                <div class="col-md-3">
                                    <input type="hidden" name="search_evaluation" value="5">
                                    <button type="submit" class="btn btn-primary">
                                        <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                        Rechercher
                                    </button>
                              </div>

                                <div class="row">
                                    <p>
                                        <ul id="viewerrorsevaluation"  class="bg-danger d-none"></ul>
                                    </p>
                                </div>
                              
                          </div>
                        </form>
                            
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <?php if($viewrating):?>
        <div class="row" id="viewrating">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Liste des étudiants dans cette évaluation</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table class="table table-bordered table-responsive">
                            <thead>
                                <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Notes</th>
                                <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allrating as $rating): ?>
                                <tr>
                                    <th scope="row"><?= $rating['id_student'] ?></th>
                                    <td><?= $rating['first_name_person'] ?> <?= $rating['last_name_person'] ?></td>
                                    <td><?= $rating['value_rating'] ?></td>
                                    <td>
                                    <?php if($can_cud):?>
                                        <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                            <button type="button" title="modifier la note" class="btn btn-warning modifrating" data-id_student="<?= $rating['id_student'] ?>" data-value_rating="<?= $rating['value_rating'] ?>">modifier</button>
                                            <button type="button" title="réinitialiser la note" class="btn btn-danger supprating" data-id_student="<?= $rating['id_student'] ?>" data-id_evaluation="<?= $evaluation->id_evaluation ?>">réinitialiser</button>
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

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Detail de l'évaluation</h3>
                    </div>

                    <div class="card-body">
                        <span>Palmarès :<strong> <?= $award->id_awards ?> </strong>  </span>
                        
                        <span>Programme : <strong><?= $award->name_program ?></strong></span>
                        <span>Cours : <strong><?= $award->name_course ?></strong></span>
                        <span>Session : <strong><?= $award->start_session ?></strong></span>
                        <span>Vacation : <strong><?= $award->name_vaction ?></strong></span>
                        <span>Groupe : <strong><?= $award->group_session_number ?></strong></span>
                        <span>Type d'évaluation : <strong><?= $evaluation->type_evaluation ?></strong></span>
                        
                        <br>

                        <h5>Autres évaluations associés dans le Palmarès :</h5>

                        <table class="table table-bordered">
                          <thead>
                            <tr>
                                <th>Type d'évaluation</th>
                                <th></th>
                            </tr>
                            
                          </thead>
                          <tbody>
                            <?php foreach($allevaluation as $evaluations): ?> 
                              <?php  if($evaluations->id_evaluation!=$evaluation->id_evaluation):?>
                              <tr>
                                <td><?= $evaluations->type_evaluation ?></td>
                                <td class="project-actions text-right">
                                  <a class="btn btn-info btn-sm" href="<?= $this->generatepath('admin-evaluation-single',['id_evaluation'=>$evaluations->id_evaluation])?>">
                                    <i class="fa fa-search"></i>Voir plus
                                  </a>
                                </td>
                              </tr>
                              <?php endif; ?>
                            <?php endforeach; ?>  
                          </tbody>
                        </table>
                        <br>

                        <span> <a class="btn btn-info btn-sm" href="<?= $this->generatepath('admin-award-single',['id_awards'=>$award->id_awards]) ?>">
                                  <i class="fa fa-search"></i>Voir le palmarès
                                  </a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


    <?php
    include("modal/modalrating.php"); 
    ?>


<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>

<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>



<script>
    (function() {
    'use strict';
    $('#form_search_evaluation').validate({
        rules: {
            id_evaluation: {
             required: true,
             },
             
        },
        messages: {
            id_evaluation: {
             required: "Entrer le code de l'évaluation",
             },
          },
        submitHandler: function (form,e) {
         e.preventDefault();

         // alert( "Form successful submitted!" );
         
                // Get form
                e.preventDefault();
     
     // Create an FormData object 
      var formdata = new FormData(form);
     
     
            $.ajax({
                type: "POST",
                url:"<?=$this->generatepath('check-evaluation-code')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container

                    $("#form_search_evaluation :input").prop("disabled", true);
                    $("#spinnerload").removeClass('d-none');
                    
                },
                success : function(data){
                    if (data.code == "0")
                    {
                        // location.reload(true);

                        //alert(data.msg);

                        window.location.href = BASE_URL+"admin/rating?id_evaluation="+data.msg;
     
                    }
                   
                  
                    else {
                       // alert(data.msg);
                        $("#viewerrorsevaluation").html("<ul>"+data.msg+"</ul>").removeClass("d-none");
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
                $("#form_search_evaluation :input").prop("disabled", false);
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
      $('.modifrating').click(function(e){
        e.preventDefault();
    var id_student = $(this).data('id_student');
    var value_rating = $(this).data('value_rating');
    
     //alert(value_rating); 

     var hiddenid_student = document.getElementById("id_student");

    // Modifier la valeur du champ
    hiddenid_student.value = id_student;

    var hiddenvalue_rating = document.getElementById("value_rating");

    // Modifier la valeur du champ
    hiddenvalue_rating.value = value_rating;

     $('#modal_add_rating').modal('show');

      });
    });
</script>

<script>
    (function() {
    'use strict';
    $('#form_add_rating').validate({
        rules: {
            value_rating: {
             required: true,
             min:0,
             max:100
             },
             
        },
        messages: {
            value_rating: {
             required: "Entrer une note",
             min:"Minimum note 0",
             max:"Maximum note 100",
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
                url:"<?=$this->generatepath('manage-rating')?>",
                dataType: "json",
                data:formdata ,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function()
                {
                    // Show image container
                    $("#form_add_rating :input").prop("disabled", true);
                    $("#spinnerload").removeClass('d-none');
                    $(".progress").removeClass('d-none');
                    $(".progress-bar").width('0%');
                },
                success : function(data){
                    if (data.code == "0")
                    {
                        location.reload(true);

                    // alert(data.msg);

                     //window.location.href = BASE_URL+"admin/evaluation?id_awards="+data.msg;
     
                    }
                   
                  
                    else {
                       // alert(data.msg);
                        $("#viewerrorsrating").html("<ul>"+data.msg+"</ul>").removeClass("d-none");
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
                     $("#form_add_rating :input").prop("disabled", false);
                     $(".progress-bar").width('0%');
                    $(".progress").addClass('d-none');
    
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
 


 $('.supprating').click(function(e){
   e.preventDefault();
   var id_student = $(this).data('id_student');
   var id_evaluation = $(this).data('id_evaluation');
   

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
      url:"<?=$this->generatepath('delete-rating')?>",
      dataType: "json",
      data: {
        id_student: id_student,
        id_evaluation: id_evaluation,
        delete_rating: 'delete'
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