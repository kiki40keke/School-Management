<?php
namespace App\Controllers;

use App\Lib\Mail;
use App\Models\Person;
use App\Models\Country;
use App\Models\Program;
use App\Models\Session;
use App\Models\Student;
use App\Lib\GenerateHtml;
use App\Lib\FileManagement;
use App\Controllers\PersonC;

class StudentC extends PersonC{
    public function allStudent(){ 
        $studentRepository=new Student($this->getDB());
        $allstudent=$studentRepository->findAllStudent();
        return $this->view('admin.student',compact('allstudent'));
    }

    public function allAffiliation(){
        $studentRepository=new Student($this->getDB());
        $allstudent=$studentRepository->findAllAffiliationStudent();
        return $this->view('admin.studentaffiliation',compact('allstudent'));
    }

    public function showFormStudent(){
        $countryRepository=new Country($this->getDB());
        $allcommune=$countryRepository->listCommune();
        $allcountry=$countryRepository->listCountry();

        $programRepository=new Program($this->getDB());

        $allprogram=$programRepository->findAllProgram();

        $sessionRepository=new Session($this->getDB());
        $allsession=$sessionRepository->findAllSession();

        $allvacation=$sessionRepository->listVacation();

        return $this->view('admin.studentform',compact('allcommune','allcountry','allprogram','allsession','allvacation'));
    }

    public function showAffiliationForm(){
        $countryRepository=new Country($this->getDB());
        $allcommune=$countryRepository->listCommune();
        $allcountry=$countryRepository->listCountry();

        $programRepository=new Program($this->getDB());

        $allprogram=$programRepository->findAllProgram();

        $sessionRepository=new Session($this->getDB());
        $allsession=$sessionRepository->findAllSession();

        $allvacation=$sessionRepository->listVacation();

        return $this->view('admin.studentaffiliationform',compact('allcommune','allcountry','allprogram','allsession','allvacation'));
    }

    public function showAdminSingle($id_student){
        $studentRepository=new Student($this->getDB());
        $student=$studentRepository->findStudentByID($id_student);

        if($student==null){
            $this->Redirection($this->generatepath('admin-student'));
        }
        $PersonRepository=new Person($this->getDB());
        $personn=$PersonRepository->findPersonByID($student->id_person);

        $allafiliation=$studentRepository->findAllAffiliationByStudent($id_student);
        $countryRepository=new Country($this->getDB());
        $place_of_birth_person=$countryRepository->findCommunebyId($personn->place_of_birth_person);
        $city_person=$countryRepository->findCommunebyId($personn->city_person);

        $countrys=[];
        $countryList=[];


        $country=$countryRepository->visitedCountryByPerson($personn->id_person);
             
        foreach($country as $single){
        $countrys[]=$single->id_country;
        $countryList[]=$single->country;
        }



        $allcommune=$countryRepository->listCommune();
        $allcountry=$countryRepository->listCountry();

        $programRepository=new Program($this->getDB());

        $allprogram=$programRepository->findAllProgram();

        $sessionRepository=new Session($this->getDB());
        $allsession=$sessionRepository->findAllSession();

        $allvacation=$sessionRepository->listVacation();

        return $this->view('admin.studentSingle',
        compact('student','personn','allafiliation','place_of_birth_person','city_person','countrys','countryList',
                'allcommune','allcountry','allprogram','allsession','allvacation'));
    }

    public function ViewAdmission()
    {    
        $studentRepository=new Student($this->getDB());
        $allrequest=$studentRepository->findAllRequestAdmission();

        return $this->view('admin.admission',compact('allrequest'));
    }

    public function viewFormAdmission(){
        $sessionRepository=new Session($this->getDB());
        $allvacation=$sessionRepository->listVacation();

        $programRepository=new Program($this->getDB());
        $allprogram=$programRepository->findAllProgram();

        return $this->view('client.admission',compact('allvacation','allprogram'));
    }

