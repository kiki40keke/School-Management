<?php

namespace App\Controllers;

use App\Models\Person;
use App\Models\Country;
use App\Models\Program;
use App\Models\Session;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\Classroom;
use App\Lib\FileManagement;

class TeacherC extends PersonC
{
    public function viewAll()
    {
        $TeacherRepository = new Teacher($this->getDB());
        $allteacher = $TeacherRepository->findAllTeacher();
        return $this->view('admin.teacher', compact('allteacher'));
    }

    public function showSingle($id_teacher)
    {
        $TeacherRepository = new Teacher($this->getDB());
        $teacher = $TeacherRepository->findTeacherByID($id_teacher);
        if ($teacher == null) {
            $this->Redirection($this->generatepath('admin-teacher'));
        }
        $PersonRepository = new Person($this->getDB());
        $personn = $PersonRepository->findPersonByID($teacher->id_person);

        $countryRepository = new Country($this->getDB());
        $place_of_birth_person = $countryRepository->findCommunebyId($personn->place_of_birth_person);
        $city_person = $countryRepository->findCommunebyId($personn->city_person);
        $countrys = [];
        $countryList = [];

        $country = $countryRepository->visitedCountryByPerson($personn->id_person);

        foreach ($country as $single) {
            $countrys[] = $single->id_country;
            $countryList[] = $single->country;
        }

        $ScheduleRepository = new Schedule($this->getDB());
        $allaffiliation = $ScheduleRepository->findAllAffiliationByTeacher($id_teacher);


        $programRepository = new Program($this->getDB());

        $allprogram = $programRepository->findAllProgram();

        $sessionRepository = new Session($this->getDB());
        $allsession = $sessionRepository->findAllSession();

        $allvacation = $sessionRepository->listVacation();

        $classroomRepository = new Classroom($this->getDB());
        $allClassroom = $classroomRepository->findAllClassroom();

        $allcommune = $countryRepository->listCommune();
        $allcountry = $countryRepository->listCountry();

        return $this->view('admin.teacherSingle', compact(
            'allcountry',
            'allcommune',
            'allClassroom',
            'allvacation',
            'allsession',
            'allprogram',
            'allaffiliation',
            'countryList',
            'countrys',
            'city_person',
            'place_of_birth_person',
            'personn',
            'teacher'
        ));
    }

    public function formAdd()
    {
        $countryRepository = new Country($this->getDB());
        $allcommune = $countryRepository->listCommune();
        $allcountry = $countryRepository->listCountry();
        return $this->view('admin.teacherform', compact('allcommune', 'allcountry'));
    }

    public function insertTeacher()
    {
        if (isset($_POST['id_member'])) {
            $this->addExistPersonTeacher();
        } else {
            $this->addNewPersonTeacher();
        }
    }

    public function editTeacher()
    {
        if (isset($_POST['id_person'])) {
            $this->updatePersonTeacher();
        } else {
            $this->updateInfoTeacher();
        }
    }

    function addNewPersonTeacher()
    {
        $errorMSG = "";

        $errorMSG = $this->verifPerson($errorMSG);

        //teacher
        $errorMSG = $this->verifTeacher($errorMSG);

        if (empty($errorMSG)) {

            $id_person = $this->addperson($_POST);

            if ($id_person != null) {
                $this->addCountryVisited($id_person, $_POST);
                $resultTeacher = $this->addTeacher($id_person);
                return $this->messageCUD($resultTeacher, 'Professeur embaucher  avec succès', 'erreur dans l\'enregistrement');
            } else {
                return $this->messageCUD(false, '', 'erreur dans l\'enregistrement');
            }
        } else {
            return $this->messageCUD(false, '', $errorMSG);
        }
    }

    function addExistPersonTeacher()
    {
        $id_member = trim(htmlspecialchars(strip_tags($_POST['id_member'])));
        $newmenbre = strtoupper($_POST['newmenbre']);

        $id_person = $this->checkMemberExist($id_member, $newmenbre);
        $errorMSG = "";
        $errorMSG = $this->verifTeacher($errorMSG);

        if ($id_person == null) {
            return $this->messageCUD(false, '', 'erreur dans l\'enregistrement');
        } else  if (!empty($errorMSG)) {
            return $this->messageCUD(false, '', $errorMSG);
        } else {
            $resultTeacher = $this->addTeacher($id_person);
            return $this->messageCUD($resultTeacher, 'Professeur embaucher  avec succès', 'erreur dans l\'enregistrement');
        }
    }

