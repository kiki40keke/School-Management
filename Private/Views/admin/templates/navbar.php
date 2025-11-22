<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?=$this->generatepath('admin')?>" class="nav-link">Accueil</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?=$this->generatepath('client')?>" class="nav-link">Voir le site</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fa fa-user nav-icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-header"><?=$username??''?></span>
                <div class="dropdown-divider"></div>
                <a href="<?=$this->generatepath('admin-user')?>" class="dropdown-item">
                    <i class="fas fa-user nav-icon"></i> &nbsp; Modifier Mon Compte
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?=$this->generatepath('logout-user')?>" class="dropdown-item dropdown-footer"><i class="fa fa-fw fa-power-off"></i> Deconnecter</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

    </ul>
</nav>
<!-- /.navbar -->