    //post
    public function insertStudent(){
        if(isset($_POST['id_member'])) 
        {
            $this->addExistPersonStudent();
        }
        else{
            $this->addNewPersonStudent();
        }
    }

    public function editStudent(){
        if(isset($_POST['id_person'])) 
        {
            $this->updatePersonStudent();
        }
        else{
            $this->updateInfoStudent();
        }
    } 

   

    function addNewPersonStudent(){
        $errorMSG = "";
        
        $errorMSG= $this->verifPerson($errorMSG);
       
        //student
        $errorMSG= $this->verifStudent($errorMSG);
    
        // affiliation
        $errorMSG=$this->verifAffiliationStudent($errorMSG);
    
        if(empty($errorMSG)){
    
            $id_person=$this->addperson($_POST);
    
            if($id_person!=null)
            {
                $this->addCountryVisited($id_person,$_POST);
                $resultStudent=$this-> addStudent($id_person);
    
               if($resultStudent!=null){
                    $affiliation=$this->affiliateStudent($resultStudent);
                    return $this->messageCUD($affiliation,'Etudiant  inscrit avec succès','erreur dans l\'enregistrement');
                }
                else{
                    echo json_encode(['code'=>404, 'msg'=>'erreur dans l\'enregistrement']);
                }
            }
            else
            {
                echo json_encode(['code'=>404, 'msg'=>'erreur dans l\'enregistrement']);
            }
        }
        else{
            return $this->messageCUD(false,'',$errorMSG);
        }
    }

    function addExistPersonStudent()
    {
        $id_member = trim(htmlspecialchars(strip_tags($_POST['id_member'])));
        $newmenbre = strtoupper($_POST['newmenbre']);

        $id_person=$this->checkMemberExist($id_member,$newmenbre);
        $errorMSG = "";
        $errorMSG= $this->verifStudent($errorMSG);
        // affiliation
        $errorMSG=$this->verifAffiliationStudent($errorMSG);

        if($id_person==null){
            return $this->messageCUD(false,'','erreur dans l\'enregistrement');
        }
        else  if(!empty($errorMSG)){
            return $this->messageCUD(false,'',$errorMSG);
        }
        else{
            $resultStudent= $this->addStudent($id_person);
            if($resultStudent!=null){
                $affiliation=$this->affiliateStudent($resultStudent);
                return $this->messageCUD(true,'Etudiant  inscrit  avec succès','erreur dans l\'enregistrement');
            }
            else{
                return $this->messageCUD(false,'','erreur dans l\'enregistrement');
            }
        }
    }

    function addAffiliationStudent(){
        $id_member = trim(htmlspecialchars(strip_tags($_POST['id_member'])));
        $newmenbre = strtoupper($_POST['newmenbre']);
    
        $id_person=$this->checkMemberExist($id_member,$newmenbre);
        $errorMSG = "";
        // affiliation
        $errorMSG=$this->verifAffiliationStudent($errorMSG);
    
        if($id_person==null){
            return $this->messageCUD(false,'','erreur dans l\'affiliation pers');
        }
        else  if(!empty($errorMSG)){
            return $this->messageCUD(false,'',$errorMSG);
        }
        else{
            $affiliation=$this->affiliateStudent($id_member);
            return $this->messageCUD($affiliation,'Etudiant  affilier   avec succès','erreur dans l\'affiliation aff');
        }
    }

    function addStudent($id_person)
    {
        $StudentRepository=new Student($this->getDB());
        $id_student=$StudentRepository->generateIdStudent();
    

        $study_level_student = $_POST['study_level_student'];
        if(empty(trim($_POST["last_school_student"]))){
            $last_school_student =null;
        }
        else{
            $last_school_student = trim(htmlspecialchars(strip_tags($_POST['last_school_student'])));
        }
        
        if(isset($_FILES['picture_student']) && $_FILES['picture_student']['name'] !== ''){
            $FileManagement=new FileManagement();
            $picture_student=$FileManagement->saveFile($_FILES['picture_student'],$id_student);
        }
        else{
            $picture_student=null;
        }

        $verif=$StudentRepository->createStudent([$id_student, $id_person, $study_level_student, $last_school_student,true,$picture_student,$this->currentDate]);

        if($verif){
            return $id_student;
        }
        else{
            return null;
        }
    }

