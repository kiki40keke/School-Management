<?php

namespace App\Controllers;

use App\Models\Person;
use App\Models\Country;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Employee;
use App\Models\Administration;
use App\Controllers\Controller;

class PersonC extends Controller
{
    public  function checkMemberExist($id_member, $newmenbre)
    {
        if (preg_match('/^ETA-(\d{4})-([a-zA-Z])-\d{4}$/i', $id_member, $matches)) {
            //  echo "true";

            $lettre = strtoupper($matches[2]); // Convertir la lettre en majuscule
            if ($lettre === $newmenbre) {
                return null;
            } else {
                $resultat = $this->checkmember($lettre, $id_member);

                if ($resultat != null) {
                    //echo "true";
                    $person = $resultat;

                    $id_person = $person->id_person;

                    $resultat2 = $this->checkperson($lettre, $id_person);
                    if ($resultat2 == null) {
                        return null;
                    } else {
                        return $id_person;
                    }
                } else {
                    return null;
                }
            }
        } else {
            return null;
        }
    }


    public function checkmember($lettre, $id_member)
    {
        switch ($lettre) {
            case 'P':
                $Teacher = new Teacher($this->getDB());
                $resultat = $Teacher->findTeacherByID($id_member);
                break;
            case 'E':
                $Student = new Student($this->getDB());
                $resultat = $Student->findStudentByID($id_member);
                break;
            case 'A':
                $Administration = new Administration($this->getDB());
                $resultat = $Administration->findAdministrationByID($id_member);
                break;
            case 'M':
                $Employee = new Employee($this->getDB());
                $resultat = $Employee->findEmployeeByID($id_member);
                break;
            default:
                $resultat = null;
                break;
        }

        return $resultat;
    }

    public function viewHtmlAllPerson()
    {
        $id_role = trim(htmlspecialchars(strip_tags($_POST['id_role'])));

        switch ($id_role) {
            case 'P':
                $Teacher = new Teacher($this->getDB());
                $resultat = $Teacher->findAllTeacherEnabled();
                break;
            case 'E':
                $Student = new Student($this->getDB());
                $resultat = $Student->findAllStudent();
                break;
            case 'A':
                $Administration = new Administration($this->getDB());
                $resultat = $Administration->findAllAdministration();
                break;
            case 'M':
                $Employee = new Employee($this->getDB());
                $resultat = $Employee->findAllEmployee();
                break;
            default:
                $resultat = null;
                break;
        }

        $person = '<option  value="">-- Sélectionner --</option>';
        if ($resultat != null) {
            foreach ($resultat as $result) {
                $person .= "<option value='$result->email_person'>$result->first_name_person $result->last_name_person</option>";
                PHP_EOL;
            }
        }



        echo $person;
    }

    public function checkperson($newmenbre, $id_person)
    {
        switch ($newmenbre) {
            case 'P':
                $Teacher = new Teacher($this->getDB());
                $resultat = $Teacher->findTeacherByIdPerson($id_person);
                break;
            case 'E':
                $Student = new Student($this->getDB());
                $resultat = $Student->findStudentByIdPerson($id_person);
                break;
            case 'A':
                $Administration = new Administration($this->getDB());
                $resultat = $Administration->findAdministrationByIdPerson($id_person);
                break;
            case 'M':
                $Employee = new Employee($this->getDB());
                $resultat = $Employee->findEmployeeByIdPerson($id_person);
                break;
            default:
                $resultat = null;
                break;
        }

        return $resultat;
    }

    public function checkNif($nif_or_cin_person)
    {
        $PersonRepository = new Person($this->getDB());
        return $PersonRepository->findPersonByNif($nif_or_cin_person);
    }

    public function checkEmail($email_person): ?\stdClass
    {
        $PersonRepository = new Person($this->getDB());
        return $PersonRepository->findPersonByEmail($email_person);
    }