    function updatePersonTeacher()
    {
        $errorMSG = "";
        $errorMSG = $this->verifPerson($errorMSG);

        if (empty($errorMSG)) {
            $result = $this->updatePerson($_POST);
            if ($result) {
                $id_person = trim(htmlspecialchars(strip_tags($_POST['id_person'])));
                $this->deleteCountryVisited($id_person);
                $this->addCountryVisited($id_person, $_POST);
                return $this->messageCUD(true, 'Informations personnelles commune du professeur modifier  avec succès', '');
            } else {
                return $this->messageCUD(false, '', 'erreur dans la modification');
            }
        } else {
            return $this->messageCUD(false, '', $errorMSG);
        }
    }

    function updateInfoTeacher()
    {
        $errorMSG = "";
        $errorMSG = $this->verifTeacher($errorMSG);


        if (!empty($errorMSG)) {
            echo json_encode(['code' => 404, 'msg' => $errorMSG]);
        } else {
            $resultTeacher = $this->updateTeacher();
            return $this->messageCUD($resultTeacher, 'Informations personnelles unique du professeur modifier  avec succès', 'erreur dans l\'enregistrement');
        }
    }

    function addTeacher($id_person)
    {
        $TeacherRepository = new Teacher($this->getDB());

        $id_teacher = $TeacherRepository->generateIdTeacher();
        $existingId = $TeacherRepository->findTeacherByID($id_teacher);

        while ($existingId !== null) {
            $id_teacher = $TeacherRepository->generateIdTeacher();
            $existingId = $TeacherRepository->findTeacherByID($id_teacher);
        }

        $description_teacher = trim(htmlspecialchars(strip_tags($_POST['description_teacher'])));



        if (isset($_FILES['picture_teacher']) && $_FILES['picture_teacher']['name'] !== '') {
            $FileManagement = new FileManagement();
            $picture_teacher = $FileManagement->saveFile($_FILES['picture_teacher'], $id_teacher);
        } else {
            $picture_teacher = null;
        }

        if (isset($_FILES['url_cv_teacher']) && $_FILES['url_cv_teacher']['name'] !== '') {
            $FileManagement = new FileManagement();
            $url_cv_teacher = $FileManagement->saveFile($_FILES['url_cv_teacher'], $id_teacher);
        } else {
            $url_cv_teacher = null;
        }


        return  $TeacherRepository->createTeacher([$id_teacher, $id_person, $description_teacher, $url_cv_teacher, $picture_teacher, true, $this->currentDate]);
    }

    function updateTeacher()
    {
        $TeacherRepository = new Teacher($this->getDB());


        $id_teacher = trim(htmlspecialchars(strip_tags($_POST['id_teacher'])));

        $description_teacher = trim(htmlspecialchars(strip_tags($_POST['description_teacher'])));



        if (isset($_FILES['picture_teacher']) && $_FILES['picture_teacher']['name'] !== '') {
            $FileManagement = new FileManagement();
            $picture_teacher = $FileManagement->replaceFile($_POST['v_picture_teacher'], $_FILES['picture_teacher'], $id_teacher);
        } else {
            $picture_teacher = $_POST['v_picture_teacher'];
        }

        if (isset($_FILES['url_cv_teacher']) && $_FILES['url_cv_teacher']['name'] !== '') {
            $FileManagement = new FileManagement();
            $url_cv_teacher = $FileManagement->replaceFile($_POST['v_url_cv_teacher'], $_FILES['url_cv_teacher'], $id_teacher);
        } else {
            $url_cv_teacher = $_POST['v_url_cv_teacher'];
        }


        return  $TeacherRepository->updateTeacher([$description_teacher, $url_cv_teacher, $picture_teacher, $id_teacher]);
    }

