<?php 
namespace App\Controllers;

use App\Models\Group;
use App\Models\Session;


class SessionC extends Controller{

    public function excecuteListSession()
    {
        $sessionRepository=new Session($this->getDB());
        $allsession=$sessionRepository->findAllSession();
        return $this->view('admin.session',compact('allsession'));
    }

    public function executeSignleSession($id_session_promo)
    {
        $sessionRepository=new Session($this->getDB());
        $session= $sessionRepository->findSessionById($id_session_promo);
        if($session==null){
         header("Location:". $this->generatepath('admin-session'));
        }
        $allvacation=$sessionRepository->listVacation();
        $groupRepository=new Group($this->getDB());
        $allgroup=$groupRepository->findAllGroupBySession($id_session_promo);
       return $this->view('admin.sessionSingle',compact('session','allvacation','allgroup'));
    }

    public function checkSession(){
        $sessionRepository=new Session($this->getDB());

        $start_session = trim(htmlspecialchars(strip_tags($_POST['start_session'])));
        $verif=$sessionRepository->checkSessionExist($start_session);
        if($verif!=null){
            echo "false";
        }
        else{
            echo "true";
        }
    }

    public function viewHtmlGroupSession(){
        $id_session_promo = trim(htmlspecialchars(strip_tags($_POST['id_session_promo'])));
        $id_vacation = trim(htmlspecialchars(strip_tags($_POST['id_vacation'])));
        $groupRepository=new Group($this->getDB());
        $allgroup=$groupRepository->findAllGroupBySessionAndVacation($id_session_promo,$id_vacation);
        $groups='<option value="">Sélectionner</option>';
        foreach($allgroup as $group){
            
            $groups.="<option value='{$group->id_group_session}'>groupe {$group->group_session_number}</option>";
            PHP_EOL;
        }
        echo $groups;
    }

    function addSession()
    {
        $sessionRepository=new Session($this->getDB());
        $start_session = trim(htmlspecialchars(strip_tags($_POST['start_session'])));
        $result=$sessionRepository->saveSession([null,$start_session,$this->currentDate]);
        return $this->messageCUD($result,'Nouvelle session inserer avec succès','');
    }
    
    function deleteSession()
    {
        $sessionRepository=new Session($this->getDB());
        $id_session_promo = trim(htmlspecialchars(strip_tags($_POST['id_session_promo'])));
        $result=$sessionRepository->deleteSession($id_session_promo);
        return $this->messageCUD($result,'Session supprimer avec succès','');
    }

    public function addGroup(){
        $groupRepository=new Group($this->getDB());
       (int) $id_vacation = trim(htmlspecialchars(strip_tags($_POST['id_vacation'])));
       (int) $id_session_promo = trim(htmlspecialchars(strip_tags($_POST['id_session_promo'])));
       (int) $group_session_number=$groupRepository->countGroup($id_session_promo,$id_vacation);
        $group_session_number++;
       $result= $groupRepository->saveGroup($id_session_promo,$id_vacation,$group_session_number);
        return $this->messageCUD($result,'Nouvelle groupe inserer avec succès','');
    }

    function deleteGroup()
    {
        $groupRepository=new Group($this->getDB());
        $id_group_session = trim(htmlspecialchars(strip_tags($_POST['id_group_session'])));
        $result=$groupRepository->deleteGroup($id_group_session);
        return $this->messageCUD($result,'Groupe de session supprimer avec succès','');
    }

}