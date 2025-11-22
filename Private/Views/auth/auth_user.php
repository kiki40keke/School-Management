<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription| EsProduit</title>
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
<body class="hold-transition register-page">
<div class="register-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="<?=$this->generatepath("client")?>" class="h1"><b>ETA</b></a>
    </div>
    <div class="card-body">
    <p class="login-box-msg">S'inscrire en tant que nouveau membre</p>
                <div class="bs-stepper">
                  <div class="bs-stepper-header" role="tablist">
                    <!-- your steps here -->
                    <div class="step" data-target="#email-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="email-part" id="email-part-trigger">
                        <span class="bs-stepper-circle">1</span>
                        <span class="bs-stepper-label"></span>
                      </button>
                    </div>
                    <div class="line"></div>
                    <div class="step" data-target="#code-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="information-part" id="code-part-trigger">
                        <span class="bs-stepper-circle">2</span>
                        <span class="bs-stepper-label"></span>
                      </button>
                    </div>
                    <div class="line"></div>
                    <div class="step" data-target="#information-part">
                      <button type="button" class="step-trigger" role="tab" aria-controls="information-part" id="information-part-trigger">
                        <span class="bs-stepper-circle">3</span>
                        <span class="bs-stepper-label"></span>
                      </button>
                    </div>
                </div>
                  <div class="bs-stepper-content">
                    <!-- your steps content here -->
                    <div id="email-part" class="content" role="tabpanel" aria-labelledby="email-part-trigger">
                    <p class="login-box-msg">Ajoutez l'email</p>
                        <form id="confirmemail">
                      <div class="form-group">
                        <label for="email">Adresse email</label>
                        <input type="email" name="email_person" class="form-control" id="email"  placeholder="Enter email">
                        <input type="hidden" id="emailinverse" name="emailinverse" value="5">
                      </div>
                      
                      <button class="btn btn-primary">Suivant <i class="fa fa-arrow-right"></i></button>
                      </form>
                    </div>
                    <div id="code-part" class="content" role="tabpanel" aria-labelledby="code-part-trigger">
                    <p class="login-box-msg">Entrez le code d'accès reçu de ETA</p>
                        <form id="confirmcode">
                      <div class="form-group">
                        <label for="code">Code</label>
                        <input type="number" name="code" class="form-control" id="code"  placeholder="Code">
                      </div>
                      <input type="hidden" name="email" id="v-email">
                      
                      <button  class="btn btn-primary">Suivant <i class="fa fa-arrow-right"></i></button>
                      </form>
                      <br>
                      <button class="btn btn-primary" onclick="stepper.previous()">Precedent <i class="fa fa-arrow-left"></i></button>
                    </div>

                    <div id="information-part" class="content" role="tabpanel" aria-labelledby="information-part-trigger">
                    <p class="login-box-msg">Entrez Vos Informations Personel</p>
                        <form id="informations">

                      <div class="form-group">
                        <label for="username">Pseudo</label>
                        <input type="text" name="username" class="form-control" id="username"  placeholder="Ex: jsj">
                      </div>
                      <div class="form-group">
                        <label for="password">Mot de Passe</label>
                        <input type="password" name="password" class="form-control" id="password"  placeholder="Code">
                      </div>
                      <div class="form-group">
                        <label for="confirmPassword">Confirmation Mot de Passe</label>
                        <input type="password" name="confirmPassword" class="form-control" id="confirmPassword"  placeholder="Code">
                      </div>
                      <input type="hidden" name="email_person" id="s-email">
                      <input type="hidden" name="autenthifier" value="5">
                      
   
                      <button  class="btn btn-primary"><i id="loaderhide" style="display:none;" class="fas fa-2x fa-sync-alt fa-spin"></i> <span id="loadershow" style="display:block;">Registrer <i class='fa fa-registered'></i></span></button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
      <!-- /.form-box -->
      <a href="<?=$this->generatepath('admin-login') ?>" class="text-center">Je suis déjà membre</a>
  </div><!-- /.card -->
  
