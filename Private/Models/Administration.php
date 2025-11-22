<?php 
namespace App\Models;

use stdClass;

class Administration extends Person{
    
    public function createAdministration(array $data): bool
    {
        return $this->executeCUD("INSERT INTO admnistration VALUES(?,?,?,?,?,?,?,?)",$data);
    }



    public function findAdministrationByID(string $id_admin) :?stdClass
    {
        return $this->selectOne("SELECT * FROM admnistration WHERE id_admin = ?",[$id_admin]);
    }

    public function findAdministrationByIdPerson(string $id_person) :?stdClass
    {
        return $this->selectOne("SELECT * FROM admnistration WHERE id_person = ?",[$id_person]);
    }

    public function findAllAdministration(): array 
    {
        return $this->selectAll("SELECT * FROM admnistration NATURAL JOIN personn ORDER BY registration_date_admin ASC");
    }

    function generateIdAdministration()
    {
        return $this->generateID("A");
    }
    
    /**
     * updateAdministration
     * 
     *
     * @param  mixed $data
     * @return bool
     */
    public function updateAdministration(array $data): bool
    {
        return $this->executeCUD("UPDATE admnistration SET function_admin = ? , description_admin = ? ,  url_cv_admin = ?, picture_admin = ?  WHERE id_admin = ?",$data);
    }

    public function deleteAdministration(string $id_admin): bool
    {
        return $this->executeCUD("DELETE FROM admnistration WHERE id_admin = ?",[$id_admin]);
    }


}