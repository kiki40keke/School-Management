<?php
$nav='about';
$ul='team';
$titlePage='L\'administration -ETA';
$alladministrartion=$params['alladministrartion'];
?>
<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Liste Administrateurs</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
              <li class="breadcrumb-item active">Liste Administrateurs</li>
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
                <table id="example2" class="table table-bordered table-hover table-responsive">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Fonction</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Etat</th>
                    <th></th>
                  </tr>
                  </thead>
                  <tbody>

                  <?php foreach($alladministrartion as $administrartion): ?> 
                    <tr>
                      <th scope="row"><?= $administrartion->id_admin ?></th>
                      <td><?= $administrartion->last_name_person ?></td>
                      <td><?= $administrartion->first_name_person ?></td>
                      <td><?= $administrartion->function_admin ?></td>
                      <td> <a href="tel:+509<?= $administrartion->tel_person ?>">+509<?= $administrartion->tel_person ?></a>  </td>
                      <td> <a href="mailto:<?= $administrartion->email_person ?>"><?= $administrartion->email_person ?></a> </td>
                      <td><?php if($administrartion->statut_admin==1){ echo 'actif';} else{echo 'passif';} ?> </td>

                      <td class="project-actions text-right">

                      <a class="btn btn-info btn-sm" href="<?=$this->generatepath('admin-team-single',['id_admin'=>$administrartion->id_admin])?>">
                      <i class="fa fa-search"></i>Voir plus
                      </a>
                          <?php if($can_cud):?>
                              <button class="deleteadm btn btn-danger btn-sm" type="button" data-id="<?= $administrartion->id_admin ?>">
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

<?php
include("modal/modaladministration.php"); 
?>
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>

<!-- Page specific script -->
<script>
  const fileInput = document.getElementById('picture_admin');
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
   $(document).ready(function() {
 


 $('.deleteadm').click(function(e){
   e.preventDefault();
   var id_admin = $(this).data('id');
  //cm
  Swal.fire({
  title: 'Voulez vous vraiment l\'effacer ?',
  text: "Cette Action est Irreversible!tous les autres informations associées à cet admnistrateur(trice) seront supprimé(e)s",
  icon: 'question',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Oui, supprimez-le !'
  }).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
      type: "POST",
      url:"<?=$this->generatepath('delete-team')?>",
      dataType: "json",
      data: {
        id_admin: id_admin,
        delete_administration: 'delete'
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