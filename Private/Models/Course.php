<?php
namespace App\Models;

use stdClass;

class Course extends Model{
    public string $id_course;
    public string $id_program_duration;
    public string $id_program_type;
    public string $name_course;
    public string $profile_course;
    public string $description_course;
    public string $plan_course;
    public string $picture_course;
    public string $seo_course;
    public int $statut_course;
    public string $registration_date_course;


    public function saveCourse(array $data): bool
    {
        return $this->executeCUD("INSERT INTO course VALUES(?,?,?)",$data);
    }

    public function findCourseByName($name_course) :?stdClass
    {
        return $this->selectOne("SELECT * FROM course WHERE name_course = ?",[$name_course]);
    }

    public function findCourseById($id_course) :?stdClass
    {
        return $this->selectOne("SELECT * FROM course WHERE id_course = ?",[$id_course]);
    }

    public function generateCourseID() {
        do {
            $id_course = "Course-" . rand(999, 9999999);
        } while ($this->findCourseById($id_course) !== null);
        
        return $id_course;
    }

    public function updateCourse($name_course,$id_course): bool
    {
        return $this->executeCUD("UPDATE course SET name_course = ?  WHERE id_course = ?",[$name_course,$id_course]);
    }

    public function deleteCourse($id_course): bool
    {

        return $this->executeCUD("DELETE FROM course WHERE id_course=?",[$id_course]);
    }

    public function affiliateCourseByProgram(array $data): bool
    {
        return $this->executeCUD("INSERT INTO affiliate_course VALUES(?,?,?,?)",$data);
    }

    public function findCourseByProgram($id_session_program,$id_course) :?stdClass
    {
        return $this->selectOne("SELECT * FROM affiliate_course WHERE id_session_program = ? AND id_course=?",[$id_session_program,$id_course]);
    }

    public function findCourseByIdAffiliate($id_course_program) :?stdClass
    {
        return $this->selectOne("SELECT c.* FROM course c 
        INNER JOIN affiliate_course ac ON ac.id_course = c.id_course
        WHERE  ac.id_course_program = ?",[$id_course_program]);
    }
    

    public function countCourse($id_program): int 
    {
        return $this->countRows("SELECT count(*) as count
        FROM
        affiliate_course a
        INNER JOIN course c ON c.id_course = a.id_course
        INNER JOIN session_program s ON s.id_session_program = a.id_session_program
        INNER JOIN program p ON p.id_program = s.id_program
        WHERE p.id_program =?",[$id_program]);
    }

    public function findAllCourseByProgram($id_program): array 
    {
        return $this->selectAll("SELECT 
        c.name_course,
        s.number_session_program,
        a.*
        FROM
        affiliate_course a
        INNER JOIN course c ON c.id_course = a.id_course
        INNER JOIN session_program s ON s.id_session_program = a.id_session_program
        INNER JOIN program p ON p.id_program = s.id_program
        WHERE p.id_program =?
        ORDER BY a.registration_date_course_affiliate DESC",[$id_program]);
    }

    public function findAllCourseBySessionProgram($id_session_program): array 
    {
        return $this->selectAll("SELECT 
        c.name_course,
        c.id_course,
        s.number_session_program,
        a.*
        FROM
        affiliate_course a
        INNER JOIN course c ON c.id_course = a.id_course
        INNER JOIN session_program s ON s.id_session_program = a.id_session_program
        WHERE s.id_session_program =?
        ORDER BY a.registration_date_course_affiliate DESC",[$id_session_program]);
    }


    

    public function deAffiiationCourse($id_course_program): bool
    {
        return $this->executeCUD("DELETE FROM affiliate_course WHERE id_course_program=?",[$id_course_program]);
    }

    public function createCoursePublic(array $data): bool
    {
        return $this->executeCUD("INSERT INTO course VALUES(?,?,?,?,?,?,?,?,?,?,?)",$data);
    }

    public function findAllCourse(): array 
    {
        return $this->selectAll("SELECT * FROM course  ORDER BY registration_date_course DESC ");
    }

    public function findAllCourseLimit(): array 
    {
        return $this->selectAll("SELECT f.*, tf.title_program_type, df.range_program_duration
        FROM course f
        INNER JOIN program_type tf ON f.id_program_type = tf.id_program_type
        INNER JOIN program_duration df ON f.id_program_duration = df.id_program_duration  ORDER BY f.registration_date_course DESC LIMIT 0,6 ");
    }

    public function updatePublicCourse(array $data): bool
    {
        return $this->executeCUD("UPDATE course SET id_program_duration = ?,id_program_type = ?,name_course = ?,profile_course = ?,
        description_course = ?,plan_course = ?,picture_course = ?,seo_course = ? WHERE id_course = ?",$data);
    }


}