    function updatePersonStudent()
    {
        $errorMSG = "";

        $errorMSG= $this->verifPerson($errorMSG);

        if(empty($errorMSG)){
            $result=$this->updatePerson($_POST);
            if($result){
                $id_person = trim(htmlspecialchars(strip_tags($_POST['id_person'])));

                $this->deleteCountryVisited($id_person);
                $this->addCountryVisited($id_person,$_POST);
                return $this->messageCUD(true,'Informations personnelles commune de l\'étudiant  modifier  avec succès','erreur dans la modification');
            }
            else
            {
                return $this->messageCUD(false,'','erreur dans la modification');
            }
        }
        else{
            return $this->messageCUD(false,'',$errorMSG);
        }


    }

    function updateInfoStudent()
    {
        $errorMSG = "";

        $errorMSG= $this ->verifStudent($errorMSG);

        if(!empty($errorMSG)){
            return $this->messageCUD(false,'',$errorMSG);
        }
        else{
            $resultStudent= $this->updateStudent();
            return $this->messageCUD($resultStudent,'Informations personnelles unique de l\'étudiant modifier  avec succès','erreur dans l\'enregistrement');
        }
    }

    function updateStudent()
    {
        $studentRepository=new Student($this->getDB());
    
        $id_student = $_POST['id_student'];
        $study_level_student = $_POST['study_level_student'];
        if(empty(trim($_POST["last_school_student"]))){
            $last_school_student =null;
        }
        else{
            $last_school_student = trim(htmlspecialchars(strip_tags($_POST['last_school_student'])));
        }
    
        if(isset($_FILES['picture_student']) && $_FILES['picture_student']['name'] !== ''){
            $FileManagement=new FileManagement();
            $picture_student=$FileManagement->replaceFile($_POST['v_picture_student'],$_FILES['picture_student'],$id_student);
        }
        else{
            $picture_student=$_POST['v_picture_student'];
        }
    
       return $studentRepository->updateStudent([$study_level_student, $last_school_student, $picture_student, $id_student]);
    }

    function deleteStudent()
    {
        $studentRepository=new Student($this->getDB());

        $id_student = $_POST['id_student'];

        $student=$studentRepository->findStudentByID($id_student);
        if($student!=null)
        {
            $id_person=$student->id_person;
            $id_student=$student->id_student;
            $picture_student=$student->picture_student;

            $numberperson=$this->countPerson($id_person);


            if($numberperson===0){
                return $this->messageCUD(false,'','erreur dans la suppresion');
            }
            else if($numberperson===1){
                $this->studentDelete($id_student,$picture_student);
                $this->deletePerson($id_person);
                return $this->messageCUD(true,'étudiant supprimer avec succès','');
            }
            else if($numberperson > 1){
                $this->studentDelete($id_student,$picture_student);
                return $this->messageCUD(true,'étudiant supprimer avec succès','');
            }
        }
        else{
            return $this->messageCUD(false,'','erreur dans la suppresion');
        }
        
    }

    function studentDelete($id_student,$picture_student)
    {
        $studentRepository=new Student($this->getDB());
        $studentRepository->deleteStudent($id_student);
        if($picture_student!=null){
            $FileManagement=new FileManagement();
            $FileManagement->deleteFile($picture_student);
        }

    }

