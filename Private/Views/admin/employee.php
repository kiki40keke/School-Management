<?php
$nav='employee';
$ul='employee';
$titlePage='Liste des employés |ETA';
$allemployee=$params['allemployee'];
?>

<?php ob_start();
  include("includes/css/datatable.php");
?>
<?php $stylesheets = ob_get_clean(); ?>
<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Liste des employés</h1>
            
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Liste des employés</li>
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
             
              <div class="card-body">
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Sexe</th>
                    <th>Fonction</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Etat</th>
                    <th></th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php foreach($allemployee as $employee): ?> 
                    <tr>
                      <th scope="row"><?= $employee->id_emp ?></th>
                      <td><?= $employee->last_name_person ?></td>
                      <td><?= $employee->first_name_person ?></td>
                      <td><?= $employee->sexe_person ?></td>
                      <td><?= $employee->function_emp ?></td>
                      <td> <a href="tel:+509<?= $employee->tel_person ?>">+509<?= $employee->tel_person ?></a>  </td>
                      <td> <a href="mailto:<?= $employee->email_person ?>"><?= $employee->email_person ?></a> </td>
                      <td><?php if($employee->statut_emp==1){ echo 'actif';} else{echo 'passif';} ?> </td>

                        <td class="project-actions text-right">

                            <a class="btn btn-info btn-sm" href="<?=$this->generatepath('admin-employee-single',['id_emp'=>$employee->id_emp])?>">
                              <i class="fa fa-search"></i>Voir plus
                            </a>
                            <?php if($can_cud):?>
                              <button class="deleteemp btn btn-danger btn-sm" type="button" data-id="<?= $employee->id_emp ?>">
                                <i class="fas fa-trash"></i>Supprimer
                              </button>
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
          <!-- /.col-md-6 -->
         
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


<?php $content = ob_get_clean(); ?>

<?php ob_start(); 
include("includes/js/datatable.php");
?>
  
<script>
   $(document).ready(function() {


 $('.deleteemp').click(function(e){
   e.preventDefault();
   var id_emp = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à cet employé(e) seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-employee')?>",
      dataType: "json",
      data: {
        id_emp: id_emp,
        delete_employee: 'delete'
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