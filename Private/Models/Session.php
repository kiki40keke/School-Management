<?php

namespace App\Models;

use stdClass;

class Session extends Model{
    public int $id_session_promo;
    public string $start_session;
    public string $registration_date_session;


    public function saveSession(array $data): bool
    {
        return $this->executeCUD("INSERT INTO session_promotion VALUES(?,?,?)",$data);
    }

    public function checkSessionExist(string $start_session) :?stdClass
    {
        return $this->selectOne("SELECT * FROM session_promotion WHERE start_session > ?",[$start_session]);
    }

    public function findAllSession(): array
    {
        return $this->selectAll("SELECT * FROM session_promotion ORDER BY start_session DESC");
    }

    public  function findLastsession(){
        return $this->selectOne("SELECT * FROM session_promotion ORDER BY start_session DESC LIMIT 1");
    }


    public function findSessionById(int $id_session_promo): ?stdClass
    {
        return $this->selectOne("SELECT * FROM session_promotion WHERE id_session_promo = ?",[$id_session_promo]);
    }

    public function deleteSession(int $id_session_promo): bool
    {
        return $this->executeCUD("DELETE FROM session_promotion WHERE id_session_promo=?",[$id_session_promo]);
    }

    public function listVacation(): array 
    {
        return $this->selectAll("SELECT * FROM vacation");
    }

    public function findVacationbyId($id_vacation):?stdClass
    {
        return $this->selectOne("SELECT * FROM vacation WHERE id_vacation=?",[$id_vacation]);
    }
}