<?php
namespace App\Controllers;

use App\Models\Person;
use App\Models\Country;
use App\Models\Employee;
use App\Lib\FileManagement;

class EmployeeC extends PersonC{
    public function allEmployee(){
        $EmployeeRepository=new Employee($this->getDB());
        $allemployee=$EmployeeRepository->findAllEmployee();
        return $this->view('admin.employee',compact('allemployee'));
    }

    public function showForm(){
        $countryRepository=new Country($this->getDB());
        $allcommune=$countryRepository->listCommune();
        $allcountry=$countryRepository->listCountry();
        return $this->view('admin.employeeform',compact('allcommune','allcountry'));
    }

    public function showSingle($id_emp){
        $EmployeeRepository=new Employee($this->getDB());
        $employee=$EmployeeRepository->findEmployeeByID($id_emp);
        if($employee==null){
            $this->Redirection($this->generatepath('admin-employee'));
        }

        $PersonRepository=new Person($this->getDB());
        $personn=$PersonRepository->findPersonByID($employee->id_person);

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

        return $this->view('admin.employeeSingle',compact('allcommune','allcountry','countryList','countrys','city_person','place_of_birth_person','personn','employee'));
    }

    public function insertEmployee(){
        if(isset($_POST['id_member'])) 
        {
            $this->addExistPersonEmployee();
        }
        else{
            $this->addNewPersonEmployee();
        }
    }

    public function editEmployee()  {
        if(isset($_POST['id_person'])) 
        {
            $this->updatePersonEmployee();
        }
        else{
            $this->updateInfoEmployee();
        }
    }

    function addNewPersonEmployee(){
        $errorMSG = "";
        
        $errorMSG= $this->verifPerson($errorMSG);
        //teacher
        $errorMSG= $this->verifEmployee($errorMSG);
    
        if(empty($errorMSG)){
    
            $id_person=$this->addperson($_POST);
    
            if($id_person!=null)
            {
                $this->addCountryVisited($id_person,$_POST);
                
               $resultEmployee= $this->addEmployee($id_person);
               return $this->messageCUD($resultEmployee,'Employé embaucher  avec succès','erreur dans l\'enregistrement'); 
            }
            else
            {
                return $this->messageCUD(false,'','erreur dans l\'enregistrement');
            }
        }
        else{
            return $this->messageCUD(false,'',$errorMSG);
        }
    }

    function addExistPersonEmployee()
    {
        $id_member = trim(htmlspecialchars(strip_tags($_POST['id_member'])));
        $newmenbre = strtoupper($_POST['newmenbre']);

        $id_person=$this->checkMemberExist($id_member,$newmenbre);
        $errorMSG = "";
        $errorMSG= $this->verifEmployee($errorMSG);

        if($id_person==null){
            return $this->messageCUD(false,'','erreur dans l\'enregistrement');
        }
        else  if(!empty($errorMSG)){
            return $this->messageCUD(false,'',$errorMSG);
        }
        else{
            $resultEmployee= $this->addEmployee($id_person);
            return $this->messageCUD($resultEmployee,'Employé embaucher  avec succès','erreur dans l\'enregistrement'); 
        }
    }

    function addEmployee($id_person)
    {
        $EmployeeRepository=new Employee($this->getDB());

        $id_emp =$EmployeeRepository->generateIdEmployee();
        $existingId=$EmployeeRepository->findEmployeeByID($id_emp);

        while($existingId !== null) {
            $id_emp =$EmployeeRepository->generateIdEmployee();
            $existingId=$EmployeeRepository->findEmployeeByID($id_emp);
            
        }

        $description_emp = trim(htmlspecialchars(strip_tags($_POST['description_emp'])));
        $function_emp = trim(htmlspecialchars(strip_tags($_POST['function_emp'])));


        if(isset($_FILES['picture_emp']) && $_FILES['picture_emp']['name'] !== ''){
            $FileManagement=new FileManagement();
            $picture_emp=$FileManagement->saveFile($_FILES['picture_emp'],$id_emp);
        }
        else{
            $picture_emp=null;
        }

        if(isset($_FILES['url_cv_emp']) && $_FILES['url_cv_emp']['name'] !== ''){
            $FileManagement=new FileManagement();
            $url_cv_emp=$FileManagement->saveFile($_FILES['url_cv_emp'],$id_emp);
        }
        else{
            $url_cv_emp=null;
        }

        return  $EmployeeRepository->createEmployee([$id_emp, $id_person,$function_emp, $description_emp, $url_cv_emp,$picture_emp,1,$this->currentDate]);
    }