    function verifPerson($errorMSG)
    {
        if (empty($_POST["last_name_person"])) {
            $errorMSG .= "<li>un prénom  est Requis</li>";
        } elseif (strlen($_POST["last_name_person"]) < 3 || strlen($_POST["last_name_person"]) > 50) {
            $errorMSG .= "<li>Le prénom doit comporter entre 3 et 50 caractères.</li>";
        } else if (!preg_match("/^[a-zA-ZÀ-ÿ'\s-]+$/", $_POST["last_name_person"])) {
            $errorMSG .= "<li>Le champ prénom ne doit contenir que des lettres, des accents, des tirets, des apostrophes et des espaces.</li>";
        }


        if (empty($_POST["first_name_person"])) {
            $errorMSG .= "<li>un nom  est Requis</li>";
        } elseif (strlen($_POST["first_name_person"]) < 3 || strlen($_POST["first_name_person"]) > 50) {
            $errorMSG .= "<li>Le nom doit comporter entre 3 et 50 caractères.</li>";
        } else if (!preg_match("/^[a-zA-ZÀ-ÿ'\s-]+$/", $_POST["first_name_person"])) {
            $errorMSG .= "<li>Le champ nom ne doit contenir que des lettres, des accents, des tirets , des apostrophes et des espaces.</li>";
        }

        if (empty($_POST["nif_or_cin_person"])) {
            $errorMSG .= "<li>un CIN/NIF  est Requis</li>";
        } elseif (strlen($_POST["nif_or_cin_person"]) < 10 || strlen($_POST["nif_or_cin_person"]) > 10) {
            $errorMSG .= "<li>Le CIN/NIF doit comporter 10 caractères.</li>";
        } else {
            $nif_or_cin_person = trim(htmlspecialchars(strip_tags($_POST['nif_or_cin_person'])));

            if (isset($_POST['v_nif_or_cin_person'])) {
                if ($_POST['nif_or_cin_person'] != $_POST['v_nif_or_cin_person']) {
                    if ($this->checkNif($nif_or_cin_person) != null) {
                        $errorMSG .= "<li>Le CIN/NIF existe déjà sur le système.</li>";
                    }
                }
            } else {
                if ($this->checkNif($nif_or_cin_person) != null) {
                    $errorMSG .= "<li>Le CIN/NIF existe déjà sur le système.</li>";
                }
            }
        }

        if (empty($_POST["sexe_person"])) {
            $errorMSG .= "<li>un sexe  est Requis</li>";
        }

        if (empty($_POST["civil_status_person"])) {
            $errorMSG .= "<li>un statut  est Requis</li>";
        }

        if (empty($_POST["blood_type_person"])) {
            $errorMSG .= "<li>un groupe sanguin  est Requis</li>";
        }

        if (empty($_POST["tel_person"])) {
            $errorMSG .= "<li>Entrer le téléphone de la personne</li>";
        } else if (strlen($_POST["tel_person"]) != 8) {
            $errorMSG .= "<li>Le champ numéro de téléphone principal doit contenir exactement 8 chiffres</li>";
        } else if (preg_match('/^2345[0-9]{7}$/', $_POST["tel_person"])) {
            $errorMSG .= "<li>Le numéro de téléphone principal doit commencer par 234 et être suivi de 7 chiffres</li>";
        }

        if (!empty(trim($_POST["segond_tel_person"]))) {
            $segond_tel_person = trim(htmlspecialchars(strip_tags($_POST['segond_tel_person'])));
            if (strlen($segond_tel_person) != 8) {
                $errorMSG .= "<li>Le champ numéro de téléphone secondaire doit contenir exactement 8 chiffres</li>";
            } else if (preg_match('/^2345[0-9]{7}$/', $segond_tel_person)) {
                $errorMSG .= "<li>Le numéro de téléphone secondaire doit commencer par 234 et être suivi de 7 chiffres</li>";
            } else if ($segond_tel_person === $_POST["tel_person"]) {
                $errorMSG .= "<li>Le numéro de téléphone secondaire ne doit pas être identique au numéro principal</li>";
            }
        }

        if (!empty(trim($_POST["tel_ref_person"]))) {
            $tel_ref_person = trim(htmlspecialchars(strip_tags($_POST['tel_ref_person'])));
            if (strlen($tel_ref_person) != 8) {
                $errorMSG .= "<li>Le champ numéro de téléphone référencé doit contenir exactement 8 chiffres</li>";
            } else if (preg_match('/^2345[0-9]{7}$/', $tel_ref_person)) {
                $errorMSG .= "<li>Le numéro de téléphone référencé doit commencer par 234 et être suivi de 7 chiffres</li>";
            } else if ($tel_ref_person === $_POST["tel_person"]) {
                $errorMSG .= "<li>Le numéro de téléphone référencé ne doit pas être identique au numéro principal</li>";
            } else if ($tel_ref_person === $_POST["segond_tel_person"]) {
                $errorMSG .= "<li>Le numéro de téléphone référencé ne doit pas être identique au numéro secondaire</li>";
            }
        }

        if (empty($_POST["email_person"])) {
            $errorMSG .= "<li>L'adresse email est requise.</li>";
        } elseif (!filter_var($_POST["email_person"], FILTER_VALIDATE_EMAIL)) {
            $errorMSG .= "<li>L'adresse email n'est pas valide.</li>";
        } else {
            $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));

