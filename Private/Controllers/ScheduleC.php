<?php
namespace App\Controllers;

use App\Models\Group;
use App\Models\Course;
use App\Models\Program;
use App\Models\Session;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\Classroom;
use App\Controllers\Controller;

class  ScheduleC extends Controller{
    public function listAllAssignement()
    {   
        $Teacher=new Teacher($this->getDB());
        $allteacher=$Teacher->findAllTeacherEnabled();

        $program=new Program($this->getDB());
        $allprogram=$program->findAllProgram();

        $session=new Session($this->getDB());
        $allsession=$session->findAllSession();
        $allvacation=$session->listVacation();

        $classroom=new Classroom($this->getDB());
        $allClassroom=$classroom->findAllClassroom();

        $Schedule=new Schedule($this->getDB());
        $allaffiliation=$Schedule->findAllAffiliation();

        return $this->view('admin.assignement',compact('allteacher','allprogram','allsession','allvacation','allClassroom','allaffiliation'));
    }

    public function listSchedule()
    {
        $Schedule=new Schedule($this->getDB());
        $Lundi=$Schedule->findAllSheduleByDay('Lundi');
        $Mardi=$Schedule->findAllSheduleByDay('Mardi');
        $Mercredi=$Schedule->findAllSheduleByDay('Mercredi');
        $Jeudi=$Schedule->findAllSheduleByDay('Jeudi');
        $Vendredi=$Schedule->findAllSheduleByDay('Vendredi');
        $Samedi=$Schedule->findAllSheduleByDay('Samedi');
        $Dimanche=$Schedule->findAllSheduleByDay('Dimanche');
        $allDay=$Schedule->findAllSchedule();

        return $this->view('admin.schedule',compact('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche','allDay'));
    }

    function insertAffiliation(){
        $errorMSG = "";
        $errorMSG= $this->verifAffiliation($errorMSG);
    
        if(!empty($errorMSG)){
           return $this->messageCUD(false,'',$errorMSG);
        }
        else{
            $result= $this->addAffiliation();
            return $this->messageCUD($result,'Cours affilier  avec succès','erreur dans l\'enregistrement');
        }
    }

    function addAffiliation(){
        $id_course_program = trim(htmlspecialchars(strip_tags($_POST['id_course_program'])));
        $id_group_session = trim(htmlspecialchars(strip_tags($_POST['id_group_session'])));
        $id_teacher = trim(htmlspecialchars(strip_tags($_POST['id_teacher'])));
    
        $scheduleRepository=new Schedule($this->getDB());
        return  $scheduleRepository->saveAffiliationCourse([null,$id_teacher, $id_course_program, $id_group_session,$this->currentDate]);
    }

    function verifAffiliation($errorMSG){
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
        if (empty($_POST["id_teacher"])) {
            $errorMSG .= "<li>Sélectionner un professeur</li>";
        }
    
        return $errorMSG;
    }

    function deleteAffiliation()
    {
        $id_affiliate = trim(htmlspecialchars(strip_tags($_POST['id_affiliate'])));

        $scheduleRepository=new Schedule($this->getDB());

        $result=$scheduleRepository->deleteAffiliation($id_affiliate);
        return $this->messageCUD($result,'Affiliation supprimer avec succès','');
    }

