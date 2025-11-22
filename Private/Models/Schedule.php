<?php

namespace App\Models;

use stdClass;

class Schedule extends Model{
    public int $id_assignment_shedule;
    public string $id_teacher;
    public int $id_course_program;
    public int $id_group_session;
    public int $id_classroom;
    public string $day_of_week;
    public string $start_time;
    public string $range_time;
    public string $registration_date_schedule;



    //affiliation
    public function saveAffiliationCourse(array $data): bool
    {
        return $this->executeCUD("INSERT INTO assignement_course_teacher VALUES(?,?,?,?,?)",$data);
    }



    public function checkAffiliationExist($id_group_session,$id_course_program): ?stdClass 
    {
        return $this->selectOne("SELECT id_affiliate FROM assignement_course_teacher  WHERE id_group_session=? and id_course_program=?",[$id_group_session, $id_course_program]);
    }

    public function findAffiliationById($id_affiliate) :?stdClass
    {
        return $this->selectOne("SELECT * FROM assignement_course_teacher WHERE id_affiliate = ?",[$id_affiliate]);
    }

    public function findAllAffiliation(): array 
    {
        return $this->selectAll("SELECT 
        p.first_name_person,
        p.last_name_person,
        pr.name_program,
        c.name_course,
        v.name_vaction,
        s.start_session,
        gs.group_session_number,
        ac.*
        FROM
        assignement_course_teacher ac
        INNER JOIN teacher t ON ac.id_teacher = t.id_teacher
        INNER JOIN personn p ON t.id_person = p.id_person
        INNER JOIN affiliate_course ca ON ca.id_course_program = ac.id_course_program
        INNER JOIN course c ON ca.id_course = c.id_course
        INNER JOIN session_program sp ON ca.id_session_program = sp.id_session_program
        INNER JOIN program pr ON sp.id_program = pr.id_program
        INNER JOIN group_session gs ON ac.id_group_session = gs.id_group_session
        INNER JOIN vacation v ON gs.id_vacation = v.id_vacation
        INNER JOIN session_promotion s ON gs.id_session_promo = s.id_session_promo
        ORDER BY ac.registration_date_affiliate DESC");
    }

    public function findAllAffiliationByTeacher(string $id_teacher): array 
    {
        return $this->selectAll("SELECT 
        p.first_name_person,
        p.last_name_person,
        pr.name_program,
        c.name_course,
        v.name_vaction,
        s.start_session,
        gs.group_session_number,
        ac.*
        FROM
        assignement_course_teacher ac
        INNER JOIN teacher t ON ac.id_teacher = t.id_teacher
        INNER JOIN personn p ON t.id_person = p.id_person
        INNER JOIN affiliate_course ca ON ca.id_course_program = ac.id_course_program
        INNER JOIN course c ON ca.id_course = c.id_course
        INNER JOIN session_program sp ON ca.id_session_program = sp.id_session_program
        INNER JOIN program pr ON sp.id_program = pr.id_program
        INNER JOIN group_session gs ON ac.id_group_session = gs.id_group_session
        INNER JOIN vacation v ON gs.id_vacation = v.id_vacation
        INNER JOIN session_promotion s ON gs.id_session_promo = s.id_session_promo
        WHERE ac.id_teacher =?",[$id_teacher]);
    }

    public function deleteAffiliation(string $id_affiliate): bool
    {
        return $this->executeCUD("DELETE FROM assignement_course_teacher WHERE id_affiliate = ?",[$id_affiliate]);
    }
    //schedule

    public function saveSchedule(array $data): bool
    {
        return$this->executeCUD("INSERT INTO schedule VALUES(?,?,?,?,?,?,?)",$data);
    }

    public function verifScheduleExist(array $data): ?stdClass
    {
        return $this->selectOne("SELECT *
        FROM schedule
        WHERE id_classroom = ?
          AND day_of_week = ?
          AND (start_time < ? AND end_time > ?)",$data);
    }

    public function checkProfessorAvailability(array $data): ?stdClass
    {
        return $this->selectOne( "SELECT s.*,ac.id_course_program,ac.id_group_session FROM schedule s 
        INNER JOIN assignement_course_teacher ac ON ac.id_affiliate = s.id_affiliate
        WHERE  s.day_of_week = ? AND (s.start_time < ? AND s.end_time > ?)  AND ac.id_teacher =?",$data);
    }

    public function findAllSchedule(): array 
    {
        return  $this->selectAll("SELECT  co.name_course, s.day_of_week ,cl.name_classroom ,
        CONCAT(TIME_FORMAT(s.start_time, '%H:%i'), ' - ', TIME_FORMAT(s.end_time, '%H:%i')) AS time_interval ,
        CONCAT(p.first_name_person, ' ', p.last_name_person) AS teacher_name
        FROM schedule s
        INNER JOIN assignement_course_teacher ac ON ac.id_affiliate = s.id_affiliate
        INNER JOIN teacher t ON ac.id_teacher = t.id_teacher
        INNER JOIN personn p ON t.id_person = p.id_person
        INNER JOIN classroom cl ON cl.id_classroom = s.id_classroom
        INNER JOIN affiliate_course af ON af.id_course_program = ac.id_course_program
        INNER JOIN course co ON af.id_course = co.id_course
        GROUP BY 
        cl.id_classroom,
        s.day_of_week,
        time_interval,
        t.id_teacher,
        co.id_course 
        ORDER BY day_of_week
        ");
    }


    public function findAllSheduleByDay(string $day_of_week): array 
    {
      return  $this->selectAll("SELECT  co.name_course, s.day_of_week ,cl.name_classroom ,
        CONCAT(TIME_FORMAT(s.start_time, '%H:%i'), ' - ', TIME_FORMAT(s.end_time, '%H:%i')) AS time_interval ,
        CONCAT(p.first_name_person, ' ', p.last_name_person) AS teacher_name
        FROM schedule s
        INNER JOIN assignement_course_teacher ac ON ac.id_affiliate = s.id_affiliate
        INNER JOIN teacher t ON ac.id_teacher = t.id_teacher
        INNER JOIN personn p ON t.id_person = p.id_person
        INNER JOIN classroom cl ON cl.id_classroom = s.id_classroom
        INNER JOIN affiliate_course af ON af.id_course_program = ac.id_course_program
        INNER JOIN course co ON af.id_course = co.id_course
        WHERE s.day_of_week=?
        GROUP BY 
        cl.id_classroom,
        s.day_of_week,
        time_interval,
        t.id_teacher,
        co.id_course 
        ORDER BY time_interval
        ",[$day_of_week]);
    }

    public function findAllSheduleByAffiliation($id_affiliate): array 
    {
      return $this->selectAll("SELECT  s.id_schedule ,s.day_of_week ,cl.name_classroom ,s.start_time,s.end_time
            FROM schedule s
            INNER JOIN assignement_course_teacher ac ON ac.id_affiliate = s.id_affiliate
            INNER JOIN classroom cl ON cl.id_classroom = s.id_classroom
            WHERE s.id_affiliate=?",[$id_affiliate]);
    }

    public function deleteSchedule(string $id_schedule): bool
    {
        return $this->executeCUD("DELETE FROM schedule WHERE id_schedule = ?",[$id_schedule]);
    }

}