<?php 
namespace App\Models;

use stdClass;

class Award extends Model{
    public $id_awards;
    public $id_course_program;
    public $id_group_session;
    public $registration_date_awards;

    
    

    public function generateAwardID() {
        do {
            $id_awards = "awards-" . rand(999, 9999999);
        } while ($this->findAwardById($id_awards) !== null);
        
        return $id_awards;
    }

    public function saveAward(array $data): bool
    {
        return $this->executeCUD("INSERT INTO awards VALUES(?,?,?,?)",$data);
    }

    public function findAwardById($id_awards) : ?stdClass
    {
        return $this->selectOne(
            "SELECT 
            pr.name_program,
            c.name_course,
            v.name_vaction,
            s.start_session,
            gs.group_session_number,
            ac.*
            FROM
            awards ac
            INNER JOIN affiliate_course ca ON ca.id_course_program = ac.id_course_program
            INNER JOIN course c ON ca.id_course = c.id_course
            INNER JOIN session_program sp ON ca.id_session_program = sp.id_session_program
            INNER JOIN program pr ON sp.id_program = pr.id_program
            INNER JOIN group_session gs ON ac.id_group_session = gs.id_group_session
            INNER JOIN vacation v ON gs.id_vacation = v.id_vacation
            INNER JOIN session_promotion s ON gs.id_session_promo = s.id_session_promo
            WHERE   ac.id_awards=?",[$id_awards]
        );
    }

    public function findAwardByCourseGroup($id_course_program,$id_group_session) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM awards WHERE id_course_program = ? and id_group_session=?",[$id_course_program,$id_group_session]);
    }

    public function findAllAward(): array 
    {
        return $this->selectAll("SELECT 
            pr.name_program,
            c.name_course,
            v.name_vaction,
            s.start_session,
            gs.group_session_number,
            ac.*
            FROM
            awards ac
            INNER JOIN affiliate_course ca ON ca.id_course_program = ac.id_course_program
            INNER JOIN course c ON ca.id_course = c.id_course
            INNER JOIN session_program sp ON ca.id_session_program = sp.id_session_program
            INNER JOIN program pr ON sp.id_program = pr.id_program
            INNER JOIN group_session gs ON ac.id_group_session = gs.id_group_session
            INNER JOIN vacation v ON gs.id_vacation = v.id_vacation
            INNER JOIN session_promotion s ON gs.id_session_promo = s.id_session_promo
            ORDER BY ac.registration_date_awards DESC;
        ");
    }


    public function deleteAward($id_awards): bool
    {
        return $this->executeCUD("DELETE FROM awards  WHERE id_awards= ?",[$id_awards]);
    }
}
