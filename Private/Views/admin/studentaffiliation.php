<?php
$nav='student';
$ul='affiliation';
$allstudent=$params['allstudent'];
$titlePage='Liste des affiliation etudiants  -ETA';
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
            <h1 class="m-0">Liste des etudiants avec leur affiliation</h1>

          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Etudiants</li>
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
                    <th>#</th>
                    <th>Nom Complet</th>
                    <th>Programme</th>
                    <th>Session</th>
                    <th>Vacation</th>
                    <th>Groupe</th>
                    <th>Etat</th>
                    <th>Date Affiliation</th>
                    <th></th>
                  </tr>
                  </thead>
                  <tbody>

                    <?php foreach($allstudent as $student): ?> 
                      <tr>
                        <th scope="row"><?= $student->id_student ?></th>
                        <td><?= $student->student_name ?></td>
                        <td><?= $student->name_program ?></td>
                        <td><?= $student->start_session ?></td>
                        <td><?= $student->name_vaction ?></td>
                        <td><?= $student->group_session_number ?></td>

                        
                        <td><?php if($student->enabled_student==1){ echo 'actif';} else{echo 'suspendu';} ?> </td>
                        <td><?= $student->registration_date_affiliation ?></td>


                        <td class="project-actions text-right">

                        <a class="btn btn-info btn-sm" href="<?=$this->generatepath('admin-student-single',['id_student'=>$student->id_student])?>">
                        <i class="fa fa-search"></i>Voir plus
                        </a>
                        <?php if($can_cud):?>
                                <button class="deleteaff btn btn-danger btn-sm" type="button" data-id="<?= $student->id_affiliation_student ?>">
                                    <i class="fas fa-trash">
                                    </i>
                                    Supprimer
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
 


 $('.deleteaff').click(function(e){
   e.preventDefault();
   var id_affiliation_student = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!les notes associées à cette affiliation seront supprimées",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:  BASE_URL + "api/student/",
      dataType: "json",
      data: {
        id_affiliation_student: id_affiliation_student,
        delete_affiliation: 'delete'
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