<?php
namespace App\Models;

use stdClass;

class TypeTraining extends Model{
    public function createTypeProgram(string $title_program_type,$date): bool
    {
        return $this->executeCUD("INSERT INTO program_type VALUES( ?, ?,?)",[null, $title_program_type,$date]);
    }

    public function findTypeProgramByTitle(string $title_program_type): ?stdClass
    {
        return $this->selectOne("SELECT * FROM program_type WHERE title_program_type = ?",[$title_program_type]);
    }

    public function findTypeProgramById(int $id_program_type): ?stdClass
    {
        return $this->selectOne("SELECT * FROM program_type WHERE id_program_type = ?",[$id_program_type]);
    }

    public function findAllTypeProgram(): array
    {
        return $this->selectAll("SELECT * FROM program_type ORDER BY registration_date_program_type DESC");
    }

    public function updateTypeProgram(int $id_program_type, string $title_program_type): bool
    {
        return $this->executeCUD("UPDATE program_type SET title_program_type = ? WHERE id_program_type = ?",[$title_program_type, $id_program_type]);
    }

    public function deleteTypeProgram(int $id_program_type): bool
    {
        return $this->executeCUD("DELETE FROM program_type  WHERE id_program_type = ?",[$id_program_type]);
    }
}