    public function checkAffiliation() 
    {
        $id_course_program = isset($_POST['id_course_program']) ?  trim(htmlspecialchars($_POST['id_course_program'], ENT_QUOTES, 'UTF-8')) : '';
        $v_id_course = isset($_POST['v_id_course']) ?  trim(htmlspecialchars($_POST['v_id_course'], ENT_QUOTES, 'UTF-8')) : '';
        $id_group_session = isset($_POST['id_group_session']) ?  trim(htmlspecialchars($_POST['id_group_session'], ENT_QUOTES, 'UTF-8')) : '';

    
        if ($id_course_program === $v_id_course) {
            echo "true";
            return;
        }
    
        $scheduleRepository=new Schedule($this->getDB());
        $verif=$scheduleRepository->checkAffiliationExist($id_group_session,$id_course_program);
    
        if ($verif !== null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    function insertSchedule(){
        $errorMSG = "";
    
        $errorMSG= $this->verifSchedule($errorMSG);
    
        if(!empty($errorMSG)){
            return $this->messageCUD(false,'',$errorMSG);
        }
        else{
    
            $errorMSG= $this->checkExistSchedule($errorMSG);
            if(!empty($errorMSG)){
                return $this->messageCUD(false,'',$errorMSG);
            }
            else
            {
                $result= $this->addSchedule();
                return $this->messageCUD($result,'Horaire enregistrer  avec succès','erreur dans l\'enregistrement');
            }   
        }
    
    }

    function addSchedule(){
        $id_affiliate = trim(htmlspecialchars(strip_tags($_POST['id_affiliate'])));
        $id_classroom = trim(htmlspecialchars(strip_tags($_POST['id_classroom'])));
        $day_of_week = trim(htmlspecialchars(strip_tags($_POST['day_of_week'])));
        $start_time = trim(htmlspecialchars(strip_tags($_POST['start_time'])));
        $end_time = trim(htmlspecialchars(strip_tags($_POST['end_time'])));
    
        $scheduleRepository=new Schedule($this->getDB());
        return  $scheduleRepository->saveSchedule([null,$id_affiliate,$id_classroom,$day_of_week,$start_time,$end_time,$this->currentDate]);
    }

    function verifSchedule($errorMSG) {
        if (empty($_POST["id_classroom"])) {
            $errorMSG .= "<li>Sélectionner une salle de classe</li>";
        }
    
        if (empty($_POST["day_of_week"])) {
            $errorMSG .= "<li>Sélectionner un jour dans la semaine</li>";
        }
    
        if (empty($_POST["start_time"])) {
            $errorMSG .= "<li>Donner l'heure de début</li>";
        } else {
            $start_time = $_POST["start_time"];
            if (!preg_match("/^(0[7-9]|1[0-9]|2[0]):[0-5][0-9]$/", $start_time)) {
                $errorMSG .= "<li>L'heure de début n'est pas au format valide (HH:MM)</li>";
            }
        }
        
        if (empty($_POST["end_time"])) {
            $errorMSG .= "<li>Donner l'heure de fin</li>";
        } else {
            $end_time = $_POST["end_time"];
            if (!preg_match("/^(0[7-9]|1[0-9]|2[0]):[0-5][0-9]$/", $end_time)) {
                $errorMSG .= "<li>L'heure de fin n'est pas au format valide (HH:MM)</li>";
            }
        }
        
        if (!empty($_POST["start_time"]) && !empty($_POST["end_time"])) {
            $start_time = $_POST["start_time"];
            $end_time = $_POST["end_time"];
        
            $start_time_obj = \DateTime::createFromFormat('H:i', $start_time);
            $end_time_obj = \DateTime::createFromFormat('H:i', $end_time);
        
            if ($start_time_obj === false || $end_time_obj === false) {
                $errorMSG .= "<li>Les heures de début et de fin ne sont pas au format valide (HH:MM)</li>";
            } 
            else {
                $min_time = \DateTime::createFromFormat('H:i', '07:00');
                $max_time = \DateTime::createFromFormat('H:i', '20:00');
        
                if ($start_time_obj < $min_time || $start_time_obj > $max_time) {
                    $errorMSG .= "<li>L'heure de début doit être comprise entre 07:00 et 20:00</li>";
                }
        
                if ($end_time_obj < $min_time || $end_time_obj > $max_time) {
                    $errorMSG .= "<li>L'heure de fin doit être comprise entre 07:00 et 20:00</li>";
                }
        
                if ($end_time_obj <= $start_time_obj) {
                    $errorMSG .= "<li>L'heure de fin doit être supérieure à l'heure de début</li>";
                }
        
                $interval = $start_time_obj->diff($end_time_obj);
                $hoursDiff = $interval->h + ($interval->i / 60);
        
                if ($hoursDiff < 1 || $hoursDiff > 4) {
                    $errorMSG .= "<li>L'intervalle d'heures doit être compris entre 1 et 4 heures</li>";
                }
            }
        }
        
        return $errorMSG;
    }

    function checkExistSchedule($errorMSG){
        $scheduleRepository=new Schedule($this->getDB());
        $id_classroom = trim(htmlspecialchars(strip_tags($_POST['id_classroom'])));
        $day_of_week = trim(htmlspecialchars(strip_tags($_POST['day_of_week'])));
        $start_time = trim(htmlspecialchars(strip_tags($_POST['start_time'])));
        $end_time = trim(htmlspecialchars(strip_tags($_POST['end_time'])));
        $id_affiliate = trim(htmlspecialchars(strip_tags($_POST['id_affiliate'])));
        $scheduleAvailability=$scheduleRepository->verifScheduleExist([$id_classroom,$day_of_week,$start_time,$end_time]);
    
    
        // 1 verifiez si l'intervalle horaire choisi avec la salle et ce jour est déjà pris
        if($scheduleAvailability!=null){ 
    
            $teacher=$scheduleRepository->findAffiliationById($id_affiliate);
            // 2 verifiez si le professeur existe
            if($teacher!=null){
                $id_teacher=$teacher->id_teacher;
                
                $professorAvailability = $scheduleRepository->checkProfessorAvailability([$day_of_week, $start_time, $end_time,$id_teacher]);
                // 3 Vérifier si c'est le meme le professeur 
                if ($professorAvailability != null) {
    
                    $affiliate=$scheduleRepository-> findAffiliationById($id_affiliate);
    
                    $id_group_session1=$affiliate->id_group_session;
                    $id_course_program1=$affiliate->id_course_program;
    
                    $id_course_program2=$professorAvailability->id_course_program;
    
                    $id_group_session2=$professorAvailability->id_group_session;
                    // 4 Vérifier si c'est le meme groupe d'etudiants
                    if($id_group_session1===$id_group_session2 && $id_course_program2===$id_course_program1 ){
                        $errorMSG .= "<li>Cet horaire est déjà pris par  cet enseignant(e) avec ce groupe d'etudiants</li>";
                    }
                    // 4  si c'est pas  le meme groupe d'etudiants
                    else{
                        
                        $id_course1= $this->getCourse($id_course_program1);
                        $id_course2= $this->getCourse($id_course_program2);
    
                        // 5  si c'est  les cours sont diferrentes
                        if($id_course1!=$id_course2){
                            $errorMSG .= "<li>Cet horaire est déjà pris par  cet enseignant(e) avec un autre groupe d'etudiants</li>";
                        }
                        
    
                    }
                    
                }
                 // 3  si c'est pas le meme le professeur 
                else{
                    $errorMSG .= "<li>l'intervalle horaire choisi avec cette salle et ce jour est déjà pris par un autre enseignant(e)</li>";
                }
            }
            // 2 si le professeur existe pas 
            else{
                $errorMSG .= "<li>Erreur du système </li>"; 
            }
    
        }
        // 1 si l'intervalle horaire choisi avec la salle et ce jour n'est déjà pris
        else{
            $teacher=$scheduleRepository->findAffiliationById($id_affiliate);
            // 2 si le professeur existe  
            if($teacher!=null){
                $id_teacher=$teacher->id_teacher;
               
                $professorAvailability = $scheduleRepository->checkProfessorAvailability([$day_of_week, $start_time, $end_time,$id_teacher]);
                 //  3 Vérifier si le professeur est déjà occupé dans un autre intervalle horaire le même jour, mais dans une salle différente
                if ($professorAvailability != null) {
                    $errorMSG .= "<li>Le professeur est déjà occupé avec cet intervalle horaire chosis le  même jour, dans une salle différente</li>";
                }
            }
            // 2 si le professeur existe pas 
            else{
                $errorMSG .= "<li>Erreur du système </li>"; 
            }
            
        }   
              
    
         return $errorMSG;
       
    }

    function deleteSchedule()
    {
        $id_schedule = trim(htmlspecialchars(strip_tags($_POST['id_schedule'])));
        $scheduleRepository=new Schedule($this->getDB());
        $result=$scheduleRepository->deleteSchedule($id_schedule);
        return $this->messageCUD($result,'Horaire supprimer avec succès','');
    }

    function getCourse($id_course_program)
    {
        $courseRepository=new Course($this->getDB());
        $course=$courseRepository->findCourseByIdAffiliate($id_course_program);
        return $course->id_course;
    }

   
    public function viewHtmlSchedule(){
        $id_affiliate = trim(htmlspecialchars(strip_tags($_POST['id_affiliate'])));
        $scheduleRepository=new Schedule($this->getDB());
        $allschedule=$scheduleRepository->findAllSheduleByAffiliation($id_affiliate);
        $tbody="";
        
        foreach($allschedule as $shedule){
            $start_time=date('h:i A', strtotime($shedule->start_time));
            $end_time=date('h:i A', strtotime($shedule->end_time));

            $tbody.="
            <tr>
        <td>{$shedule->name_classroom}</td>
        <td>{$shedule->day_of_week}</td>
        <td>{$start_time}</td>
        <td>{$end_time}</td>
        <td>";
        if($this->can_cud){
            $tbody.="
            <button class='deleteschedule btn btn-danger btn-sm' type='button' data-id='{$shedule->id_schedule}'>
                <i class='fas fa-trash'></i>
                Supprimer
            </button>";
        }

       $tbody.=" </td>
        </tr> ";
        PHP_EOL;
        }
        echo $tbody;
    }
    
}