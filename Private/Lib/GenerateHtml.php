<?php
namespace App\Lib;

class GenerateHtml{

    public function getConfirmContactAdmin($name_contact){
     
    return <<<HTML
    <!DOCTYPE html>
    <html lang="fr">
    <head>

      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title>Email Confirmation</title>
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <style>

      @media screen {
        @font-face {
          font-family: 'Source Sans Pro';
          font-style: normal;
          font-weight: 400;
          src: local('Source Sans Pro Regular'), local('SourceSansPro-Regular'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format('woff');
        }
        @font-face {
          font-family: 'Source Sans Pro';
          font-style: normal;
          font-weight: 700;
          src: local('Source Sans Pro Bold'), local('SourceSansPro-Bold'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format('woff');
        }
      }

      body,
      table,
      td,
      a {
        -ms-text-size-adjust: 100%; /* 1 */
        -webkit-text-size-adjust: 100%; /* 2 */
      }
      /**
       * Remove extra space added to tables and cells in Outlook.
       */
      table,
      td {
        mso-table-rspace: 0;
        mso-table-lspace: 0;
      }
      /**
       * Better fluid images in Internet Explorer.
       */
      img {
        -ms-interpolation-mode: bicubic;
      }
      /**
       * Remove blue links for iOS devices.
       */
      a[x-apple-data-detectors] {
        font-family: inherit !important;
        font-size: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
        color: inherit !important;
        text-decoration: none !important;
      }
      /**
       * Fix centering issues in Android 4.4.
       */
      div[style*="margin: 16px 0;"] {
        margin: 0 !important;
      }
      body {
        width: 100% !important;
        height: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
      }
      /**
       * Collapse table borders to avoid space between cells.
       */
      table {
        border-collapse: collapse !important;
      }
      a {
        color: #1a82e2;
      }
      img {
        height: auto;
        line-height: 100%;
        text-decoration: none;
        border: 0;
        outline: none;
      }
      </style>

    </head>
    <body style="background-color: #e9ecef;">

      <!-- start preheader -->
      <div class="preheader" style="display: none; max-width: 0; max-height: 0; overflow: hidden; font-size: 1px; line-height: 1px; color: #fff; opacity: 0;">
        Nous vous remercions sincèrement d'avoir pris le temps de nous contacter via notre formulaire de contact sur notre site. .
      </div>
      <!-- end preheader -->

      <!-- start body -->
      <table border="0" cellpadding="0" cellspacing="0" width="100%">

        <!-- start logo -->
        <tr>
          <td align="center" bgcolor="#e9ecef">
      
            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
              <tr>
                <td align="center" valign="top" style="padding: 36px 24px;">
                  <a href="https://www.blogdesire.com" target="_blank" style="display: inline-block;">
                    <img src="https://eta-edu.org/Public/storage/img/about/Untitled-1.png" alt="Logo" border="0" width="48" style="display: block; width: 48px; max-width: 48px; min-width: 48px;">
                  </a>
                </td>
              </tr>
            </table>
            
          </td>
        </tr>
        <!-- end logo -->

        

        <!-- start copy block -->
        <tr>
          <td align="center" bgcolor="#e9ecef">

            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">

              
              <tr>
                <td align="left" bgcolor="#ffffff" style="padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;">
                  <p style="margin: 0;">Cher(e) $name_contact,</p>
                  <p>Nous avons bien reçu votre message via notre formulaire de contact et nous vous en remercions. Votre demande a été transmise à notre équipe qui la traitera dans les plus brefs délais.</p>
                  <p>Nous comprenons l'importance de votre demande et nous nous efforçons de répondre rapidement. Nous vous recontacterons sous peu avec les informations demandées ou pour vous apporter une assistance supplémentaire.</p>
                  <p>En attendant, n'hésitez pas à consulter notre  <a href="https://eta-edu.org/" target="_blank">site Web</a>   pour obtenir plus d'informations sur nos programmes et nos règlements.</p>
                  <p>Nous vous remercions de votre intérêt pour notre entreprise et nous restons à votre disposition pour toute question ou demande d'assistance supplémentaire.</p>
                  <p>Si vous avez d'autres questions ou si vous avez besoin d'une assistance supplémentaire, n'hésitez pas à nous contacter à l'adresse e-mail ci ou par téléphone au +509 48367589. Nous serons ravis de vous aider.</p>
                  <p>Encore une fois, nous vous remercions de votre intérêt pour notre entreprise et de nous avoir donné l'opportunité de vous servir. Nous vous contacterons dès que possible.</p>
                </td>
              </tr>
              <!-- end copy -->

              <!-- start button -->
              <tr>
                <td align="left" bgcolor="#ffffff">
                  <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                      <td align="center" bgcolor="#ffffff" style="padding: 12px;">
                        <table border="0" cellpadding="0" cellspacing="0">
                          <tr>
                            <td align="center" bgcolor="#1a82e2" style="border-radius: 6px;">
                              <a href="https://eta-edu.org/program/" target="_blank" style="display: inline-block; padding: 16px 36px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; color: #ffffff; text-decoration: none; border-radius: 6px;">Voir nos programmes</a>
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <!-- end button -->

              <!-- start copy -->
              <tr>
                <td align="left" bgcolor="#ffffff" style="padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px; border-bottom: 3px solid #d4dadf">
                  <p style="margin: 0;">Cordialement,<br> ETA | école de technologie avancée </p>
                </td>
              </tr>
              <!-- end copy -->

            </table>
          
          </td>
        </tr>
        <!-- end copy block -->

    

      </table>
      <!-- end body -->

    </body>
    </html>
HTML;
}


    public function getConfirmAdmission($complete_name,$name_program,$name_vaction){
     
    return '
    <!DOCTYPE html>
    <html>
    <head>

      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title>Email Confirmation</title>
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <style type="text/css">

      @media screen {
        @font-face {
          font-family: \'Source Sans Pro\';
          font-style: normal;
          font-weight: 400;
          src: local(\'Source Sans Pro Regular\'), local(\'SourceSansPro-Regular\'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format(\'woff\');
        }
        @font-face {
          font-family: \'Source Sans Pro\';
          font-style: normal;
          font-weight: 700;
          src: local(\'Source Sans Pro Bold\'), local(\'SourceSansPro-Bold\'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format(\'woff\');
        }
      }

      body,
      table,
      td,
      a {
        -ms-text-size-adjust: 100%; /* 1 */
        -webkit-text-size-adjust: 100%; /* 2 */
      }
      /**
       * Remove extra space added to tables and cells in Outlook.
       */
      table,
      td {
        mso-table-rspace: 0pt;
        mso-table-lspace: 0pt;
      }
      /**
       * Better fluid images in Internet Explorer.
       */
      img {
        -ms-interpolation-mode: bicubic;
      }
      /**
       * Remove blue links for iOS devices.
       */
      a[x-apple-data-detectors] {
        font-family: inherit !important;
        font-size: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
        color: inherit !important;
        text-decoration: none !important;
      }
      /**
       * Fix centering issues in Android 4.4.
       */
      div[style*="margin: 16px 0;"] {
        margin: 0 !important;
      }
      body {
        width: 100% !important;
        height: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
      }
      /**
       * Collapse table borders to avoid space between cells.
       */
      table {
        border-collapse: collapse !important;
      }
      a {
        color: #1a82e2;
      }
      img {
        height: auto;
        line-height: 100%;
        text-decoration: none;
        border: 0;
        outline: none;
      }
      </style>

    </head>
    <body style="background-color: #e9ecef;">

      <!-- start preheader -->
      <div class="preheader" style="display: none; max-width: 0; max-height: 0; overflow: hidden; font-size: 1px; line-height: 1px; color: #fff; opacity: 0;">
        Nous vous remercions sincèrement d\'avoir choisir de nous faire part de votre demande au programme.
      </div>
      <!-- end preheader -->

      <!-- start body -->
      <table border="0" cellpadding="0" cellspacing="0" width="100%">

        <!-- start logo -->
        <tr>
          <td align="center" bgcolor="#e9ecef">
      
            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
              <tr>
                <td align="center" valign="top" style="padding: 36px 24px;">
                  <a href="https://www.blogdesire.com" target="_blank" style="display: inline-block;">
                    <img src="https://eta-edu.org/Public/storage/img/about/Untitled-1.png" alt="Logo" border="0" width="48" style="display: block; width: 48px; max-width: 48px; min-width: 48px;">
                  </a>
                </td>
              </tr>
            </table>
            
          </td>
        </tr>
        <!-- end logo -->

        

        <!-- start copy block -->
        <tr>
          <td align="center" bgcolor="#e9ecef">

            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">

            <tr>
            <td align="center" bgcolor="#ffffff" style="padding: 24px; font-family: \'Source Sans Pro\', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;">
              <h2>Confirmation de votre demande d\'admission</h2>
            </td>
          </tr>

              
              <tr>
                <td align="left" bgcolor="#ffffff" style="padding: 24px; font-family: \'Source Sans Pro\', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;">
                  <p style="margin: 0;">Cher(e) '.$complete_name.',</p>

                  <p>Nous tenons à vous remercier d\'avoir soumis votre demande d\'admission à <strong>ETA</strong> . Nous avons bien reçu votre demande et nous sommes ravis de l\'intérêt que vous portez à notre établissement.</p>
                  <p>Nous souhaitons vous rappeler que vous avez fait le choix du programme '.$name_program.' et que vous avez indiqué votre préférence pour la vacation '.$name_vaction.' .</p>
                  <p>Si vous avez des questions supplémentaires concernant le programme ou si vous souhaitez obtenir des informations supplémentaires, n\'hésitez pas à nous contacter en répondant directement à cet e-mail ou en utilisant les coordonnées fournies sur notre site.</p>
                  <p style="margin: 0;">Nous vous contacterons prochainement pour vous fournir tous les détails nécessaires pour votre inscription et nous mettons tout en œuvre pour vous fournir une réponse définitive dans les meilleurs délais. Votre patience est grandement appréciée.</p>
                </td>
              </tr>
              <!-- end copy -->

              <!-- start button -->
              <tr>
                <td align="left" bgcolor="#ffffff">
                  <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                      <td align="center" bgcolor="#ffffff" style="padding: 12px;">
                        <table border="0" cellpadding="0" cellspacing="0">
                          <tr>
                            <td align="center" bgcolor="#1a82e2" style="border-radius: 6px;">
                              <a href="https://eta-edu.org/program/" target="_blank" style="display: inline-block; padding: 16px 36px; font-family: \'Source Sans Pro\', Helvetica, Arial, sans-serif; font-size: 16px; color: #ffffff; text-decoration: none; border-radius: 6px;">Voir nos programmes</a>
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <!-- end button -->

              <!-- start copy -->
              <tr>
                <td align="left" bgcolor="#ffffff" style="padding: 24px; font-family: \'Source Sans Pro\', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px; border-bottom: 3px solid #d4dadf">
                  <p style="margin: 0;">Cordialement,<br> <strong>ETA</strong> | école de technologie avancée </p>
                  <p style="margin: 0;">Téléphone :+509 48 36 7589 / +509 32 28 13 71 </p>
                  <p style="margin: 0;">Email: contact@eta-edu.org / infoetadm@gmail.com</p>
                  <p style="margin: 0;">Adresse: #3, Entrée Delmas 75,Haïti </p>
                </td>
              </tr>
              <!-- end copy -->

            </table>
          
          </td>
        </tr>
        <!-- end copy block -->

    

      </table>
      <!-- end body -->

    </body>
    </html>';
  }

    public function getAdminMessage($name_contact, $message_contact, $email_contact){
        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Email Confirmation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style type="text/css">
        @media screen {
            @font-face {
                font-family: 'Source Sans Pro';
                font-style: normal;
                font-weight: 400;
                src: local('Source Sans Pro Regular'), local('SourceSansPro-Regular'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format('woff');
            }
            @font-face {
                font-family: 'Source Sans Pro';
                font-style: normal;
                font-weight: 700;
                src: local('Source Sans Pro Bold'), local('SourceSansPro-Bold'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format('woff');
            }
        }

        body,
        table,
        td,
        a {
            -ms-text-size-adjust: 100%; /* 1 */
            -webkit-text-size-adjust: 100%; /* 2 */
        }

        /* Le reste du code CSS ici... */

    </style>
</head>
<body style="background-color: #e9ecef;">
    <!-- start preheader -->
    <div class="preheader" style="display: none; max-width: 0; max-height: 0; overflow: hidden; font-size: 1px; line-height: 1px; color: #fff; opacity: 0;">
        Message de $name_contact .
    </div>
    <!-- end preheader -->

    <!-- start body -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%">

        <!-- start logo -->
        <tr>
            <td align="center" bgcolor="#e9ecef">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
                    <tr>
                        <td align="center" valign="top" style="padding: 36px 24px;">
                            <a href="https://www.blogdesire.com" target="_blank" style="display: inline-block;">
                                <img src="https://eta-edu.org/Public/storage/img/about/Untitled-1.png" alt="Logo" border="0" width="48" style="display: block; width: 48px; max-width: 48px; min-width: 48px;">
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- end logo -->

        <!-- start copy block -->
        <tr>
            <td align="center" bgcolor="#e9ecef">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
                    <tr>
                        <td align="left" bgcolor="#ffffff" style="padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;">
                            <p>$name_contact vous a contacté son message est :</p>
                            <p>$message_contact</p>
                            <p>Repondez-lui sur son email : <a href="mailto:$email_contact">$email_contact</a></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- end copy block -->

    </table>
    <!-- end body -->
</body>
</html>
HTML;

        return $html;
    }

    public function getAdminAdmission($complete_name, $name_program, $name_vaction, $tel_admission_request, $email_admission_request, $address_admission_request, $marketing_about, $notice_admission_request){
        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Email Confirmation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style type="text/css">
        @media screen {
            @font-face {
                font-family: 'Source Sans Pro';
                font-style: normal;
                font-weight: 400;
                src: local('Source Sans Pro Regular'), local('SourceSansPro-Regular'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format('woff');
            }
            @font-face {
                font-family: 'Source Sans Pro';
                font-style: normal;
                font-weight: 700;
                src: local('Source Sans Pro Bold'), local('SourceSansPro-Bold'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format('woff');
            }
        }

        /* Le reste du code CSS ici... */

    </style>
</head>
<body style="background-color: #e9ecef;">
    <!-- start preheader -->
    <div class="preheader" style="display: none; max-width: 0; max-height: 0; overflow: hidden; font-size: 1px; line-height:1px; color: #fff; opacity: 0;">
        Nouvelle demande d'admission de la part de $complete_name.
    </div>
    <!-- end preheader -->

    <!-- start body -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%">

        <!-- start logo -->
        <tr>
            <td align="center" bgcolor="#e9ecef">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
                    <tr>
                        <td align="center" valign="top" style="padding: 36px 24px;">
                            <a href="https://www.blogdesire.com" target="_blank" style="display: inline-block;">
                                <img src="https://eta-edu.org/Public/storage/img/about/Untitled-1.png" alt="Logo" border="0" width="48" style="display: block; width: 48px; max-width: 48px; min-width: 48px;">
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- end logo -->

        <!-- start copy block -->
        <tr>
            <td align="center" bgcolor="#e9ecef">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
                    <tr>
                        <td align="left" bgcolor="#ffffff" style="padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;">
                            <h2>Nouvelle demande d'admission</h2>
                            <p style="margin: 0;"><strong>$complete_name</strong> a fait une demande d'admission</p>
                            <p style="margin: 0;">Vacation demandée: $name_vaction</p>
                            <p style="margin: 0;">Programme demandé: $name_program</p>
                            <p style="margin: 0;">Téléphone: $tel_admission_request</p>
                            <p style="margin: 0;">E-mail: $email_admission_request</p>
                            <p style="margin: 0;">Adresse: $address_admission_request</p>
                            <p style="margin: 0;">Entendu parler de ETA par: $marketing_about</p>
                            <p style="margin: 0;">Remarque du postulant: $notice_admission_request</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- end copy block -->

    </table>
    <!-- end body -->
</body>
</html>
HTML;

        return $html;
    }



    public  function Saydate()
  {
      // Convertir l'heure actuelle en heure locale de l'utilisateur en utilisant la fonction date_default_timezone_set()
      date_default_timezone_set('America/Port-au-Prince'); // Remplacez 'Europe/Paris' par le fuseau horaire de l'utilisateur

      // Déterminer si l'heure actuelle est avant ou après midi
      if (date('H:i:s') < date('12:00:00')) {
          $greeting = 'Bonjour';
      } else {
          $greeting = 'Bonsoir';
      }

      // Afficher le message de salutation
      return $greeting;
  }


    public function getConfirmUserAdmin($code,$role,$media):string{
    if($role==="A"){
      $role="administrateur";
    }
    else{
      $role="employé";
    }

    $date=date("Y");

    return <<<HTML
    <!DOCTYPE html>
    <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Code d'accès à l'application</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
            <style>
                body {
                    font-family: Arial, sans-serif;
                }

                table {
                    border-collapse: collapse;
                }

                td {
                    padding: 10px;
                }

                .header {
                    background-color: #007BFF;
                    color: #ffffff;
                    font-size: 24px;
                    font-weight: bold;
                    text-align: center;
                }

                .content {
                    background-color: #ffffff;
                    padding: 40px 30px;
                }

                .message {
                    color: #333333;
                    font-size: 16px;
                }

                .access-code {
                    color: #007BFF;
                    font-size: 24px;
                    font-weight: bold;
                    padding-top: 10px;
                }

                .instructions {
                    color: #333333;
                    font-size: 16px;
                    padding-top: 20px;
                }

                .footer {
                    background-color: #007BFF;
                    padding: 30px;
                    text-align: center;
                    color: #ffffff;
                }

                .social-media {
                    padding: 0 10px;
                    font-size: 20px;
                }
            </style>
        </head>
        <body>
            <table align="center" border="0" cellpadding="0" cellspacing="0" width="600">
                <tr>
                    <td class="header">
                        Code d'accès à l'application web
                    </td>
                </tr>
                <tr>
                    <td class="content">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td class="message">
                                    Cher $role,
                                </td>
                            </tr>
                            <tr>
                                <td class="message">
                                    L'administration ETA vous a accordé l'accès à notre application web. Voici votre code d'accès :
                                </td>
                            </tr>
                            <tr>
                                <td class="access-code">
                                    $code
                                </td>
                            </tr>
                            <tr>
                                <td class="instructions">
                                    Pour accéder à l'application, veuillez entrer ce code lors de la connexion avec cet adresse mail email.
                                </td>
                            </tr>
                            <tr>
                                <td class="instructions">
                                    Si vous avez des questions ou avez besoin d'assistance, n'hésitez pas à contacter l'administration.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="footer">
                        © $date ETA. Tous droits réservés.
                        <span class="social-media">
                            <a href="$media->url_facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                        </span>
                        <span class="social-media">
                            <a href="$media->url_instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </span>
                        <span class="social-media">
                            <a href="$media->url_linkedin">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        </span>
                    </td>
                </tr>
            </table>
        </body>
    </html>
HTML;
  }

    public function getConfirmCodeForgetAdmin($code,$role,$media,$contact) :string{
        if($role==="A"){
            $role="administrateur";
        }
        else{
            $role="employé";
        }

        $date=date("Y");

        return <<<HTML
    <!DOCTYPE html>
    <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Code de réinitialisation de mot de passe ETA</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
            <style>
                body {
                    font-family: Arial, sans-serif;
                }
    
                table {
                    border-collapse: collapse;
                }
    
                td {
                    padding: 10px;
                }
    
                .header {
                    background-color: #007BFF;
                    color: #ffffff;
                    font-size: 24px;
                    font-weight: bold;
                    text-align: center;
                }
    
                .content {
                    background-color: #ffffff;
                    padding: 40px 30px;
                }
    
                .message {
                    color: #333333;
                    font-size: 16px;
                }
    
                .access-code {
                    color: #007BFF;
                    font-size: 24px;
                    font-weight: bold;
                    padding-top: 10px;
                }
    
                .instructions {
                    color: #333333;
                    font-size: 16px;
                    padding-top: 20px;
                }
    
                .footer {
                    background-color: #007BFF;
                    padding: 30px;
                    text-align: center;
                    color: #ffffff;
                }
    
                .social-media {
                    padding: 0 10px;
                    font-size: 20px;
                }
            </style>
        </head>
        <body>
            <table align="center" border="0" cellpadding="0" cellspacing="0" width="600">
                <tr>
                    <td class="header">
                        Code de réinitialisation de mot de passe ETA
                    </td>
                </tr>
                <tr>
                    <td class="content">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td class="message">
                                    Cher $role,
                                </td>
                            </tr>
                            <tr>
                                <td class="message">
                                    Vous avez demandé une réinitialisation de votre mot de passe pour votre compte sur l'application web ETA.
                                     Voici votre code de réinitialisation à six chiffres :
                                </td>
                            </tr>
                            <tr>
                                <td class="access-code">
                                    $code
                                </td>
                            </tr>
                            <tr>
                                <td class="instructions">
                                    Utilisez ce code pour réinitialiser votre mot de passe en suivant les autres étapes.
                                </td>
                            </tr>
                            <tr>
                                <td class="instructions">
                                    Si vous n'avez pas demandé cette réinitialisation de mot de passe ou si vous avez des questions, veuillez nous contacter immédiatement à l'adresse <a href="mailto:$contact->email_domain">$contact->email_domain</a> ou par téléphone au <a href="tel:+$contact->phone">$contact->phone</a>.
                                </td>
                            </tr>
                            <tr>
                                <td class="instructions">
                                    Si vous avez des questions ou avez besoin d'assistance, n'hésitez pas à contacter l'administration.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="footer">
                        © $date ETA. Tous droits réservés.
                        <span class="social-media">
                            <a href="$media->url_facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                        </span>
                        <span class="social-media">
                            <a href="$media->url_instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </span>
                        <span class="social-media">
                            <a href="$media->url_linkedin">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        </span>
                    </td>
                </tr>
            </table>
        </body>
    </html>
    HTML;
    }


}