    function updatePersonEmployee(){
        $errorMSG = "";
        $errorMSG= $this->verifPerson($errorMSG);
    
        if(empty($errorMSG)){
            $result=$this->updatePerson($_POST);
            if($result){
                $id_person = trim(htmlspecialchars(strip_tags($_POST['id_person'])));
                $this->deleteCountryVisited($id_person);
                $this->addCountryVisited($id_person,$_POST);
                return $this->messageCUD(true,'Informations personnelles commune de l\'employé modifier  avec succès','');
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

    function updateInfoEmployee(){
        $errorMSG = "";
        $errorMSG= $this->verifEmployee($errorMSG);
    
        if(!empty($errorMSG)){
            return $this->messageCUD(false,'',$errorMSG);
        }
        else{
            $resultEmployee= $this->updateEmployee();
            return $this->messageCUD($resultEmployee,'Informations personnelles unique de l\'employé modifier  avec succès','erreur dans l\'enregistrement'); 
        }
    }

    function updateEmployee(){
        $EmployeeRepository=new Employee($this->getDB());
    
        $id_emp = trim(htmlspecialchars(strip_tags($_POST['id_emp'])));
        $description_emp = trim(htmlspecialchars(strip_tags($_POST['description_emp'])));
        $function_emp = trim(htmlspecialchars(strip_tags($_POST['function_emp'])));
    
        if(isset($_FILES['picture_emp']) && $_FILES['picture_emp']['name'] !== ''){
            $FileManagement=new FileManagement();
            $picture_emp=$FileManagement->replaceFile($_POST['v_picture_emp'],$_FILES['picture_emp'],$id_emp);
        }
        else{
            $picture_emp=$_POST['v_picture_emp'];
        }
    
        if(isset($_FILES['url_cv_emp']) && $_FILES['url_cv_emp']['name'] !== ''){
            $FileManagement=new FileManagement();
            $url_cv_emp=$FileManagement->replaceFile($_POST['v_url_cv_emp'],$_FILES['url_cv_emp'],$id_emp);
        }
        else{
            $url_cv_emp=$_POST['v_url_cv_emp'];
        }
    
        return $EmployeeRepository->updateEmployee([$function_emp,$description_emp,$url_cv_emp,$picture_emp,$id_emp]);
    
    }

    function deleteEmployee(){
        $EmployeeRepository=new Employee($this->getDB());
        $id_emp = $_POST['id_emp'];
    
        $employee=$EmployeeRepository->findEmployeeByID($id_emp);
    
        if($employee!==null){
            $id_emp=$employee->id_emp;
            $id_person=$employee->id_person;
            $url_cv_emp=$employee->url_cv_emp;
            $picture_emp=$employee->picture_emp;
            
            $numberperson=$this->countPerson($id_person);
    
            if($numberperson===0){
                return $this->messageCUD(false,'','erreur dans la suppresion');
            }
            else if($numberperson===1)
            {
                $this->EmployeeDelete($id_emp,$url_cv_emp,$picture_emp);
            
                $this->deletePerson($id_person);
                return $this->messageCUD(true,'Employé supprimer avec succès','');
            }
            else if($numberperson > 1){
                $this->EmployeeDelete($id_emp,$url_cv_emp,$picture_emp);
                return $this->messageCUD(true,'Employé supprimer avec succès','');
            }
        }
        else{
            return $this->messageCUD(false,'','erreur dans la suppresion');
        }
    }

    function EmployeeDelete($id_emp,$url_cv_emp,$picture_emp){
        $EmployeeRepository=new Employee($this->getDB());
        $EmployeeRepository->deleteEmployee($id_emp);
    
        if($url_cv_emp!=null){
            $FileManagement=new FileManagement();
            $FileManagement->deleteFile($url_cv_emp);
        }
        if($picture_emp!=null){
            $FileManagement=new FileManagement();
            $FileManagement->deleteFile($picture_emp);
        }
    }

    function verifEmployee($errorMSG){
        if (empty($_POST["function_emp"])) {
            $errorMSG .= "<li>une fonction  est Requis</li>";
        }
        elseif (strlen($_POST["function_emp"]) < 3 || strlen($_POST["function_emp"]) > 50) {
            $errorMSG .= "<li>La fonction doit comporter entre 3 et 50 caractères.</li>";
        }
        else if (!preg_match("/^[a-zA-ZÀ-ÿ'\s-]+$/", $_POST["function_emp"])) {
            $errorMSG .= "<li>Le champ fonction ne doit contenir que des lettres, des accents, des tirets, des apostrophes et des espaces.</li>";
        }
    
        if(isset($_FILES['picture_emp']) && $_FILES['picture_emp']['name'] !== ''){
            $FileManagement=new FileManagement();
            if(!in_array(strtolower(pathinfo($_FILES['picture_emp']['name'], PATHINFO_EXTENSION)), array('png', 'jpeg', 'webp', 'gif', 'jpg'))){
                $errorMSG .= "<li>L'extension de l'image est invalide. Les formats acceptés sont : png, jpeg, webp, gif, jpg.</li>";
            }
            elseif(!$FileManagement->isImageValid($_FILES['picture_emp'])){
                $errorMSG .= "<li>L'image est invalide. Veuillez vérifier que l'image est correcte et qu'elle est bien de format jpg, jpeg, gif, webp ou png.</li>";
            }
        }
    
    
        if(isset($_FILES['url_cv_emp']) && $_FILES['url_cv_emp']['name'] !== ''){
            $FileManagement=new FileManagement();
    
            if(strtolower(pathinfo($_FILES['url_cv_emp']['name'], PATHINFO_EXTENSION)) !== 'pdf'){
                $errorMSG .= "<li>L'extension du fichier CV est invalide. Seul le format PDF est accepté.</li>";
            }
            elseif(!$FileManagement->isPdfValid($_FILES['url_cv_emp'])){
                $errorMSG .= "<li>Le fichier CV est invalide. Veuillez vérifier que le fichier est bien un PDF valide.</li>";
            }
        }
    
        if(!empty(trim($_POST["description_emp"]))){
            if (strlen($_POST["description_emp"]) < 10 || strlen($_POST["description_emp"]) > 500) {
                $errorMSG .= "<li>La description doit comporter entre 10 et 500 caractères.</li>";
            }
        }
        return $errorMSG;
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

        if (empty($_POST["nif_or_cin_person"])) {
            $errorMSG .= "<li>un CIN/NIF  est Requis</li>";
        }
        elseif (strlen($_POST["nif_or_cin_person"]) < 10 || strlen($_POST["nif_or_cin_person"]) > 10) {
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

        if (empty($_POST["email_person"])) {
            $errorMSG .= "<li>L'adresse email est requise.</li>";
        }
        elseif (!filter_var($_POST["email_person"], FILTER_VALIDATE_EMAIL)) {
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
}