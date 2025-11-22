<?php 
namespace App\Controllers;

use App\Models\Award;
use App\Models\Program;
use App\Models\Session;
use App\Models\Evaluation;
use App\Controllers\Controller;

class EvaluationC extends Controller{
    public function singleAward($id_awards=null)
    {
        $programRepository=new Program($this->getDB());
        $allprogram=$programRepository->findAllProgram();
        $sessionRepository=new Session($this->getDB());
        $allsession=$sessionRepository->findAllSession();
        $allvacation=$sessionRepository->listVacation();

        $vieweavaluation=true;

        if($id_awards==null){
            $vieweavaluation=false;
        }
        else{
            $awardRepository=new Award($this->getDB());
            $award= $awardRepository->findAwardById($id_awards);

            if($award==null){
                $vieweavaluation=false;
            }
            else{
                $evaluationRepository=new Evaluation($this->getDB());

                $allevaluation=$evaluationRepository->findAllEvaluation($award->id_awards);
    
                $allRatingStudent=$this->ratingByAward($award->id_awards);
            }
        }

        if($vieweavaluation){
             $this->view('admin.evaluation',compact('vieweavaluation','allRatingStudent','allevaluation','award','allvacation','allsession','allprogram'));
        }
        else{
             $this->view('admin.evaluation',compact('vieweavaluation','allvacation','allsession','allprogram'));
        }
    }

    private function ratingByAward($id_awards) : array {
        $evaluationRepository=new Evaluation($this->getDB());
        $ratings=$evaluationRepository->findAllStudentByAward($id_awards);

        $student = [];

        foreach($ratings as $rating){
            $id_student = $rating->id_student;
            $first_name_person =$rating->first_name_person;
            $last_name_person = $rating->last_name_person;

            $studentRatings =$this->calculateStudentRatings($id_awards,$id_student);

            
            $student[] = [
                'id_student' => $id_student,
                'first_name_person' => $first_name_person,
                'last_name_person' => $last_name_person,
                'ratingIntra' => $studentRatings['ratingIntraExamen'],
                'ratingFinal' => $studentRatings['ratingFinalExamen'],
                'ratingTotal' => $studentRatings['ratingTotal'],
            ];
        }


        return $student;
    }

    protected function calculateStudentRatings($id_awards, $id_student) {
        $evaluationRepository = new Evaluation($this->getDB());

        $ratingIntraExamen = $evaluationRepository->findRatingByEvaluation($id_awards, 'Intra', $id_student);
        $ratingFinalExamen = $evaluationRepository->findRatingByEvaluation($id_awards, 'Final', $id_student);

        $ratingCount = 0;
        $ratingSum = 0;

        if ($ratingIntraExamen !== null) {
            $ratingCount++;
            $ratingSum += $ratingIntraExamen->value_rating;
        }

        if ($ratingFinalExamen !== null) {
            $ratingCount++;
            $ratingSum += $ratingFinalExamen->value_rating;
        }

        $ratingTotal = ($ratingCount > 0) ? ($ratingSum / $ratingCount) : '-';

        if (is_numeric($ratingTotal) && floor($ratingTotal) !== $ratingTotal) {
            $ratingTotal = ceil($ratingTotal);
        }

        return [
            'ratingIntraExamen' => ($ratingIntraExamen !== null) ? $ratingIntraExamen->value_rating : '-',
            'ratingFinalExamen' => ($ratingFinalExamen !== null) ? $ratingFinalExamen->value_rating : '-',
            'ratingTotal' => $ratingTotal,
        ];
    }

    function insertEvaluation(){
        $errorMSG = "";
    
        $errorMSG= $this->verifEvaluation($errorMSG);
    
        if(!empty($errorMSG)){
             $this->messageCUD(false,'',$errorMSG);
        }
        else{
            $result= $this->addEvaluation();
             $this->messageCUD($result,'Evaluation ajouter dans ce palmarès  avec succès','erreur dans l\'enregistrement');
        }
    }
    
    function deleteEvaluation()
    {
        $id_evaluation = trim(htmlspecialchars(strip_tags($_POST['id_evaluation'])));
        $evaluationRepository=new Evaluation($this->getDB());
        $result=$evaluationRepository->deleteEvaluation($id_evaluation);
         $this->messageCUD($result,'évaluation supprimer','évaluation supprimer');
    }

    function addEvaluation(){
        $evaluationRepository=new Evaluation($this->getDB());
        $type_evaluation = trim(htmlspecialchars(strip_tags($_POST['type_evaluation'])));
        $id_awards = trim(htmlspecialchars(strip_tags($_POST['id_awards'])));
        $id_evaluation=$id_awards.'-'.$type_evaluation;
        return $evaluationRepository->saveEvaluation([$id_evaluation,$id_awards,$type_evaluation,$this->currentDate]);
    }

    function verifEvaluation($errorMSG){
        if (empty($_POST["type_evaluation"])) {
            $errorMSG .= "<li>Sélectionner un type d'évaluation</li>";
        }
       
        if (empty($_POST["id_awards"])) {
            $errorMSG .= "<li>un id palmarès est requis</li>";
        }
    
        if (!empty($_POST["type_evaluation"])  && !empty($_POST["id_awards"])) {
            $errorMSG .=$this->checkEvaluation($_POST["type_evaluation"],$_POST["id_awards"]);
        }
    
        return $errorMSG;
    }

    function checkEvaluation($type_evaluation,$id_awards){
        $evaluationRepository=new Evaluation($this->getDB());    
        $verif= $evaluationRepository->findEvaluationExist($type_evaluation,$id_awards);
    
        if($verif!=null){
            return  "<li>il existe deja une évaluation avec  ce même type d'évaluation dans ce palmarès </li>";
        }
        else{
            return "";
        }
    }

    function searchEvaluationByCode(){
        $id_evaluation = trim(htmlspecialchars(strip_tags($_POST['id_evaluation'])));
        $evaluationRepository=new Evaluation($this->getDB());    
        $evaluation= $evaluationRepository->findEvaluationById($id_evaluation);
    
        if($evaluation!=null){
             $this->messageCUD(true,$evaluation->id_evaluation,'',false);
        }
        else{
             $this->messageCUD(false,'','ce code d\'évaluation n\'existe pas');
        }
    }
}