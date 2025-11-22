<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $titlePage ?? 'titre' ?></title>
  <link href="<?= STORAGE ?>img/about/IconEtaico.ico" rel="shortcut icon">
  <link href="<?= STORAGE ?>img/about/IconEtaico.ico" rel="apple-touch-icon">



  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?= SCRIPTS ?>plugins/fontawesome-free/css/all.min.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="<?= SCRIPTS ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="<?= SCRIPTS ?>plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?= SCRIPTS ?>plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?= SCRIPTS ?>plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?= SCRIPTS ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <!-- Toastr -->
  <link rel="stylesheet" href="<?= SCRIPTS ?>plugins/toastr/toastr.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?= SCRIPTS ?>plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <?php if (isset($stylesheets)) : ?>
    <?= $stylesheets ?>
  <?php endif; ?>
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= SCRIPTS ?>dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">


    <?php
    include("navbar.php");
    ?>

    <?php
    include("sidebar.php");
    ?>

    <?= $content ?? '' ?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
      <div class="p-3">
        <h5>Title</h5>
        <p>Sidebar content</p>
      </div>
    </aside>
    <!-- /.control-sidebar -->

    <!-- Main Footer -->
    <footer class="main-footer">
      <!-- To the right -->
      <div class="float-right d-none d-sm-inline">
        Créé par <a href="https://kelylaguerre.me/">Kely Kensky Laguerre</a>
      </div>
      <!-- Default to the left -->
      <strong>Copyright &copy; <?php echo date("Y"); ?> <a href="<?= $this->generatepath('client') ?>">ETA</a>.</strong> Tous droits réservés.
    </footer>
  </div>
  <!-- ./wrapper -->

  <!-- REQUIRED SCRIPTS -->

  <!-- jQuery -->
  <script src="<?= SCRIPTS ?>plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="<?= SCRIPTS ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Select2 -->
  <script src="<?= SCRIPTS ?>plugins/select2/js/select2.full.min.js"></script>
  <!-- Bootstrap4 Duallistbox -->
  <script src="<?= SCRIPTS ?>plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
  <!-- InputMask -->
  <script src="<?= SCRIPTS ?>plugins/moment/moment.min.js"></script>
  <script src="<?= SCRIPTS ?>plugins/inputmask/jquery.inputmask.min.js"></script>
  <!-- date-range-picker -->
  <script src="<?= SCRIPTS ?>plugins/daterangepicker/daterangepicker.js"></script>
  <!-- bootstrap color picker -->
  <script src="<?= SCRIPTS ?>plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="<?= SCRIPTS ?>plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>

  <script>
    $(function() {
      //Initialize Select2 Elements
      $('.select2').select2()

      //Initialize Select2 Elements
      $('.select2bs4').select2({
        theme: 'bootstrap4'
      })

      $('[data-mask]').inputmask()

    })
  </script>


  <script src="<?= SCRIPTS ?>plugins/toastr/toastr.min.js"></script>
  <script>
    toastr.options = {
      "closeButton": true,
      "debug": false,
      "newestOnTop": false,
      "progressBar": false,
      "positionClass": "toast-top-center",
      "preventDuplicates": false,
      "onclick": null,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "5000",
      "extendedTimeOut": "1000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
    }
  </script>

  <!-- include the script alertconfirm --><!-- SweetAlert2 -->
  <script src="<?= SCRIPTS ?>plugins/sweetalert2/sweetalert2.min.js"></script>



  <?php
  if (isset($_SESSION['succes'])) {
    $msg = trim(htmlspecialchars(strip_tags($_SESSION['succes'])));

    echo "<script>
   
   toastr.success('" . $msg . "');

   </script>";
    unset($_SESSION['succes']);
  } else {
    // echo "<script>alert('li pa jwenn li ');</script>";
  }
  ?>
  <script src="<?= SCRIPTS ?>dist/js/adminlte.min.js"></script>


  <?php if (isset($scripts)) : ?>
    <?= $scripts ?>
  <?php endif; ?>

  <!-- AdminLTE App -->
</body>

</html>