            if (isset($_POST['v_email_person'])) {
                if ($_POST['email_person'] != $_POST['v_email_person']) {
                    if ($this->checkEmail($email_person) != null) {
                        $errorMSG .= "<li>L'adresse email existe déjà sur le système.</li>";
                    }
                }
            } else {
                if ($this->checkEmail($email_person) != null) {
                    $errorMSG .= "<li>L'adresse email existe déjà sur le système.</li>";
                }
            }
        }

        if (empty($_POST["city_person"])) {
            $errorMSG .= "<li>La ville où habite la personne est requise.</li>";
        }

        if (empty($_POST["address_person"])) {
            $errorMSG .= "<li>un adresse est Requise</li>";
        } elseif (strlen($_POST["address_person"]) < 3 || strlen($_POST["address_person"]) > 100) {
            $errorMSG .= "<li>L'adresse doit comporter entre 10 et 100 caractères.</li>";
        }

        if (empty($_POST["place_of_birth_person"])) {
            $errorMSG .= "<li>La ville de naissance de  la personne est requise.</li>";
        }

        if (empty($_POST["date_of_birth_person"])) {
            $errorMSG .= "<li>La date de naissance de la personne est requise.</li>";
        }

        if (empty($_POST["valid_passport_person"])) {
            $errorMSG .= "<li>La validatation du passeport  est requise.</li>";
        }

        return $errorMSG;
    }

    function verifTeacher($errorMSG)
    {
        if (isset($_FILES['picture_teacher']) && $_FILES['picture_teacher']['name'] !== '') {
            $FileManagement = new FileManagement();
            if (!in_array(strtolower(pathinfo($_FILES['picture_teacher']['name'], PATHINFO_EXTENSION)), array('png', 'jpeg', 'webp', 'gif', 'jpg'))) {
                $errorMSG .= "<li>L'extension de l'image est invalide. Les formats acceptés sont : png, jpeg, webp, gif, jpg.</li>";
            } elseif (!$FileManagement->isImageValid($_FILES['picture_teacher'])) {
                $errorMSG .= "<li>L'image est invalide. Veuillez vérifier que l'image est correcte et qu'elle est bien de format jpg, jpeg, gif, webp ou png.</li>";
            }
        }

        if (isset($_FILES['url_cv_teacher']) && $_FILES['url_cv_teacher']['name'] !== '') {
            $FileManagement = new FileManagement();

            if (strtolower(pathinfo($_FILES['url_cv_teacher']['name'], PATHINFO_EXTENSION)) !== 'pdf') {
                $errorMSG .= "<li>L'extension du fichier CV est invalide. Seul le format PDF est accepté.</li>";
            } elseif (!$FileManagement->isPdfValid($_FILES['url_cv_teacher'])) {
                $errorMSG .= "<li>Le fichier CV est invalide. Veuillez vérifier que le fichier est bien un PDF valide.</li>";
            }
        }

        if (!empty(trim($_POST["description_teacher"]))) {
            if (strlen($_POST["description_teacher"]) < 10 || strlen($_POST["description_teacher"]) > 500) {
                $errorMSG .= "<li>La description doit comporter entre 10 et 500 caractères.</li>";
            }
        }

        return $errorMSG;
    }

    function deleteTeacher()
    {
        $TeacherRepository = new Teacher($this->getDB());
        $id_teacher = $_POST['id_teacher'];

        $teacher = $TeacherRepository->findTeacherByID($id_teacher);
        if ($teacher !== null) {
            $id_teacher = $teacher->id_teacher;
            $id_person = $teacher->id_person;
            $url_cv_teacher = $teacher->url_cv_teacher;
            $picture_teacher = $teacher->picture_teacher;

            $numberperson = $this->countPerson($id_person);

            if ($numberperson === 0) {
                return $this->messageCUD(false, '', 'erreur dans la suppresion');
            } else if ($numberperson === 1) {
                $this->teacherDelete($id_teacher, $url_cv_teacher, $picture_teacher);

                $this->deletePerson($id_person);

                return $this->messageCUD(true, 'Professeur supprimer avec succès', '');
            } else if ($numberperson > 1) {
                $this->teacherDelete($id_teacher, $url_cv_teacher, $picture_teacher);
                return  $this->messageCUD(true, 'Professeur supprimer avec succès', '');
            }
        } else {
            return $this->messageCUD(false, '', 'erreur dans la suppresion');
        }
    }

    function teacherDelete($id_teacher, $url_cv_teacher, $picture_teacher)
    {
        $TeacherRepository = new Teacher($this->getDB());
        $TeacherRepository->deleteTeacher($id_teacher);

        if ($url_cv_teacher != null) {
            $FileManagement = new FileManagement();
            $FileManagement->deleteFile($url_cv_teacher);
        }
        if ($picture_teacher != null) {
            $FileManagement = new FileManagement();
            $FileManagement->deleteFile($picture_teacher);
        }
    }
}
