<?php
$nav='none';
$ul='none';
$titlePage='Page bloquée.  -ETA';
?>

<?php ob_start(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>505 page bloquée</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Acceuil</a></li>
              <li class="breadcrumb-item active">505 page bloquée</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="error-page">
        <h2 class="headline text-warning"> 505</h2>

        <div class="error-content">
          <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oups ! Page bloquée.</h3>

          <p>
          Vous n'avez pas accès a cette page.  
          En attendant, vous pouvez revenir <a href="<?=$this->generatepath('admin')?>">au tableau de bord</a>.
          </p>

          
        </div>
        <!-- /.error-content -->
      </div>
      <!-- /.error-page -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php $content = ob_get_clean(); ?>

<?php require('templates/layout.php') ?>