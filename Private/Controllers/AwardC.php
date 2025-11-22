<?php
namespace App\Controllers;

use App\Models\Award;
use App\Models\Program;
use App\Models\Session;
use App\Controllers\Controller;

class AwardC extends Controller{
    public function listAllAward()
    {
        $programRepository=new Program($this->getDB());

        $allprogram=$programRepository->findAllProgram();

        $sessionRepository=new Session($this->getDB());
        $allsession=$sessionRepository->findAllSession();

        $allvacation=$sessionRepository->listVacation();

        $awardRepository=new Award($this->getDB());

        $allAward=$awardRepository->findAllAward();

        return $this->view('admin.award',compact('allprogram','allsession','allAward','allvacation'));
    }

    public function checkAward(){
        $awardRepository=new Award($this->getDB());
        $id_course_program = trim(htmlspecialchars(strip_tags($_POST['id_course_program'])));
        $id_group_session = trim(htmlspecialchars(strip_tags($_POST['id_group_session'])));
    
        if($id_group_session=='' || $id_course_program==''){
            echo "false";
        }
        else
        {
            $verif=$awardRepository->findAwardByCourseGroup($id_course_program,$id_group_session);
            if($verif!=null){                                           
                echo "false";
            }
            else{
                echo "true";
            }
        }
    }

    function insertAward(){
        $errorMSG = "";
        $errorMSG= $this->verifAward($errorMSG);
    
        if(!empty($errorMSG)){
            echo json_encode(['code'=>404, 'msg'=>$errorMSG]);
        }
        else{
            $result= $this->SaveAward();
            return $this->messageCUD($result,'Palmarès ajouter  avec succès','erreur dans l\'enregistrement');
        }
    }

    function SaveAward(){
        $awardRepository=new Award($this->getDB());
    
        $id_course_program = trim(htmlspecialchars(strip_tags($_POST['id_course_program'])));
        $id_group_session = trim(htmlspecialchars(strip_tags($_POST['id_group_session'])));
        $id_awards= $awardRepository->generateAwardID();
    
        return $awardRepository-> SaveAward([$id_awards,$id_course_program, $id_group_session,$this->currentDate]);
    }

    function searchAwardByCriteria(){
        $id_course_program = trim(htmlspecialchars(strip_tags($_POST['id_course_program'])));
        $id_group_session = trim(htmlspecialchars(strip_tags($_POST['id_group_session'])));
        $awardRepository=new Award($this->getDB());
        $award=$awardRepository->findAwardByCourseGroup($id_course_program,$id_group_session);
        if($award!=null){
            $id_awards=$award->id_awards;
            return $this->messageCUD(true,$id_awards,'',false);
        }
        else{
            return $this->messageCUD(false,'','aucun palmarès a ete enregistrer avec ces critères');
        }
    
    }

    function searchAwardByCode(){
        $id_awards = trim(htmlspecialchars(strip_tags($_POST['id_awards'])));
        $awardRepository=new Award($this->getDB());
        $award=$awardRepository->findAwardById($id_awards);
        if($award!=null){
            $id_awards=$award->id_awards;
            return $this->messageCUD(true,$id_awards,'',false);
        }
        else{
            return $this->messageCUD(false,'','ce code de palmarès n\'existe pas');
        }
    }

    function deleteAward(){
        $id_awards = trim(htmlspecialchars(strip_tags($_POST['id_awards'])));
        $awardRepository=new Award($this->getDB());
        $result=$awardRepository->deleteAward($id_awards);
        return $this->messageCUD($result,'Palmarès supprimer','Palmarès non supprimer');
    }

    function verifAward($errorMSG){
        if (empty($_POST["id_program"])) {
            $errorMSG .= "<li>Sélectionner un programme</li>";
        }
        if (empty($_POST["id_course_program"])) {
            $errorMSG .= "<li>Sélectionner un cours</li>";
        }
        if (empty($_POST["id_session_promo"])) {
            $errorMSG .= "<li>Sélectionner une session</li>";
        }
        if (empty($_POST["id_vacation"])) {
            $errorMSG .= "<li>Sélectionner une vacation </li>";
        }
        if (empty($_POST["id_group_session"])) {
            $errorMSG .= "<li>Sélectionner un groupe</li>";
        }
    
        if(!empty($_POST["id_course_program"]) &&!empty($_POST["id_group_session"]) ){
            $id_course_program = trim(htmlspecialchars(strip_tags($_POST['id_course_program'])));
            $id_group_session = trim(htmlspecialchars(strip_tags($_POST['id_group_session'])));
            $awardRepository=new Award($this->getDB());
            $verif=$awardRepository->findAwardByCourseGroup($id_course_program,$id_group_session);
            if($verif!=null){                                           
                $errorMSG .= "<li>il existe deja un palmares pour ce cours avec ce groupe d'etudiant</li>";
            }
        }
    
        return $errorMSG;
    }
}