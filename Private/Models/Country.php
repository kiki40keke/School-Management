<?php

namespace App\Models;


class Country extends Model{
    
    public function listCommune(): array 
    {
        return $this->selectAll("SELECT * FROM commune ORDER BY id_commune DESC");
    }

    public function findCommunebyId($id_commune)
    {
        return $this->selectOne("SELECT * FROM commune WHERE id_commune=?",[$id_commune]);
    }

    


    public function listCountry(): array 
    {
        return $this->selectAll("SELECT * FROM country_visited");
    }

    public function saveCountryVisited(int $id_country,int $id_person): bool
    {
        return $this->executeCUD("INSERT INTO select_country VALUES( ?, ?,?)",[null, $id_country,$id_person]);
    }

    public function visitedCountryByPerson($id_person): array 
    {
        return $this->selectAll("SELECT * FROM select_country NATURAL JOIN country_visited  WHERE id_person=?",[$id_person]);
    }

    public function deleteCountryVisited($id_person): bool
    {
        return $this->executeCUD("DELETE FROM select_country  WHERE id_person = ?",[$id_person]);
    }    
}