</div>
<!-- /.register-box -->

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


<script>

  $(function () {
 


  $('#confirmemail').validate({
    rules: {
        email_person: {
        required: true,
        email: true,
        remote: {
        url: "<?=$this->generatepath('check-register')?>",
        type: "post",
        data: {
          emailinverse: function() {
            return $("#emailinverse").val();
          },
          emailinverse: 'emailinverse'
        }
      }
   
      },
   
    },
    messages: {

        email_person: {
        required: "Veuillez entrer Votre Email de confirmation",
        email: "Format Email Invalide",
        remote:"Email Introuvable Contactez un Administrateur"
      },
      /*
      code: {
        required: "Veuillez entrer votre code confirmation",
        minlength:"Au moins 3 Chiffres",
      },
      */
     
    },
    submitHandler: function (form) {
        var email = $("#email").val();
        $("#v-email").val(email);
   //     var v_email = $("#v-email").val();
        
   //  alert(v_email);
    stepper.next();
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  $('#confirmcode').validate({
    rules: {
    
    
      code: {
        required: true,
        minlength:6,
        maxlength:6,
        remote: {
        url:"<?=$this->generatepath('check-register-code')?>",
        type: "post",
        data: {
            email_person: function() {
            return $("#v-email").val();
          }
        }
       }
      },
    },
    messages: {
      
      code: {
        required: "Veuillez entrer votre code confirmation",
        minlength:"Au moins 3 Chiffres",
        remote:"Code Introuvable"
      },
    
     
    },
    submitHandler: function (form) {
       // var email = $("#email").val();
 
      var v_email = $("#v-email").val();
        $("#s-email").val(v_email);
        
    // alert(v_email);
    stepper.next();
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });


  $('#informations').validate({
    rules: {
        username: {
        required: true,
        minlength:2,
        maxlength: 30,
        remote: {
        url: "<?=$this->generatepath('check-pseudo')?>",
        type: "post"
       },
      },
        password: {
        required: true,
        remote: {
        url: "<?=$this->generatepath('check-password')?>",
        type: "post"
       },
      },
      confirmPassword: {
        required: true,
        equalTo: "#password",
      },
    },
    messages: {
        username: {
        required: "Veuillez entrer Votre Pseudo",
        minlength:"Votre Pseudo doit avoir au moins 2 caracteres",
        maxlength: 'maximum 100 carateres',
        remote:"Ce Pseudo est deja utilise"
      },
        password: {
        required: "Veuillez entrer Votre Mot de Passe",
        remote:"(Au moins 8 caractères,une lettre majuscule, un chiffre et un caractère spécial) est requis"
      },
      confirmPassword: {
        required: "Veuillez Confirmer le Mot de Passe",
        equalTo:"Les Mot de Passe ne sont pas identiques"
      },
    
     
    },
    submitHandler: function (form) {
    //  alert('kio');
      
     // var v_email = $("#s-email").val();
     var form = $('#informations')[0];
 
     // Create an FormData object 
      var formdata = new FormData(form);
 
 
        $.ajax({
            type: "POST",
            url: "<?=$this->generatepath('add-user')?>",
            dataType: "json",
            data:formdata ,
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function()
            {
                // Show image container
                $("#loaderhide").show();
                $("#loadershow").hide();
                $("#informations :input").prop("disabled", true);
               
            },
            success : function(data){
                if (data.code == "0")
                {
                //  $('#signin')[0].reset();
                   // $("#errorsignin").css("display","none");
                  // alert(data.msg);
                 //  alert(data.msg); 
              //toastr.success(data.msg);
              window.location.href="<?=$this->generatepath('admin-login')?>";
                }
               
              
                else {
                    $("#errorsignin").html("<ul>"+data.msg+"</ul>");
                    $("#errorsignin").css("display","block");
                }
                
            },
        complete:function(data){
    // Hide image container
              $("#loaderhide").hide();
                $("#loadershow").show();
    $("#informations :input").prop("disabled", false);

        } 
        });
    
      
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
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

</body>
</html>
