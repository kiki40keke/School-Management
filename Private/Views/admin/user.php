<?php
$nav = 'user';
$ul = 'all-user';
$alluser = $params['alluser'];
$titlePage = 'Liste des utilisateurs  -ETA';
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
                    <h1 class="m-0">Listes d'utilisateurs</h1>

                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= $this->generatepath('admin') ?>">Accueil</a></li>
                        <li class="breadcrumb-item active">Listes d'utilisateurs</li>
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
                                        <th>Nom complet</th>
                                        <th>Pseudo</th>
                                        <th>Role</th>
                                        <th>Etat</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($alluser as $user) : ?>
                                        <tr>
                                            <th scope="row"><?= $user->id_user ?></th>
                                            <td><?= $user->person_name ?></td>
                                            <td><?= $user->username ?></td>
                                            <td><?= $user->role ?></td>

                                            <td><?php if ($user->statut) {
                                                    echo 'actif';
                                                } else {
                                                    echo 'passif';
                                                } ?> </td>

                                            <td class="project-actions text-right">

                                                <a class="btn btn-info btn-sm" href="<?= $this->generatepath('admin-user-single', ['id_user' => $user->id_user]) ?>">
                                                    <i class="fa fa-search"></i>Voir plus
                                                </a>
                                                <button class="deleteteacher btn btn-danger btn-sm" type="button" data-id="<?= $user->id_user ?>">
                                                    <i class="fas fa-trash">
                                                    </i>
                                                    Supprimer
                                                </button>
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

        $('.deleteteacher').click(function(e) {
            e.preventDefault();
            var id_user = $(this).data('id');
            //cm
            Swal.fire({
                title: 'Voulez vous vraiment l\'effacer ?',
                text: "Cette Action est Irreversible!tous les autres informations associées à ce professeur(e) seront supprimé(e)s",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, supprimez-le !'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "<?= $this->generatepath('delete-user') ?>",
                        dataType: "json",
                        data: {
                            id_user: id_user,
                            delete_teacher: 'delete'
                        },
                        beforeSend: function() {
                            //  $('table').addClass('loading');
                            //     table.processing( true );
                        },
                        success: function(data) {
                                if (data.code == "0") {
                                    location.reload();
                                    //alert(data.msg);
                                } else {
                                    toastr.error(data.msg);
                                }

                            }

                            ,
                        complete: function(data) {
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

<?php $scripts = ob_get_clean(); ?>


<?php require('templates\layout.php') ?>