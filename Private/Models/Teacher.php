<?php 
namespace App\Models;

use stdClass;

class Teacher extends Person {
 public string $id_teacher;
 public string $description_teacher;
 public string $url_cv_teacher;
 public string $picture_teacher;
 public bool   $statut_teacher;
 public string $registration_date_teacher; 


    public function createTeacher(array $data): bool
    {
        return $this->executeCUD("INSERT INTO teacher VALUES( ?,?, ?,?,?,?,?)",$data);
    }

    public function updateTeacher(array $data): bool
    {
        return $this->executeCUD("UPDATE teacher SET description_teacher = ? , url_cv_teacher = ?, picture_teacher = ?  WHERE id_teacher = ?",$data);
    }
    
    public function findTeacherByID(string $id_teacher) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM teacher WHERE id_teacher = ?",[$id_teacher]);
    }

    public function findTeacherByIdPerson(string $id_person) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM teacher WHERE id_person = ?",[$id_person]);
    }


    public function countTeacher(): int 
    {
        return $this->countRows("SELECT count(*) as count FROM teacher");
    }

    public function findAllTeacher(): array 
    {
        return $this->selectAll("SELECT * FROM teacher NATURAL JOIN personn ORDER BY registration_date_teacher DESC");
    }

    public function findAllTeacherEnabled(): array 
    {
        return $this->selectAll("SELECT * FROM teacher NATURAL JOIN personn WHERE statut_teacher=1 ORDER BY registration_date_teacher DESC");
    }

    function generateIdTeacher()
    {
        return $this->generateID("P");
    }

    public function deleteTeacher(string $id_teacher): bool
    {
        return $this->executeCUD("DELETE FROM teacher WHERE id_teacher = ?",[$id_teacher]);
    }
}


