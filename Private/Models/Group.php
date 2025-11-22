<?php

namespace App\Models;

use stdClass;

class Group extends Model{
    public int $id_group_session;
    public int $id_session_promo;
    public int $id_vacation;
    public int $group_session_number;

    public function saveGroup(int $id_session_promo,int $id_vacation,int $group_session_number): bool
    {
        return $this->executeCUD("INSERT INTO group_session VALUES(?,?,?,?)",[null,$id_session_promo,$id_vacation,$group_session_number]);
    }

    public function checkGroupExist(int $id_session_promo,int $id_vacation) :?stdClass
    {
        return $this->selectOne("SELECT * FROM group_session WHERE id_session_promo = ? and id_vacation=?",[$id_session_promo,$id_vacation]);
    }

    public function countGroup(int $id_session_promo,int $id_vacation): int 
    {
        return $this->countRows("SELECT count(*) as count FROM group_session WHERE id_session_promo = ? and id_vacation=?",[$id_session_promo,$id_vacation]);
    }

    public function findAllGroupBySession($id_session_promo): array 
    {
        return $this->selectAll("SELECT * FROM group_session NATURAL JOIN vacation WHERE id_session_promo=?",[$id_session_promo]);
    }

    public function findAllGroupBySessionAndVacation($id_session_promo,$id_vacation): array 
    {
        return $this->selectAll("SELECT * FROM group_session  WHERE id_session_promo=? and id_vacation =?",[$id_session_promo,$id_vacation]);
    }

    public function deleteGroup(int $id_group_session ): bool
    {
        return $this->executeCUD("DELETE FROM group_session WHERE id_group_session =?",[$id_group_session ]);
    }
}