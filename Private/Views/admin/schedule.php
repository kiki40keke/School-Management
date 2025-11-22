<?php
$nav='teacher';
$ul='schedule';
$titlePage='Liste des horaires de cours | ETA';
$Lundi=$params['Lundi'];
$Mardi=$params['Mardi'];
$Mercredi=$params['Mercredi'];
$Jeudi=$params['Jeudi'];
$Vendredi=$params['Vendredi'];
$Samedi=$params['Samedi'];
$Dimanche=$params['Dimanche'];
$allDay=$params['allDay'];
?>

<?php ob_start(); ?>

      <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Liste des horaires</h1>
            
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="<?=$this->generatepath('admin')?>">Accueil</a></li>
                 <li class="breadcrumb-item active">Liste des horaires</li>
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

            
            <div class="card card-primary card-outline card-tabs">
              <div class="card-header p-0 pt-1 border-bottom-0">
                <ul class="nav nav-tabs" id="custom-tabs-three-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-three-lundi-tab" data-toggle="pill" href="#custom-tabs-three-lundi" role="tab" aria-controls="custom-tabs-three-lundi" aria-selected="true">Lundi</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-three-mardi-tab" data-toggle="pill" href="#custom-tabs-three-mardi" role="tab" aria-controls="custom-tabs-three-mardi" aria-selected="false">Mardi</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-three-mercredi-tab" data-toggle="pill" href="#custom-tabs-three-mercredi" role="tab" aria-controls="custom-tabs-three-mercredi" aria-selected="false">Mercredi</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-three-jeudi-tab" data-toggle="pill" href="#custom-tabs-three-jeudi" role="tab" aria-controls="custom-tabs-three-jeudi" aria-selected="false">Jeudi</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-three-vendredi-tab" data-toggle="pill" href="#custom-tabs-three-vendredi" role="tab" aria-controls="custom-tabs-three-vendredi" aria-selected="false">Vendredi</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-three-samedi-tab" data-toggle="pill" href="#custom-tabs-three-samedi" role="tab" aria-controls="custom-tabs-three-samedi" aria-selected="false">Samedi</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-three-dimanche-tab" data-toggle="pill" href="#custom-tabs-three-dimanche" role="tab" aria-controls="custom-tabs-three-dimanche" aria-selected="false">Dimanche</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-three-all-tab" data-toggle="pill" href="#custom-tabs-three-all" role="tab" aria-controls="custom-tabs-three-all" aria-selected="false">Tous</a>
                  </li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content" id="custom-tabs-three-tabContent">
                  <div class="tab-pane fade show active" id="custom-tabs-three-lundi" role="tabpanel" aria-labelledby="custom-tabs-three-lundi-tab">
                        <div class="card">
                       
                            <div class="card-body p-0">
                                <table class="table table-striped table-responsive">
                                <thead>
                                    <tr>
                                        <th scope="col">Cours</th>
                                        <th scope="col">Salle </th>
                                        <th scope="col">Intervalle </th>
                                        <th scope="col">Professeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($Lundi as $lundi): ?> 
                                    <tr>
                                        <th scope="row"><?= $lundi->name_course ?></th>
                                        <td><?= $lundi->name_classroom ?></td>
                                        <td><?= $lundi->time_interval ?></td>
                                        <td><?= $lundi->teacher_name ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                        
                                </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-three-mardi" role="tabpanel" aria-labelledby="custom-tabs-three-mardi-tab">
                        <div class="card">
                       
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Cours</th>
                                        <th scope="col">Salle </th>
                                        <th scope="col">Intervalle </th>
                                        <th scope="col">Professeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($Mardi as $mardi): ?> 
                                    <tr>
                                        <th scope="row"><?= $mardi->name_course ?></th>
                                        <td><?= $mardi->name_classroom ?></td>
                                        <td><?= $mardi->time_interval ?></td>
                                        <td><?= $mardi->teacher_name ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                        
                                </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-three-mercredi" role="tabpanel" aria-labelledby="custom-tabs-three-mercredi-tab">
                        <div class="card">
                            
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Cours</th>
                                        <th scope="col">Salle </th>
                                        <th scope="col">Intervalle </th>
                                        <th scope="col">Professeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($Mercredi as $mercredi): ?> 
                                    <tr>
                                        <th scope="row"><?= $mercredi->name_course ?></th>
                                        <td><?= $mercredi->name_classroom ?></td>
                                        <td><?= $mercredi->time_interval ?></td>
                                        <td><?= $mercredi->teacher_name ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                        
                                </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-three-jeudi" role="tabpanel" aria-labelledby="custom-tabs-three-jeudi-tab">
                        <div class="card">
                            
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Cours</th>
                                        <th scope="col">Salle </th>
                                        <th scope="col">Intervalle </th>
                                        <th scope="col">Professeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($Jeudi as $jeudi): ?> 
                                    <tr>
                                        <th scope="row"><?= $jeudi->name_course ?></th>
                                        <td><?= $jeudi->name_classroom ?></td>
                                        <td><?= $jeudi->time_interval ?></td>
                                        <td><?= $jeudi->teacher_name ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                        
                                </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-three-vendredi" role="tabpanel" aria-labelledby="custom-tabs-three-vendredi-tab">
                        <div class="card">
                            
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Cours</th>
                                        <th scope="col">Salle </th>
                                        <th scope="col">Intervalle </th>
                                        <th scope="col">Professeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($Vendredi as $vendredi): ?> 
                                    <tr>
                                        <th scope="row"><?= $vendredi->name_course ?></th>
                                        <td><?= $vendredi->name_classroom ?></td>
                                        <td><?= $vendredi->time_interval ?></td>
                                        <td><?= $vendredi->teacher_name ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                        
                                </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-three-samedi" role="tabpanel" aria-labelledby="custom-tabs-three-samedi-tab">
                        <div class="card">
                            
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Cours</th>
                                        <th scope="col">Salle </th>
                                        <th scope="col">Intervalle </th>
                                        <th scope="col">Professeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($Samedi as $samedi): ?> 
                                    <tr>
                                        <th scope="row"><?= $samedi->name_course ?></th>
                                        <td><?= $samedi->name_classroom ?></td>
                                        <td><?= $samedi->time_interval ?></td>
                                        <td><?= $samedi->teacher_name ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                        
                                </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-three-dimanche" role="tabpanel" aria-labelledby="custom-tabs-three-dimanche-tab">
                        <div class="card">
                            
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Cours</th>
                                        <th scope="col">Salle </th>
                                        <th scope="col">Intervalle </th>
                                        <th scope="col">Professeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($Dimanche as $dimanche): ?> 
                                    <tr>
                                        <th scope="row"><?= $dimanche->name_course ?></th>
                                        <td><?= $dimanche->name_classroom ?></td>
                                        <td><?= $dimanche->time_interval ?></td>
                                        <td><?= $dimanche->teacher_name ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                        
                                </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                  </div>
                  
                  <div class="tab-pane fade" id="custom-tabs-three-all" role="tabpanel" aria-labelledby="custom-tabs-three-all-tab">
                        <div class="card">
                            
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Cours</th>
                                        <th scope="col">Salle </th>
                                        <th scope="col">Jours </th>
                                        <th scope="col">Intervalle </th>
                                        <th scope="col">Professeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($allDay as $day): ?> 
                                    <tr>
                                        <th scope="row"><?= $day->name_course ?></th>
                                        <td><?= $day->name_classroom ?></td>
                                        <td><?= $day->day_of_week ?></td>
                                        <td><?= $day->time_interval ?></td>
                                        <td><?= $day->teacher_name ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                        
                                </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                  </div>
                </div>
              </div>
              <!-- /.card -->
            </div>
          </div>
           
          

        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php $content = ob_get_clean(); ?>

<?php require('templates/layout.php') ?>