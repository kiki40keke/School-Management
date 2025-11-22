<?php
namespace App\Models;

use stdClass;

class TimeTraining extends Model{
    public function createTimeProgram(array $data): bool
    {
        return $this->executeCUD("INSERT INTO program_duration VALUES( ?, ?,?)",$data);
    }

    public function findTimeProgramByTime(int $range_program_duration): ?stdClass
    {
        return $this->selectOne("SELECT * FROM program_duration WHERE range_program_duration = ?",[$range_program_duration]);
    }

    public function findTimeProgramById(int $id_program_duration): ?stdClass
    {
        return $this->selectOne("SELECT * FROM program_duration WHERE id_program_duration = ?",[$id_program_duration]);
    }

    public function findAllTimeProgram(): array
    {
        return $this->selectAll("SELECT * FROM program_duration ORDER BY registration_date_program_duration DESC ");
    }

    public function updateTimeProgram(int $id_program_duration, int $range_program_duration): bool
    {
        return $this->executeCUD("UPDATE program_duration SET range_program_duration = ? WHERE id_program_duration = ?",[$range_program_duration, $id_program_duration]);
    }

    public function deleteTimeProgram(int $id_program_duration): bool
    {
        return $this->executeCUD("DELETE FROM program_duration  WHERE id_program_duration = ?",[$id_program_duration]);
    }
}