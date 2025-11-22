<?php
namespace App\Models;

use stdClass;

class Person extends Model{
  public string $id_person;
  public string $nif_or_cin_person;
  public string $first_name_person;
  public string $last_name_person;
  public string $sexe_person;
  public string $civil_status_person;
  public string $blood_type_person;
  public string $tel_person;
  public string $segond_tel_person;
  public string $email_person;
  public string $address_person;
  public string $city_person;
  public string $tel_ref_person;
  public string $place_of_birth_person;
  public string $date_of_birth_person;
  public string $valid_passport_person;
  public string $registration_date_person;

    

    public function createPerson(array $data): bool
    {
        return $this->executeCUD("INSERT INTO personn VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",$data);
    }

    public function updatePerson(array $data): bool
    {
        return $this->executeCUD("UPDATE personn SET nif_or_cin_person = ?, first_name_person = ?, last_name_person = ?, sexe_person = ?, civil_status_person = ?, blood_type_person = ?, 
        tel_person = ?, segond_tel_person = ?, email_person = ?, address_person = ?, city_person = ?, tel_ref_person = ?,
        place_of_birth_person = ?, date_of_birth_person = ?, valid_passport_person = ?  WHERE id_person = ?",$data);
    }
    

    public function findPersonByID(string $id_person): ?stdClass
    {
        return $this->selectOne("SELECT * FROM personn WHERE id_person = ?",[$id_person]);

    }

    public function findPersonByNif(string $nif_or_cin_person) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM personn WHERE nif_or_cin_person = ?",[$nif_or_cin_person]);
    }

    public function findPersonByEmail(string $email_person) : ?stdClass
    {
        return $this->selectOne("SELECT * FROM personn WHERE email_person = ?",[$email_person]);
    }

    public function findAllPerson(): array 
    {
        return $this->selectAll("SELECT * FROM personn ORDER BY registration_date_person DESC");
    }

    public function countPerson($id_person): int 
    {
        return $this->countRows( "SELECT COUNT(DISTINCT role) as count
        FROM (
            SELECT 'teacher' as role
            FROM teacher
            WHERE id_person = ?
            UNION
            SELECT 'student' as role
            FROM student
            WHERE id_person = ?
            UNION
            SELECT 'admnistration' as role
            FROM admnistration
            WHERE id_person = ?
            UNION
            SELECT 'employee' as role
            FROM employee
            WHERE id_person = ?
        ) AS roles;
        ",[$id_person,$id_person,$id_person,$id_person]);
    }

    public function deletePerson(string $id_person): bool
    {
        return $this->executeCUD("DELETE FROM personn  WHERE id_person = ?",[$id_person]);
    }

    protected function generateID(string $letter) : string {
        $eta = "ETA-" . str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        $p = $letter."-" . str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        return $eta . "-" . $p;
    }

    
    
}