<?php 
namespace App\Models;

use Exception;
use stdClass;

class Rating extends Evaluation{

    public function saveRating(array $data): bool
    {
        return $this->executeCUD("INSERT INTO rating VALUES(?,?,?,?,?)",$data);
    }

    public function findRatingById($id_rating) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM rating WHERE id_rating = ?",[$id_rating]);
    }

    public function findRatingValue($id_evaluation,$id_student) : ?stdClass
    {   
        return $this->selectOne("SELECT * FROM rating WHERE id_evaluation = ? AND id_student= ?",[$id_evaluation,$id_student]);
    }

    /**
     * @throws Exception
     */
    public function updateRating($id_evaluation, $id_student, $value_rating): bool
    {
        return $this->executeCUD("UPDATE  rating SET  value_rating= ? WHERE id_evaluation = ? AND id_student= ?",[$value_rating,$id_evaluation,$id_student]);
    }

    public function deleteRatingByStudent($id_evaluation,$id_student): bool
    {
        return $this->executeCUD("DELETE FROM rating  WHERE id_evaluation = ? AND id_student= ?",[$id_evaluation,$id_student]);
    }

    public function deleteRatingByEvaluation($id_evaluation): bool
    {
        return $this->executeCUD("DELETE FROM rating  WHERE id_evaluation= ?",[$id_evaluation]);
    }
}