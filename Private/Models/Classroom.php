<?php
namespace App\Models;

use stdClass;

class Classroom extends Model{
    public int $id_classroom;
    public string $name_classroom;
    public string $registration_date_classroom;


    public function saveClassroom(array $data ): bool
    {
        return $this->executeCUD("INSERT INTO classroom VALUES(?,?,?)",$data);
    }

    public function findClassroomByName(string $name_classroom): ?stdClass
    {
        return $this->selectOne("SELECT * FROM classroom WHERE name_classroom = ?",[$name_classroom]);
    }

    public function findClassroomById(int $id_classroom): ?stdClass
    {
        return $this->selectOne("SELECT * FROM classroom WHERE id_classroom = ?",[$id_classroom]);
    }

    public function findAllClassroom(): array
    {
        return $this->selectAll("SELECT * FROM classroom");
    }

    public function countClassroom(): int 
    {
        return $this->countRows("SELECT count(*) as count FROM classroom");
    }

    public function updateClassroom($name_classroom,$id_classroom): bool
    {
        return $this->executeCUD("UPDATE classroom SET name_classroom = ?  WHERE id_classroom = ?",[$name_classroom,$id_classroom]);
    }

    public function deleteClassroom(int $id_classroom): bool
    {
        return $this->executeCUD("DELETE FROM classroom WHERE id_classroom=?",[$id_classroom]);
    }

}