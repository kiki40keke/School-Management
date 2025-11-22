<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion| ETA</title>
    <link href="<?=STORAGE?>img/about/IconEtaico.ico" rel="shortcut icon">
    <link href="<?=STORAGE?>img/about/IconEtaico.ico"  rel="apple-touch-icon">
    <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=SCRIPTS?>plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?=SCRIPTS?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=SCRIPTS?>dist/css/adminlte.min.css">
   <!-- BS Stepper -->
   <link rel="stylesheet" href="<?=SCRIPTS?>plugins/bs-stepper/css/bs-stepper.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="<?=$this->generatepath("client")?>" class="h1"><b>ETA</b></a>
    </div>
    <div class="card-body">
       <p class="login-box-msg">Connectez-vous pour commencer votre session</p>
       <div class="bs-stepper">
                  <div class="bs-stepper-header" role="tablist">
                    <!-- your steps here -->
                    <div class="step" data-target="#logins-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="logins-part" id="logins-part-trigger">
                        <span class="bs-stepper-circle">1</span>
                      </button>
                    </div>
                    <div class="line"></div>
                    <div class="step" data-target="#information-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="information-part" id="information-part-trigger">
                        <span class="bs-stepper-circle">2</span>
                      </button>
                    </div>
                  </div>
                  <div class="bs-stepper-content">
                    <!-- your steps content here -->
                    <div id="logins-part" class="content" role="tabpanel" aria-labelledby="logins-part-trigger">
                      <form id="verifemail">
                     <div class="input-group mb-3">
                     <input type="text" class="form-control" id="email" name="username" placeholder="Pseudo">
                       <div class="input-group-append">

                             <span class="input-group-text">@</span>

                       </div>
                     </div>
                      <button class="btn btn-primary">Suivant</button>
                      </form>
                    </div>
                    <div id="information-part" class="content" role="tabpanel" aria-labelledby="information-part-trigger">
                       <form id="signin">
                       <div class="input-group mb-3">
                        <input type="hidden" name="username" id="v-email">
                           <input type="password" class="form-control" name="password" placeholder="mot de passe">
                           <div class="input-group-append">
                          <div class="input-group-text">
                           <span class="fas fa-lock"></span>
                          </div>
                           </div>
                        </div>
                        <div class="row">
                             <div class="col-8">
                       <div class="icheck-primary">

                         <input type="hidden" name="login" value="5">
                         <input type="hidden" id="emailinverse" name="emailinverse" value="5">
                           </div>
                         </div>
                        <!-- /.col -->
                           <div class="col-4">
            
                              </div>
                        <!-- /.col -->
                         </div>
                         <div class="social-auth-links text-center mt-2 mb-3">
                          <div class="alert alert-danger display-error"style="display: none" ></div>
                          <button type="submit" class="btn btn-block btn-primary">
                          <i id="loaderhide" style="display:none;" class="fas fa-2x fa-sync-alt fa-spin"></i> <span id="loadershow" style="display:block;">Connexion</span>

                             </button>
                           </div>
   
                        
                         </form>
                         <button class="btn btn-primary" onclick="stepper.previous()">Précédent</button>
                    </div>
                  </div>
                </div>
      <!-- /.social-auth-links -->

      <p class="mb-1">
        <a href="<?=$this->generatepath('admin-forgot') ?>">J'ai oublié mon mot de passe</a>
      </p>
      <p class="mb-0">
        <a href="<?=$this->generatepath('admin-auth') ?>" class="text-center">S'inscrire en tant que nouveau membre</a>
      </p>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="<?=SCRIPTS?>plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?=SCRIPTS?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?=SCRIPTS?>dist/js/adminlte.min.js"></script>
<!-- BS-Stepper -->
<script src="<?=SCRIPTS?>plugins/bs-stepper/js/bs-stepper.min.js"></script>
<!-- jquery-validation -->
<script src="<?=SCRIPTS?>plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jquery-validation/additional-methods.min.js"></script>
<script>
    // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  })
</script>
</body>
</html>

<script>
       var response=true;
       var response1=true;
  $(function () {
    $('#verifemail').validate({
          rules: {
              username: {
        required: true,
        remote: {
        url: "<?=$this->generatepath('check-pseudo')?>",
        type: "post",
        data: {
            pseudoinverse: function() {
            return $("#emailinverse").val();
          }
        }
      }
      },

      },
      messages: {
          username: {
        required: "Veuillez entrer un pseudo",
        remote:"Pseudo Introuvable Contactez un Administrateur"
      },
    },
    submitHandler: function (form) {   
   // alert('kkkk');
   var email = $("#email").val();
        $("#v-email").val(email);
    stepper.next();
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.input-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
  $('#signin').validate({
    rules: {
        password: {
        required: true,
        minlength:8,
        remote: {
        url: "<?=$this->generatepath('login-user')?>",
        type: "post",
        data: {
            username: function() {
            return $("#v-email").val();
          }
        }
      }
      },
    },
    messages: {
        password: {
        required: "Veuillez entrer un mot de passe",
        minlength:"Au moins 8 Caracteres",
        remote:"Mot de Passe Incorrect ou vous etes bloquer"
      },
     
    },
    submitHandler: function (form) {
        window.location.href="<?=$this->generatepath('admin')?>";
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.input-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>
