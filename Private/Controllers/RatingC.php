<?php
namespace App\Controllers;

use App\Models\Award;
use App\Models\Rating;
use App\Models\Evaluation;
use App\Controllers\Controller;

class RatingC extends Controller{
    public function singleEvaluation($id_evaluation=null): void
    {
        $viewrating=true;

        if($id_evaluation==null){
            $viewrating=false;
        }
        else{
            $evaluationRepository=new Evaluation($this->getDB());

            $evaluation= $evaluationRepository->findEvaluationById($id_evaluation);
            if($evaluation==null){
                $viewrating=false;
            }
            else{
                $awardRepository=new Award($this->getDB());
                $award= $awardRepository->findAwardById($evaluation->id_awards);
                $allevaluation=$evaluationRepository->findAllEvaluation($evaluation->id_awards);
                $allrating =$this->allrating($id_evaluation);
            }
        }

        if($viewrating){
             $this->view('admin.rating', compact('viewrating','allevaluation','award','allrating','evaluation'));
        }
        else{
             $this->view('admin.rating', compact('viewrating'));
        }

    }

    private function allrating($id_evaluation) :array {
        $student = [];

        $evaluationRepository=new Evaluation($this->getDB());
        $ratings =$evaluationRepository->findAllStudentByEvaluation($id_evaluation);

        foreach($ratings as $rating){
            $id_student = $rating->id_student;
            $first_name_person =$rating->first_name_person;
            $last_name_person = $rating->last_name_person;

            $rating = $evaluationRepository->findStudentByEvaluation($id_evaluation, $id_student);
    
            if ($rating == null) {
                $value_rating = '-';
            } else {
                $value_rating = $rating->value_rating;
            }
    
            $student[] = [
                'id_student' => $id_student,
                'first_name_person' => $first_name_person,
                'last_name_person' => $last_name_person,
                'value_rating' => $value_rating
            ];
        }

        return $student;
    }

    function manageRating()
    {
        $errorMSG = "";
    
        $errorMSG= $this->verifRating($errorMSG);
    
        if(!empty($errorMSG))
        {
             $this->messageCUD(false,'',$errorMSG);
        }
        else
        {
            $ratingRepository=new Rating($this->getDB());
            $rating= $ratingRepository->findRatingValue($_POST["id_evaluation"],$_POST["id_student"]);
    
            if($rating==null)
            {
                $result= $this->addRating();
                $this->messageCUD($result,'Notes ajouter dans cet evaluation  avec succès','Notes ajouter dans cet evaluation  avec succès');
            }
            else
            {
                $result= $this->updateRating();
                $this->messageCUD($result,'Notes modifier dans cet evaluation  avec succès','erreur dans la modification');
            }
    
        }
    }

    function verifRating($errorMSG)
    {
        if (empty($_POST["id_student"])) {
            $errorMSG .= "<li>un code etudiant est requis</li>";
        }
        if (empty($_POST["id_evaluation"])) {
            $errorMSG .= "<li>un code d'évaluation est requis</li>";
        }
        if (empty($_POST["value_rating"]) && $_POST["value_rating"] !== "0") {
            $errorMSG .= "<li>Une note est requise</li>";
        }

        else if($_POST["value_rating"]< 0 || $_POST["value_rating"]> 100){
            $errorMSG .= "<li>la note doit etre compris entre 0 a 100</li>";
        }

        return $errorMSG;
    }

    private function generateRatingID() {
        $ratingRepository=new Rating($this->getDB());
        do {
            $id_rating = "rating-" . rand(999, 9999999);
        } while ($ratingRepository->findRatingById($id_rating) !== null);
        
        return $id_rating;
    }

    function addRating()
    {
        $ratingRepository=new Rating($this->getDB());

        $id_student = trim(htmlspecialchars(strip_tags($_POST['id_student'])));
        $id_evaluation = trim(htmlspecialchars(strip_tags($_POST['id_evaluation'])));
        $value_rating = trim(htmlspecialchars(strip_tags($_POST['value_rating'])));

        return  $ratingRepository->saveRating([$this->generateRatingID(),$id_evaluation, $id_student, $value_rating,$this->currentDate]);
    }

    function updateRating()
    {
        $ratingRepository=new Rating($this->getDB());

        $id_student = trim(htmlspecialchars(strip_tags($_POST['id_student'])));
        $id_evaluation = trim(htmlspecialchars(strip_tags($_POST['id_evaluation'])));
        $value_rating = trim(htmlspecialchars(strip_tags($_POST['value_rating'])));

        return  $ratingRepository->updateRating($id_evaluation, $id_student, $value_rating);
    }

    function deleteRating()
    {
        $ratingRepository=new Rating($this->getDB());
        $id_student = trim(htmlspecialchars(strip_tags($_POST['id_student'])));
        $id_evaluation = trim(htmlspecialchars(strip_tags($_POST['id_evaluation'])));
        $verif=$ratingRepository->deleteRatingByStudent($id_evaluation,$id_student);
        $this->messageCUD($verif,'Note supprimer avec succès','Suppression échoué pour des raisons systématiques');
    }


}