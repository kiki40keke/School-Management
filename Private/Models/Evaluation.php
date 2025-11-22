<?php 
namespace App\Models;

use stdClass;

class Evaluation extends Award{
    public $id_evaluation;
    public $type_evaluation;
    public $type_activite;
    public $registration_date_evaluation;

    

    public function saveEvaluation(array $data): bool
    {
        return $this->executeCUD('INSERT INTO evaluation VALUES(?,?,?,?)',$data);
    }

    public function findEvaluationById($id_evaluation) : ?stdClass
    { 
        return $this->selectOne("SELECT * FROM evaluation WHERE id_evaluation = ?",[$id_evaluation]);
    }

    public function findEvaluationExist($type_evaluation,$id_awards)
    {   
        return $this->selectOne( "SELECT * FROM evaluation WHERE type_evaluation = ?  AND id_awards = ?",[$type_evaluation,$id_awards]);
    }

    public function findAllEvaluation($id_awards): array 
    {
        return $this->selectAll("SELECT * FROM evaluation  WHERE id_awards=? ORDER BY type_evaluation",[$id_awards]);
    }

    

    public function findAllStudentByEvaluation($id_evaluation): array
    {
         return $this->selectAll("SELECT st.id_student,pe.first_name_person,pe.last_name_person,ev.id_evaluation
                  FROM evaluation ev, awards aw, group_session gr, affiliation_student af, affiliate_course ac, session_program sp, program pr,
                       student st, personn pe
                  WHERE pe.id_person = st.id_person
                    AND af.id_student = st.id_student
                    AND pr.id_program = af.id_program
                    AND pr.id_program = sp.id_program
                    AND sp.id_session_program = ac.id_session_program
                    AND ac.id_course_program = aw.id_course_program
                    AND af.id_group_session = gr.id_group_session
                    AND gr.id_group_session = aw.id_group_session
                    AND aw.id_awards = ev.id_awards
                    AND ev.id_evaluation = ?",[$id_evaluation]);
    }

    public function findAllStudentByAward($id_awards): array
    {
        return $this->selectAll(" SELECT st.id_student, pe.first_name_person, pe.last_name_person
        FROM  awards aw, group_session gr, affiliation_student af, affiliate_course ac, session_program sp, program pr,
             student st, personn pe
        WHERE pe.id_person = st.id_person
          AND af.id_student = st.id_student
          AND pr.id_program = af.id_program
          AND pr.id_program = sp.id_program
          AND sp.id_session_program = ac.id_session_program
          AND ac.id_course_program = aw.id_course_program
          AND af.id_group_session = gr.id_group_session
          AND gr.id_group_session = aw.id_group_session
          AND aw.id_awards =  ?",[$id_awards]);
    }
    
    


    public function findStudentByEvaluation($id_evaluation,$id_student) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM rating WHERE id_evaluation = ? AND id_student =?",[$id_evaluation,$id_student]);
    }

    public function findRatingByEvaluation($id_awards,$type_evaluation,$id_student) : ?stdClass
    {
        return $this->selectOne( "SELECT value_rating FROM rating NATURAL JOIN evaluation
        WHERE id_awards=? AND type_evaluation=?   AND id_student=?",[$id_awards,$type_evaluation,$id_student]);
    }

    public function deleteEvaluation($id_evaluation): bool
    {
        return $this->executeCUD('DELETE FROM evaluation  WHERE id_evaluation= ?',[$id_evaluation]);
    }

}