    function verifPerson($errorMSG)
    {
        if (empty($_POST["last_name_person"])) {
            $errorMSG .= "<li>un prénom  est Requis</li>";
        }
        elseif (strlen($_POST["last_name_person"]) < 3 || strlen($_POST["last_name_person"]) > 50) {
            $errorMSG .= "<li>Le prénom doit comporter entre 3 et 50 caractères.</li>";
        }
        else if (!preg_match("/^[a-zA-ZÀ-ÿ'\s-]+$/", $_POST["last_name_person"])) {
            $errorMSG .= "<li>Le champ prénom ne doit contenir que des lettres, des accents, des tirets, des apostrophes et des espaces.</li>";
        }
        

        if (empty($_POST["first_name_person"])) {
            $errorMSG .= "<li>un nom  est Requis</li>";
        }
        elseif (strlen($_POST["first_name_person"]) < 3 || strlen($_POST["first_name_person"]) > 50) {
            $errorMSG .= "<li>Le nom doit comporter entre 3 et 50 caractères.</li>";
        }
        else if (!preg_match("/^[a-zA-ZÀ-ÿ'\s-]+$/", $_POST["first_name_person"])) {
            $errorMSG .= "<li>Le champ nom ne doit contenir que des lettres, des accents, des tirets , des apostrophes et des espaces.</li>";
        }

        
        if(!empty(trim($_POST["nif_or_cin_person"]))){
            if (strlen($_POST["nif_or_cin_person"]) < 10 || strlen($_POST["nif_or_cin_person"]) > 10) {
                $errorMSG .= "<li>Le CIN/NIF doit comporter 10 caractères.</li>";
            }
            else{
                $nif_or_cin_person = trim(htmlspecialchars(strip_tags($_POST['nif_or_cin_person'])));

                if(isset($_POST['v_nif_or_cin_person']))
                {
                    if($_POST['nif_or_cin_person']!=$_POST['v_nif_or_cin_person']){
                        if($this->checkNif($nif_or_cin_person)!=null){                                           
                            $errorMSG .= "<li>Le CIN/NIF existe déjà sur le système.</li>";
                        }
                    } 
                }
                else{
                    if($this->checkNif($nif_or_cin_person)!=null){                                           
                        $errorMSG .= "<li>Le CIN/NIF existe déjà sur le système.</li>";
                    }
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
        }
        else if(strlen($_POST["tel_person"]) != 8){
            $errorMSG .= "<li>Le champ numéro de téléphone principal doit contenir exactement 8 chiffres</li>";
        }
        else if(preg_match('/^2345[0-9]{7}$/', $_POST["tel_person"])){
            $errorMSG .= "<li>Le numéro de téléphone principal doit commencer par 234 et être suivi de 7 chiffres</li>";
        }

        if(!empty(trim($_POST["segond_tel_person"]))){
            $segond_tel_person = trim(htmlspecialchars(strip_tags($_POST['segond_tel_person'])));
            if(strlen($segond_tel_person) != 8){
                $errorMSG .= "<li>Le champ numéro de téléphone secondaire doit contenir exactement 8 chiffres</li>";
            }
            else if(preg_match('/^2345[0-9]{7}$/', $segond_tel_person)){
                $errorMSG .= "<li>Le numéro de téléphone secondaire doit commencer par 234 et être suivi de 7 chiffres</li>";
            }
            else if($segond_tel_person === $_POST["tel_person"]){
                $errorMSG .= "<li>Le numéro de téléphone secondaire ne doit pas être identique au numéro principal</li>";
            }
            
        }

        if(!empty(trim($_POST["tel_ref_person"]))){
            $tel_ref_person = trim(htmlspecialchars(strip_tags($_POST['tel_ref_person'])));
            if(strlen($tel_ref_person) != 8){
                $errorMSG .= "<li>Le champ numéro de téléphone référencé doit contenir exactement 8 chiffres</li>";
            }

            else if(preg_match('/^2345[0-9]{7}$/', $tel_ref_person)){
                $errorMSG .= "<li>Le numéro de téléphone référencé doit commencer par 234 et être suivi de 7 chiffres</li>";
            }

            else if($tel_ref_person === $_POST["tel_person"]){
                $errorMSG .= "<li>Le numéro de téléphone référencé ne doit pas être identique au numéro principal</li>";
            }
            else if($tel_ref_person === $_POST["segond_tel_person"]){
                $errorMSG .= "<li>Le numéro de téléphone référencé ne doit pas être identique au numéro secondaire</li>";
            }
        }

        
        if(!empty(trim($_POST["email_person"]))){
            if (!filter_var($_POST["email_person"], FILTER_VALIDATE_EMAIL)) {
                $errorMSG .= "<li>L'adresse email n'est pas valide.</li>";
            }
            else{
                $email_person = trim(htmlspecialchars(strip_tags($_POST['email_person'])));

                if(isset($_POST['v_email_person']))
                {
                    if($_POST['email_person']!=$_POST['v_email_person']){
                        if($this->checkEmail($email_person)!=null){
                            $errorMSG .= "<li>L'adresse email existe déjà sur le système.</li>";
                        }
                    }
                }
                else{
                    if($this->checkEmail($email_person)!=null){
                        $errorMSG .= "<li>L'adresse email existe déjà sur le système.</li>";
                    }
                }
            }
        
        }
        
        if (empty($_POST["city_person"])) {
            $errorMSG .= "<li>La ville où habite la personne est requise.</li>";
        }

        if (empty($_POST["address_person"])) {
            $errorMSG .= "<li>un adresse est Requise</li>";
        }
        elseif (strlen($_POST["address_person"]) < 3 || strlen($_POST["address_person"]) > 100) {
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

    function verifStudent($errorMSG)
    {
        if(isset($_FILES['picture_student']) && $_FILES['picture_student']['name'] !== ''){
            $FileManagement=new FileManagement();
            if(!in_array(strtolower(pathinfo($_FILES['picture_student']['name'], PATHINFO_EXTENSION)), array('png', 'jpeg', 'webp', 'gif', 'jpg'))){
                $errorMSG .= "<li>L'extension de l'image est invalide. Les formats acceptés sont : png, jpeg, webp, gif, jpg.</li>";
            }
            elseif(!$FileManagement->isImageValid($_FILES['picture_student'])){
                $errorMSG .= "<li>L'image est invalide. Veuillez vérifier que l'image est correcte et qu'elle est bien de format jpg, jpeg, gif, webp ou png.</li>";
            }
        }

        if (empty($_POST["study_level_student"])) {
            $errorMSG .= "<li>Entrer le niveau d'étude</li>";
        }

        

        if (empty($_POST["last_school_student"])) {
            $errorMSG .= "<li>un etablissement  est Requis</li>";
        }
        elseif (strlen($_POST["last_school_student"]) < 3 || strlen($_POST["last_school_student"]) > 50) {
            $errorMSG .= "<li>L'etablisement doit comporter entre 3 et 50 caractères.</li>";
        }
        else if (!preg_match("/^[a-zA-ZÀ-ÿ'\s-]+$/", $_POST["last_school_student"])) {
            $errorMSG .= "<li>Le champ etablissement ne doit contenir que des lettres, des accents, des tirets, des apostrophes et des espaces.</li>";
        }

        return $errorMSG;
    }

    public function checkAffiliation(){
        $id_program = trim(htmlspecialchars(strip_tags($_POST['id_program'])));
        $id_student = trim(htmlspecialchars(strip_tags($_POST['id_student'])));
        $StudentRepository=new Student($this->getDB());

        $verif=$StudentRepository->findAffiliationByStudent($id_student,$id_program);
        if($verif!=null){
            echo "false";
        }
        else{
            echo "true";
        }
    }

    function affiliateStudent($id_student)
    {
        $studentRepository=new Student($this->getDB());
        $id_group_session = $_POST['id_group_session'];
        $id_program = $_POST['id_program'];
        $registration_date_affiliation = $_POST['registration_date_affiliation'];
        $id_affiliation_student=$studentRepository->generateIdAffiliate();

        return $studentRepository->affiliateStudent([$id_affiliation_student,$id_student,$id_group_session,$id_program,1,$registration_date_affiliation]);
    }

    function deleteAffiliation()
    {
        $id_affiliation_student = $_POST['id_affiliation_student'];
        $studentRepository=new Student($this->getDB());
        $result=$studentRepository->deleteAffiliation($id_affiliation_student);
        return $this->messageCUD($result,'Affiliation d\'étudiant supprimer avec succès','');
    }

    function verifAffiliationStudent($errorMSG)
    {
        if (empty($_POST["id_session_promo"])) {
            $errorMSG .= "<li>Sélectionner une session</li>";
        }
        if (empty($_POST["id_vacation"])) {
            $errorMSG .= "<li>Sélectionner une vacation</li>";
        }
        if (empty($_POST["id_group_session"])) {
            $errorMSG .= "<li>Sélectionner un groupe</li>";
        }
        if (empty($_POST["id_program"])) {
            $errorMSG .= "<li>Sélectionner un programme</li>";
        }

        if (empty($_POST["registration_date_affiliation"])) {
            $errorMSG .= "<li>La date d'affiliation de l'etudiant est requise.</li>";
        }


        return $errorMSG;
    }
    
    function deleteRequestAdmission()
    {
        $id_admission_request = $_POST['id'];
        $studentRepository=new Student($this->getDB());
        $result=$studentRepository->deleteRequestAdmission($id_admission_request);
        return $this->messageCUD($result,'Demande d\'admission supprimer avec succès','');
    }

    public function saveAdmission()
    {
        $errorMSG = "";
        if (empty($_POST["first_name_admission_request"])) {
            $errorMSG .= "<li>votre prénom est obligatoire</li>";
        }
        elseif (strlen($_POST["first_name_admission_request"]) < 3 || strlen($_POST["first_name_admission_request"]) > 50) {
            $errorMSG .= "<li>Le prénom doit comporter entre 3 et 50 caractères.</li>";
        }
        else if (!preg_match("/^[a-zA-ZÀ-ÿ'\s-]+$/", $_POST["first_name_admission_request"])) {
            $errorMSG .= "<li>Le champ prénom ne doit contenir que des lettres, des accents, des tirets, des apostrophes et des espaces.</li>";
        }
    
        if (empty($_POST["last_name_admission_request"])) {
            $errorMSG .= "<li>votre nom est obligatoire</li>";
        }
        elseif (strlen($_POST["last_name_admission_request"]) < 3 || strlen($_POST["last_name_admission_request"]) > 50) {
            $errorMSG .= "<li>Le nom doit comporter entre 3 et 50 caractères.</li>";
        }
        else if (!preg_match("/^[a-zA-ZÀ-ÿ'\s-]+$/", $_POST["last_name_admission_request"])) {
            $errorMSG .= "<li>Le champ nom ne doit contenir que des lettres, des accents, des tirets, des apostrophes et des espaces.</li>";
        }
    
        if (empty($_POST["tel_admission_request"])) {
            $errorMSG .= "<li>Votre numero de téléphone est obligatoire.</li>";
        }
        else if(strlen($_POST["tel_admission_request"]) != 8){
            $errorMSG .= "<li>Le champ numéro de téléphone principal doit contenir exactement 8 chiffres</li>";
        }
        else if(preg_match('/^2345[0-9]{7}$/', $_POST["tel_admission_request"])){
            $errorMSG .= "<li>Le numéro de téléphone principal doit commencer par 234 et être suivi de 7 chiffres</li>";
        }
    
        if (empty($_POST["email_admission_request"])) {
            $errorMSG .= "<li>Votre e-mail est obligatoire</li>";
        }
        elseif (!filter_var($_POST["email_admission_request"], FILTER_VALIDATE_EMAIL)) {
            $errorMSG .= "<li>L'adresse email n'est pas valide.</li>";
        }
    
    
        if (empty($_POST["address_admission_request"])) {
            $errorMSG .= "<li>votre adresse est obligatoire</li>";
        }
        elseif (strlen($_POST["address_admission_request"]) < 5 || strlen($_POST["address_admission_request"]) > 200) {
            $errorMSG .= "<li>L'adresse doit comporter entre 5 et 200 caractères.</li>";
        }
    
        if (empty($_POST["id_vacation"])) {
            $errorMSG .= "<li>Votre préférence de vacation est obligatoire</li>";
        }
    
        if (empty($_POST["id_program"])) {
            $errorMSG .= "<li>Vous devez choisir l'un des programmes</li>";
        }
    
        if (empty($_POST["marketing_about"])) {
            $errorMSG .= "<li>Distes nous comment avez vous su ETA</li>";
        }
    
        if (!empty($_POST["notice_admission_request"])) {
            if (strlen($_POST["notice_admission_request"]) < 5 || strlen($_POST["notice_admission_request"]) > 500) {
                $errorMSG .= "<li>La remarque doit comporter entre 5 et 500 caractères.</li>";
            }
        }
        
        if(empty($errorMSG))
        {
            $first_name_admission_request = trim(htmlspecialchars(strip_tags($_POST['first_name_admission_request'])));
            $last_name_admission_request = trim(htmlspecialchars(strip_tags($_POST['last_name_admission_request'])));
            $tel_admission_request = trim(htmlspecialchars(strip_tags($_POST['tel_admission_request'])));
            $email_admission_request = trim(htmlspecialchars(strip_tags($_POST['email_admission_request'])));
            $address_admission_request = trim(htmlspecialchars(strip_tags($_POST['address_admission_request'])));
            $id_vacation = trim(htmlspecialchars(strip_tags($_POST['id_vacation'])));
            $id_program = trim(htmlspecialchars(strip_tags($_POST['id_program'])));
            $notice_admission_request = trim(htmlspecialchars(strip_tags($_POST['notice_admission_request'])));
            $marketing_about = trim(htmlspecialchars(strip_tags($_POST['marketing_about'])));
    
            $studentRepository=new Student($this->getDB());

            $id_admission_request=$studentRepository->generateIdRequest();

    
            $result=$studentRepository->saveRequestAdmission([$id_admission_request,$first_name_admission_request, $last_name_admission_request, $tel_admission_request, $email_admission_request,
            $address_admission_request,$id_vacation,$id_program,$notice_admission_request,$marketing_about,'non','non',$this->currentDate]);
    
    
            if($result)
            {
                $mailRepository=new Mail();
    
                $generateHtml=new GenerateHtml();
    
                $sessionRepository=new Session($this->getDB());
    
                $vacation=$sessionRepository->findVacationbyId($id_vacation);
                $name_vaction =$vacation->name_vaction;
                 
    
                $programRepository=new Program($this->getDB());
                 
                $program= $programRepository->findProgramById($id_program);
                $name_program=$program->name_program;
    
                $complete_name=$first_name_admission_request." ".$last_name_admission_request;
                    
                $subject_admin="Demande d'admission faites par ".$complete_name;
               
                $body_admin=$generateHtml->getAdminAdmission($complete_name,$name_program,$name_vaction,$tel_admission_request,$email_admission_request,$address_admission_request,$marketing_about,$notice_admission_request);
    
                $confirm_subject = "Demande d'admission au programme ".$name_program;
    
                $confirm_body=$generateHtml->getConfirmAdmission($complete_name,$name_program,$name_vaction);
    
                $cc_email = array(
                'laguerrekelly.k@gmail.com',
                'contact@eta-edu.org'
                );
        
                $result2=$mailRepository->sendMailByCustomer($confirm_subject,$confirm_body,$email_admission_request,null);
                $result3=$mailRepository->sendMailByAdmin($subject_admin, $body_admin,$email_admission_request,$complete_name,$cc_email);
    
               // return $this->messageCUD(true,'Merci d\'avoir contacter ETA nous vous répondrons  par votre courier','');
            }
            else{
                //return $this->messageCUD(false,'','nous avons rencontré un problème technique niveau 2, veuillez nous contacter sur notre courriel ou numero  situé dans notre pied de page');
            }
        }
        else{
            //return $this->messageCUD(false,'',"<ul>".$errorMSG."</ul>");
        }

        $this->Redirection($this->generatepath("admision"));
    
    }
}