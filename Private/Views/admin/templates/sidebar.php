<?php
include 'sidebarmenu.php';
?>

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?=$this->generatepath('admin') ?>" class="brand-link">
      <img src="<?=STORAGE?>img/about/IconEta-01.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">ETA</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img
                  <?php if($pictureUser===null): ?>
                  src="<?=STORAGE?>img/about/default-avatar.webp"
                  <?php else :?>
                  src="<?=STORAGE.$pictureUser?>"
                    <?php endif;?>

                  class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?=$personName??''?></a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

               <?php
           
            foreach (MENUS as $menu) {
             echo $this->generateMenus($nav??'none', $ul??'none', $menu['mainMenuLink'], $menu['mainMenuTitle'], $menu['mainMenuActive'], $menu['mainIcon'], $menu['menuItems'] ?? array());
            }
            ?>



          
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>