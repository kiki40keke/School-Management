<?php
namespace App\Models;

use stdClass;

class Program extends Model{
    public string $id_program;
    public string $id_program_duration;
    public string $id_program_type;
    public string $name_program;
    public string $profile_program;
    public string $description_program;
    public string $course_grid_program;
    public string $picture_program;
    public string $seo_program;
    public int $statut_program;
    public string $registration_date_program;


    public function generateProgramID() : string{
        do {
            $id_program="Prog-" . rand(999, 9999999);
            $exsistingId=$this->findProgramById($id_program);
        } while ($exsistingId !== null);

        return $id_program;
    }

    public function createProgram(array $data): bool
    {
        return $this->executeCUD("INSERT INTO program VALUES(?,?,?,?,?,?,?,?,?,?,?,?)",$data);
    }


    public function findProgramByName(string $name_program) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM program WHERE name_program = ?",[$name_program]);
    }

    public function findProgramById(string $id_program) :?stdClass
    {
        return $this->selectOne("SELECT f.*, tf.title_program_type, df.range_program_duration
        FROM program f
        INNER JOIN program_type tf ON f.id_program_type = tf.id_program_type
        INNER JOIN program_duration df ON f.id_program_duration = df.id_program_duration WHERE f.id_program = ?",[$id_program]);
    }

    public function findAllProgram(): array 
    {
        return $this->selectAll("SELECT f.*, tf.title_program_type, df.range_program_duration
        FROM program f
        INNER JOIN program_type tf ON f.id_program_type = tf.id_program_type
        INNER JOIN program_duration df ON f.id_program_duration = df.id_program_duration ORDER BY RAND()");
    }

    public function findAllProgramByTime(int $id_program_duration): array 
    {
        return $this->selectAll("SELECT f.*, tf.title_program_type, df.range_program_duration
        FROM program f
        INNER JOIN program_type tf ON f.id_program_type = tf.id_program_type
        INNER JOIN program_duration df ON f.id_program_duration = df.id_program_duration 
        WHERE df.id_program_duration=?",[$id_program_duration]);
    }

    public function findAllProgramByType(int $id_program_type): array 
    {
        return $this->selectAll("SELECT f.*, tf.title_program_type, df.range_program_duration
        FROM program f
        INNER JOIN program_type tf ON f.id_program_type = tf.id_program_type
        INNER JOIN program_duration df ON f.id_program_duration = df.id_program_duration 
        WHERE tf.id_program_type=?",[$id_program_type]);
    }

    public function findAllProgramLimit(): array 
    {
        return $this->selectAll("SELECT f.*, tf.title_program_type, df.range_program_duration
        FROM program f
        INNER JOIN program_type tf ON f.id_program_type = tf.id_program_type
        INNER JOIN program_duration df ON f.id_program_duration = df.id_program_duration  ORDER BY RAND()  LIMIT 0,6 ");
    }

    public function updateProgram(array $data): bool
    {
        return $this->executeCUD("UPDATE program SET id_program_duration = ?,id_program_type = ?,name_program = ?,profile_program = ?,
        description_program = ?,course_grid_program = ?,picture_program = ?,file_program = ?,seo_program = ? WHERE id_program = ?",$data);
    }

    public function deleteProgram(string $id_program): bool
    {
        return $this->executeCUD("DELETE FROM program  WHERE id_program = ?",[$id_program]);
    }
    // session
    public function countSession(string $id_program): int 
    {
        return $this->countRows("SELECT count(*) as count FROM session_program WHERE id_program = ?",[$id_program]);
    }

    public function countProgram(): int 
    {
        return $this->countRows("SELECT count(*) as count FROM program");
    }

    public function saveSession(array $data): bool
    {           
        return $this->executeCUD("INSERT INTO session_program VALUES(?,?,?,?)",$data);
    }

    public function listSessionByProgram(string $id_program): array 
    {
        return $this->selectAll("SELECT * FROM session_program WHERE id_program = ?",[$id_program]);
    }

    public function findSessionProgrambyID($id_session_program)
    {
        return $this->selectOne("SELECT * FROM session_program WHERE id_session_program = ?",[$id_session_program]);
    }

    public function deleteSession($number_session_program, $id_program): bool
    {
       return $this->executeCUD("DELETE FROM session_program WHERE number_session_program = ? AND id_program = ?",[$number_session_program,$id_program]);
    }
    

    //course


    //fee program

    public function findAllFeeProgram(): array 
    {
        return $this->selectAll("SELECT f.*, s.start_session, p.name_program
        FROM fee_program f
        INNER JOIN session_promotion s ON f.id_session_promo = s.id_session_promo
        INNER JOIN program p ON f.id_program = p.id_program ORDER BY f.registration_date_fee_program DESC");
    }

    public function findFeeProgramById($id_fee_program)
    {
         return $this->selectOne("SELECT f.*, s.start_session, p.name_program
         FROM fee_program f
         INNER JOIN session_promotion s ON f.id_session_promo = s.id_session_promo
         INNER JOIN program p ON f.id_program = p.id_program WHERE f.id_fee_program=?",[$id_fee_program]);
    }

    public function findFeeProgramBySession($id_session_promo,$id_program)
    {
         return $this->selectOne("SELECT f.*, s.start_session, p.name_program
         FROM fee_program f
         INNER JOIN session_promotion s ON f.id_session_promo = s.id_session_promo
         INNER JOIN program p ON f.id_program = p.id_program WHERE f.id_session_promo=? AND f.id_program=?",[$id_session_promo,$id_program]);
    }

    public function saveFeeProgram(array $data): bool
    {
        return $this->executeCUD("INSERT INTO fee_program VALUES(?,?,?,?,?,?,?,?,?,?)",$data);
    }

    public function updateFeeProgram(array $data): bool
    {
        return $this->executeCUD("UPDATE fee_program SET registration_fee = ?,entrance_fee = ?,enabled_month_fee = ?,
        session_or_month_fee = ?,total_fee_program = ?,details_fee_program = ? WHERE id_fee_program = ?",$data);
    }

    public function checkFeeProgramExist($id_program,$id_session_promo):?stdClass
    {
        return $this->selectOne("SELECT id_fee_program  FROM fee_program  WHERE id_program =? and id_session_promo =?",[$id_program ,$id_session_promo]);
    }

    public function deleteFeeProgram(string $id_fee_program): bool
    {
        return $this->executeCUD("DELETE FROM fee_program  WHERE id_fee_program =?",[$id_fee_program]);
    }

}