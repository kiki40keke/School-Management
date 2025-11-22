<?php
global $nav;
$nav = 'home';
$ul = 'home';
$titlePage = 'Ecole de technologie avancee';
$link = $this->getGetLinks();
//var_dump($link);
//die();
?>
<?php ob_start(); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Tableau de bord</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= $this->generatepath('admin') ?>">Accueil</a></li>
            <li class="breadcrumb-item active">Tableau de bord</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <h5 class="mb-2 mt-4">Statistique ETA</h5>
      <div class="row">
        <div class="col-lg-3 col-6">
          <!-- small card -->
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $params['program'] ?? '' ?></h3>

              <p>Programmes</p>
            </div>
            <div class="icon">
              <i class="fas fa-book"></i>
            </div>
            <a href="<?= $this->generatepath('admin-program') ?>" class="small-box-footer">
              Plus d'informations <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small card -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $params['teacher'] ?? '' ?></h3>

              <p>Professeur</p>
            </div>
            <div class="icon">
              <i class="fas fa-user"></i>
            </div>
            <a href="<?= $this->generatepath('admin-teacher') ?>" class="small-box-footer">
              Plus d'informations <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small card -->
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $params['student'] ?? '' ?></h3>

              <p>Etudiants</p>
            </div>
            <div class="icon">
              <i class="fas fa-user-plus"></i>
            </div>
            <a href="<?= $this->generatepath('admin-student') ?>" class="small-box-footer">
              Plus d'informations <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small card -->
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= $params['requestStudent'] ?? '' ?></h3>

              <p>Demande d'admissions</p>
            </div>
            <div class="icon">
              <i class="fas fa-chart-pie"></i>
            </div>
            <a href="<?= $this->generatepath('admin-student-admission') ?>" class="small-box-footer">
              Plus d'informations<i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php $content = ob_get_clean(); ?>

<?php require('templates/layout.php') ?>