<?php
namespace App\Controllers;

use App\Lib\Mail;
use App\Models\About;
use App\Lib\GenerateHtml;
use App\Lib\FileManagement;
use App\Models\Testimonial;
use App\Models\Administration;
use App\Controllers\Controller;

class AboutC extends Controller{
    public function viewAboutAdmin(){
        $aboutRepository=new About($this->getDB());

        $about=$aboutRepository->viewAbout();

        $contact=$aboutRepository->viewContact();

        $socialmedia=$aboutRepository->viewSocialMedia();

        return $this->view('admin.about',compact('about','contact','socialmedia'));
    }

    public function viewAboutClient(){
        $aboutRepository=new About($this->getDB());
        $about=$aboutRepository->viewAbout();

        $AdministrationRepository=new Administration($this->getDB());
        $alladministrartion=$AdministrationRepository->findAllAdministration();

        $testimonialRepository=new Testimonial($this->getDB());
        $alltestimonials=$testimonialRepository->viewTestimonials();

        return $this->view('client.about',compact('about','alladministrartion','alltestimonials'));
    }

    public function viewContact()  {
        $aboutRepository=new About($this->getDB());
        $about=$aboutRepository->viewAbout();
        return $this->view('client.contact',compact('about'));
    }

    public function viewSearch(){
        return $this->view('client.search');
    }


    public function updateObjective(){
        $objective = trim($_POST['objective']);
        $aboutRepository=new About($this->getDB());
        $verif=$aboutRepository->updateObjective($objective);
        return $this->messageCUD($verif,'Objectif modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    public function updateVision(){
        $vision = trim($_POST['vision']);
        $aboutRepository=new About($this->getDB());
        $verif=$aboutRepository->updateVision($vision);
        return $this->messageCUD($verif,'Vision modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    public function updateMission(){
        $aboutRepository=new About($this->getDB());
        $mission = trim($_POST['mission']);
        $verif=$aboutRepository->updateMission($mission);
        return $this->messageCUD($verif,'Mission modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    public function updatePresentation(){
        $aboutRepository=new About($this->getDB());
        $presentation = trim($_POST['presentation']);
        if (empty($_FILES["image_presentation"]["tmp_name"])) {
            $image_presentation = trim($_POST['v_image_presentation']);
          }
          else{
            $number=rand(100,999999);
            $FileManagement=new FileManagement();
            $image_presentation=$FileManagement->replaceFile($_POST['v_image_presentation'],$_FILES['image_presentation'],$number.'presentation');
        }

        $verif=$aboutRepository->updatePresentation($presentation,$image_presentation);
        return $this->messageCUD($verif,'Présentation modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    public function updatePhilosophy(){
        $aboutRepository=new About($this->getDB());
        $philosophy = trim($_POST['philosophy']);
        if (empty($_FILES["image_philosophie"]["tmp_name"])) {
            $image_philosophie = trim($_POST['v_image_philosophie']);
        }
        else{
            $number=rand(100,999999);
            $FileManagement=new FileManagement();
            $image_philosophie=$FileManagement->replaceFile($_POST['v_image_philosophie'],$_FILES['image_philosophie'],$number.'philosophie');
        }
        $verif=$aboutRepository->updatePhilosophy($philosophy,$image_philosophie);
        return $this->messageCUD($verif,'Philisophie modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    public function updateContact(){
        $aboutRepository=new About($this->getDB());
        $phone = trim(htmlspecialchars(strip_tags($_POST['phone'])));
        $segond_phone = trim(htmlspecialchars(strip_tags($_POST['segond_phone'])));
        $email_domain = trim(htmlspecialchars(strip_tags($_POST['email_domain'])));
        $email_gmail = trim(htmlspecialchars(strip_tags($_POST['email_gmail'])));
        $adress = trim(htmlspecialchars(strip_tags($_POST['adress'])));

        $verif=$aboutRepository->updateContact($phone,$segond_phone,$email_domain,$email_gmail,$adress);
        return $this->messageCUD($verif,'Moyen de contact modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    public function updateSocialmedia(){
        $aboutRepository=new About($this->getDB());
        $url_facebook = trim(htmlspecialchars(strip_tags($_POST['url_facebook'])));
        $url_instagram = trim(htmlspecialchars(strip_tags($_POST['url_instagram'])));
        $url_twitter = trim(htmlspecialchars(strip_tags($_POST['url_twitter'])));
        $url_linkedin = trim(htmlspecialchars(strip_tags($_POST['url_linkedin'])));
        $url_youtube = trim(htmlspecialchars(strip_tags($_POST['url_youtube'])));
        $url_github = trim(htmlspecialchars(strip_tags($_POST['url_github'])));
        $url_vimeo = trim(htmlspecialchars(strip_tags($_POST['url_vimeo'])));

        $verif=$aboutRepository->updateSocialMedia($url_facebook,$url_instagram,$url_twitter,$url_linkedin,$url_youtube,$url_github,$url_vimeo);
        return $this->messageCUD($verif,'Réseaux sociaux modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    public function manageMessageContact()
    {
        //$this->messageCUD(true,'Merci d\'avoir contacter ETA nous vous repondrons  par votre courier','');

        $name_contact = trim(htmlspecialchars(strip_tags($_POST['name_contact'])));
        $email_contact = trim(htmlspecialchars(strip_tags($_POST['email_contact'])));
        $message_contact = trim(htmlspecialchars(strip_tags($_POST['message_contact'])));
    
        $mailRepository=new Mail();
        $generateHtml=new GenerateHtml();
        $subject_admin='Un message de '.$name_contact;
        $body_admin=$generateHtml->getAdminMessage($name_contact,$message_contact,$email_contact);
        
        $confirm_subject = "Confirmation de réception de votre message";
        $confirm_body =$generateHtml->getConfirmContactAdmin($name_contact);
    
        $cc_email = array(
            'laguerrekelly.k@gmail.com',
            'contact@eta-edu.org'
        );
    
       // $cc_email='laguerrekelly.k@gmail.com';
        
       $result= $mailRepository->sendMailByCustomer($confirm_subject,$confirm_body,$email_contact);
     
        $mailRepository->sendMailByAdmin($subject_admin, $body_admin,$email_contact,$name_contact,$cc_email);

       // $this->Redirection($this->generatepath("client"));
       // $this->messageCUD(true,'Merci d\'avoir contacter ETA nous vous repondrons  par votre courier','');


    }

}