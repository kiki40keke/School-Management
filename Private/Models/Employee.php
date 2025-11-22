<?php 
namespace App\Models;

use stdClass;

class Employee extends Person {
 public string $id_emp;
 public string $function_emp;
 public string $description_emp;
 public string $url_cv_emp;
 public string $picture_emp;
 public bool   $statut_emp;
 public string $registration_date_emp; 


    public function createEmployee(array $data): bool
    { 
        return $this->executeCUD("INSERT INTO employee VALUES(?,?,?,?,?,?,?,?)",$data);
    }

    public function updateEmployee(array $data): bool
    {
        return $this->executeCUD("UPDATE employee SET function_emp = ? , description_emp = ? ,  url_cv_emp = ?, picture_emp = ?  WHERE id_emp = ?",$data);
    }
    
    public function findEmployeeByID($id_emp) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM employee WHERE id_emp = ?",[$id_emp]);
    }

    public function findEmployeeByIdPerson($id_person) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM employee WHERE id_person = ?",[$id_person]);
    }


    public function countEmployee(): int 
    {
        return $this->countRows("SELECT count(*) as count FROM employee");
    }

  

    public function findAllEmployee(): array 
    {
        return $this->selectAll("SELECT * FROM employee NATURAL JOIN personn ORDER BY registration_date_emp DESC");
    }

    function generateIdEmployee()
    {
        return $this->generateID("M");
    }

    public function deleteEmployee(string $id_emp): bool
    {
        return $this->executeCUD("DELETE FROM employee WHERE id_emp = ?",[$id_emp]);
    }


}