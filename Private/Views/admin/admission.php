<?php
$nav='student';
$ul='admission';
$titlePage='Liste des demandes d\'admissions  -ETA';
$allrequest=$params['allrequest'];
?>

<?php ob_start();
  include("includes/css/datatable.php");
  ?>
  
  <style>
    #previewImage {
      max-width: 100%;
      height: auto;
      width: 100px;
      height: 100px;
    }
  </style>
<?php $stylesheets = ob_get_clean(); ?>



<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Admissions</h1>


            
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Admissions</li>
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
              
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                  <tr>
                    <th>Nom complet</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Programme</th>
                    <th>Vacation</th>
                    <th>Adresse</th>
                    <th>references</th>
                    <th>Remarque</th>
                    <th>Date</th>
                    <th></th>
                  </tr>
                  </thead>
                  <tbody>

                    <?php foreach($allrequest as $request): ?> 
                      <tr>
                        <th scope="row"><?= $request->last_name_admission_request ?> <?= $request->first_name_admission_request ?> </th>
                        <td> <a href="tel:+509<?= $request->tel_admission_request ?>">+509<?= $request->tel_admission_request ?></a>  </td>
                        <td> <a href="mailto:<?= $request->email_admission_request ?>"><?= $request->email_admission_request ?></a> </td>
                        <td><?= $request->name_program ?></td>
                        <td><?= $request->name_vaction ?></td>
                        <td><?= $request->address_admission_request ?></td>
                        <td><?= $request->marketing_about ?></td>
                        <td>     
                           <button class="viewnotice btn btn-info btn-sm" type="button" data-notice="<?= $request->notice_admission_request?>">
                              <i class="fa fa-search">
                              </i>
                              Voir
                          </button>
                       </td>
                        <td><?= $request->registration_date_admission_request ?></td>
                       


                        <td class="project-actions text-right">

                        <?php if($can_cud):?>
                                <button class="delete btn btn-danger btn-sm" type="button" data-id="<?= $request->id_admission_request ?>">
                                    <i class="fas fa-trash">
                                    </i>
                                    
                                </button>
                                <?php endif?>
                            </td>
                      </tr>
                    <?php endforeach; ?>
                  
                  </tbody>
                  
                </table>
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


  <div class="modal fade" id="modal_view_notice">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Remarque</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p id="descript_notice"></p>
            </div>
            <div class="modal-footer justify-content-between">
                <button  class="btn btn-default" data-dismiss="modal">Fermer</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>


<?php $content = ob_get_clean(); ?>

<?php ob_start();
  include("includes/js/datatable.php");
?>


<script>
    $(document).ready(function() { 
      $('.viewnotice').click(function(e){
        e.preventDefault();
    var notice = $(this).data('notice');

    
     // alert(id); 
      $("#descript_notice").html(notice);

    $('#modal_view_notice').modal('show');
      });
    });
</script>

<script>
   $(document).ready(function() {
 


 $('.delete').click(function(e){
   e.preventDefault();
   var id = $(this).data('id');
 //alert(id); 

 //cm

  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible! Si vous Supprimez cette demande",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-la !'
  }).then((result) => {
  if (result.isConfirmed) {
   $.ajax({
        type: 'POST',
        url:"<?=$this->generatepath('delete-request')?>",
        data: {id:id,deleteRequest:"keke"},
        dataType: 'json',
       beforeSend: function()
            {
              //  $('table').addClass('loading');
         //     table.processing( true );
            },
       success : function(data){
           if (data.code == "0"){
            location.reload();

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