    public function checkAjaxEmail()
    {
        $email_person = isset($_POST['email_person']) ?  trim(htmlspecialchars($_POST['email_person'], ENT_QUOTES, 'UTF-8')) : '';
        $v_email_person = isset($_POST['v_email_person']) ?  trim(htmlspecialchars($_POST['v_email_person'], ENT_QUOTES, 'UTF-8')) : '';
        if ($email_person === $v_email_person) {
            echo "true";
            return;
        }
        $verif = $this->checkEmail($email_person);

        if ($verif !== null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    public function checkAjaxNif()
    {
        $nif_or_cin_person = isset($_POST['nif_or_cin_person']) ?  trim(htmlspecialchars($_POST['nif_or_cin_person'], ENT_QUOTES, 'UTF-8')) : '';
        $v_nif_or_cin_person = isset($_POST['v_nif_or_cin_person']) ?  trim(htmlspecialchars($_POST['v_nif_or_cin_person'], ENT_QUOTES, 'UTF-8')) : '';
        if ($nif_or_cin_person === $v_nif_or_cin_person) {
            echo "true";
            return;
        }
        $verif = $this->checkNif($nif_or_cin_person);

        if ($verif !== null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    public function checkAjaxMember()
    {
        $id_member = trim(htmlspecialchars(strip_tags($_POST['id_member'])));
        $newmenbre = strtoupper($_POST['newmenbre']);
        $result = $this->checkMemberExist($id_member, $newmenbre);
        if ($result == null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    function addperson($personPost)
    {
        $first_name_person = trim(htmlspecialchars(strip_tags($personPost['first_name_person'])));
        $last_name_person = trim(htmlspecialchars(strip_tags($personPost['last_name_person'])));
        $sexe_person = trim(htmlspecialchars(strip_tags($personPost['sexe_person'])));
        $civil_status_person = trim(htmlspecialchars(strip_tags($personPost['civil_status_person'])));
        $blood_type_person = trim(htmlspecialchars(strip_tags($personPost['blood_type_person'])));
        $tel_person = trim(htmlspecialchars(strip_tags($personPost['tel_person'])));
        $address_person = trim(htmlspecialchars(strip_tags($personPost['address_person'])));
        $city_person = trim(htmlspecialchars(strip_tags($personPost['city_person'])));
        $place_of_birth_person = trim(htmlspecialchars(strip_tags($personPost['place_of_birth_person'])));
        $date_of_birth_person = trim(htmlspecialchars(strip_tags($personPost['date_of_birth_person'])));
        $valid_passport_person = trim(htmlspecialchars(strip_tags($personPost['valid_passport_person'])));

        if (empty(trim($personPost["nif_or_cin_person"]))) {
            $nif_or_cin_person = null;
        } else {
            $nif_or_cin_person = trim(htmlspecialchars(strip_tags($personPost['nif_or_cin_person'])));
        }

        if (empty(trim($personPost["segond_tel_person"]))) {
            $segond_tel_person = null;
        } else {
            $segond_tel_person = trim(htmlspecialchars(strip_tags($personPost['segond_tel_person'])));
        }

        if (empty(trim($personPost["email_person"]))) {
            $email_person = null;
        } else {
            $email_person = trim(htmlspecialchars(strip_tags($personPost['email_person'])));
        }

        if (empty(trim($personPost["tel_ref_person"]))) {
            $tel_ref_person = null;
        } else {
            $tel_ref_person = trim(htmlspecialchars(strip_tags($personPost['tel_ref_person'])));
        }


        $PersonRepository = new Person($this->getDB());
        $result = $PersonRepository->createPerson([
            null, $nif_or_cin_person, $first_name_person, $last_name_person, $sexe_person, $civil_status_person, $blood_type_person, $tel_person, $segond_tel_person, $email_person, $address_person,
            $city_person, $tel_ref_person, $place_of_birth_person, $date_of_birth_person, $valid_passport_person, $this->currentDate
        ]);

        if ($result) {
            return $this->lastInsertId();
        } else {
            return null;
        }
    }

    function updatePerson($personPost)
    {
        $id_person = trim(htmlspecialchars(strip_tags($personPost['id_person'])));
        $first_name_person = trim(htmlspecialchars(strip_tags($personPost['first_name_person'])));
        $last_name_person = trim(htmlspecialchars(strip_tags($personPost['last_name_person'])));
        $sexe_person = trim(htmlspecialchars(strip_tags($personPost['sexe_person'])));
        $civil_status_person = trim(htmlspecialchars(strip_tags($personPost['civil_status_person'])));
        $blood_type_person = trim(htmlspecialchars(strip_tags($personPost['blood_type_person'])));
        $tel_person = trim(htmlspecialchars(strip_tags($personPost['tel_person'])));
        $address_person = trim(htmlspecialchars(strip_tags($personPost['address_person'])));
        $city_person = trim(htmlspecialchars(strip_tags($personPost['city_person'])));
        $place_of_birth_person = trim(htmlspecialchars(strip_tags($personPost['place_of_birth_person'])));
        $date_of_birth_person = trim(htmlspecialchars(strip_tags($personPost['date_of_birth_person'])));
        $valid_passport_person = trim(htmlspecialchars(strip_tags($personPost['valid_passport_person'])));

        if (empty(trim($personPost["nif_or_cin_person"]))) {
            $nif_or_cin_person = null;
        } else {
            $nif_or_cin_person = trim(htmlspecialchars(strip_tags($personPost['nif_or_cin_person'])));
        }

        if (empty(trim($personPost["segond_tel_person"]))) {
            $segond_tel_person = null;
        } else {
            $segond_tel_person = trim(htmlspecialchars(strip_tags($personPost['segond_tel_person'])));
        }

        if (empty(trim($personPost["email_person"]))) {
            $email_person = null;
        } else {
            $email_person = trim(htmlspecialchars(strip_tags($personPost['email_person'])));
        }

        if (empty(trim($personPost["tel_ref_person"]))) {
            $tel_ref_person = null;
        } else {
            $tel_ref_person = trim(htmlspecialchars(strip_tags($personPost['tel_ref_person'])));
        }


        $PersonRepository = new Person($this->getDB());
        return $PersonRepository->updatePerson([
            $nif_or_cin_person, $first_name_person, $last_name_person, $sexe_person, $civil_status_person, $blood_type_person,
            $tel_person, $segond_tel_person, $email_person, $address_person,
            $city_person, $tel_ref_person, $place_of_birth_person, $date_of_birth_person, $valid_passport_person, $id_person
        ]);
    }

    public function countPerson($id_person)
    {
        $PersonRepository = new Person($this->getDB());
        return $PersonRepository->countPerson($id_person);
    }

    public function deletePerson($id_person)
    {
        $PersonRepository = new Person($this->getDB());
        return $PersonRepository->deletePerson($id_person);
    }

    function addCountryVisited($id_person, $countryPost)
    {
        if (isset($countryPost["id_country"]) && !empty($countryPost["id_country"])) {

            $countryRepository = new Country($this->getDB());

            foreach ($countryPost['id_country'] as $id_country) {
                $countryRepository->saveCountryVisited($id_country, $id_person);
            }
        }
    }

    function deleteCountryVisited($id_person)
    {
        $countryRepository = new Country($this->getDB());
        $countryRepository->deleteCountryVisited($id_person);
    }
}
