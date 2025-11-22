<?php
namespace App\Controllers;

use App\Models\Person;
use App\Models\Country;
use App\Lib\FileManagement;
use App\Models\Administration;

class TeamC extends PersonC{
    public function allTeam(){
        $AdministrationRepository=new Administration($this->getDB());
        $alladministrartion=$AdministrationRepository->findAllAdministration();
        return $this->view('admin.teameta',compact('alladministrartion'));
    }

    public function teamForm(){
        $countryRepository=new Country($this->getDB());
        $allcommune=$countryRepository->listCommune();
        $allcountry=$countryRepository->listCountry();
        return $this->view('admin.teametaform',compact('allcommune','allcountry'));
    }

    public function showSingleTeam($id_admin){
        $AdministrationRepository=new Administration($this->getDB());
        $administration=$AdministrationRepository->findAdministrationByID($id_admin);

        if($administration==null){
            $this->Redirection($this->generatepath('admin-team'));
        }

        $PersonRepository=new Person($this->getDB());
        $personn=$PersonRepository->findPersonByID($administration->id_person);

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

        return $this->view('admin.teamSingle',compact('administration','personn','place_of_birth_person','city_person','countrys','countryList','allcommune','allcountry'));
    }

    public function InsertTeam()  {
        if(isset($_POST['id_member'])) 
        {
            $this->addExistPersonAdministration();
        }
        else{
            $this-> addNewPersonAdministration();
        }
    }

    public function updateTeam()  {
        if(isset($_POST['id_person'])) 
        {
            $this->updatePersonAdministration();
        }
        else{
            $this->updateInfoAdministration();
        }
    }

    function addNewPersonAdministration(){
        $errorMSG = "";
        
        $errorMSG= $this->verifPerson($errorMSG);
       
        //teacher
        $errorMSG= $this->verifAdministration($errorMSG);
    
        if(empty($errorMSG)){
    
            $id_person=$this->addperson($_POST);
    
            if($id_person!=null)
            {
                $this->addCountryVisited($id_person,$_POST);
                
               $resultAdministration=$this-> addAdministration($id_person);
               return $this->messageCUD($resultAdministration,'Administrateur embaucher  avec succès','erreur dans l\'enregistrement');                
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

    function addExistPersonAdministration()
    {
        $id_member = trim(htmlspecialchars(strip_tags($_POST['id_member'])));
        $newmenbre = strtoupper($_POST['newmenbre']);

        $id_person=$this->checkMemberExist($id_member,$newmenbre);
        $errorMSG = "";
        $errorMSG= $this->verifAdministration($errorMSG);

        if($id_person==null){
            return $this->messageCUD(false,'','erreur dans l\'enregistrement');
        }
        else  if(!empty($errorMSG)){
            return $this->messageCUD(false,'',$errorMSG);
        }
        else{
            $resultAdministration= $this->addAdministration($id_person);
            return $this->messageCUD($resultAdministration,'Administrateur embaucher  avec succès','erreur dans l\'enregistrement');
        }
    }

    function addAdministration($id_person)
    {
        $AdministrationRepository=new Administration($this->getDB());

        $id_admin =$AdministrationRepository->generateIdAdministration();
        $existingId=$AdministrationRepository->findAdministrationByID($id_admin);

        while($existingId !== null) {
            $id_admin =$AdministrationRepository->generateIdAdministration();
            $existingId=$AdministrationRepository->findAdministrationByID($id_admin);
            
        }
        $function_admin = trim(htmlspecialchars(strip_tags($_POST['function_admin'])));

        if(empty(trim($_POST["description_admin"]))){
            $description_admin =null;
        }
        else{
            $description_admin = trim(htmlspecialchars(strip_tags($_POST['description_admin'])));
        }

        if(isset($_FILES['picture_admin']) && $_FILES['picture_admin']['name'] !== ''){
            $FileManagement=new FileManagement();
            $picture_admin=$FileManagement->saveFile($_FILES['picture_admin'],$id_admin);
        }
        else{
            $picture_admin=null;
        }

        if(isset($_FILES['url_cv_admin']) && $_FILES['url_cv_admin']['name'] !== ''){
            $FileManagement=new FileManagement();
            $url_cv_admin=$FileManagement->saveFile($_FILES['url_cv_admin'],$id_admin);
        }
        else{
            $url_cv_admin=null;
        }

     return  $AdministrationRepository->createAdministration([$id_admin, $id_person, $function_admin, $description_admin, $url_cv_admin,$picture_admin,1,$this->currentDate]);
    }

    function updatePersonAdministration(){
        $errorMSG = "";
    
        $errorMSG= $this->verifPerson($errorMSG);
    
        if(empty($errorMSG)){
            $result=$this->updatePerson($_POST);
            if($result){
                $id_person = trim(htmlspecialchars(strip_tags($_POST['id_person'])));
    
                $this->deleteCountryVisited($id_person);
                $this->addCountryVisited($id_person,$_POST);
                return $this->messageCUD(true,'Informations personnelles commune de l\'administrateur modifier  avec succès','erreur dans la modification');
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

    function updateInfoAdministration(){
        $errorMSG = "";
        $errorMSG= $this->verifAdministration($errorMSG);
    
    
        if(!empty($errorMSG)){
            return $this->messageCUD(false,'',$errorMSG);
        }
        else{
           
            $result= $this->updateAdministration();
            return $this->messageCUD($result,'Informations personnelles unique de l\'administrateur modifier  avec succès','erreur dans l\'enregistrement');
        }
    }

    function updateAdministration(){
        $AdministrationRepository=new Administration($this->getDB());
    
        $id_admin = trim(htmlspecialchars(strip_tags($_POST['id_admin'])));
        $description_admin = trim(htmlspecialchars(strip_tags($_POST['description_admin'])));
        $function_admin = trim(htmlspecialchars(strip_tags($_POST['function_admin'])));
    
        if(isset($_FILES['picture_admin']) && $_FILES['picture_admin']['name'] !== ''){
            $FileManagement=new FileManagement();
            $picture_admin=$FileManagement->replaceFile($_POST['v_picture_admin'],$_FILES['picture_admin'],$id_admin);
        }
        else{
            $picture_admin=$_POST['v_picture_admin'];
        }
    
        if(isset($_FILES['url_cv_admin']) && $_FILES['url_cv_admin']['name'] !== ''){
            $FileManagement=new FileManagement();
            $url_cv_admin=$FileManagement->replaceFile($_POST['v_url_cv_admin'],$_FILES['url_cv_admin'],$id_admin);
        }
        else{
            $url_cv_admin=$_POST['v_url_cv_admin'];
        }
    
        return $AdministrationRepository->updateAdministration([$function_admin, $description_admin, $url_cv_admin, $picture_admin, $id_admin]);
    
    }

    function deleteTeam(){
        $AdministrationRepository=new Administration($this->getDB());
        $id_admin = $_POST['id_admin'];
    
        $administration=$AdministrationRepository->findAdministrationByID($id_admin);
    
        if($administration!==null){
            $id_admin=$administration->id_admin;
            $id_person=$administration->id_person;
            $url_cv_admin=$administration->url_cv_admin;
            $picture_admin=$administration->picture_admin;
            
            $numberperson=$this->countPerson($id_person);
    
            if($numberperson===0){
                return $this->messageCUD(false,'','erreur dans la suppresion');
            }
            else if($numberperson===1)
            {
                $this-> administrationDelete($id_admin,$url_cv_admin,$picture_admin);
                $this->deletePerson($id_person);
                return $this->messageCUD(true,'Administrateur supprimer avec succès','');
            }
            else if($numberperson > 1){
                $this->administrationDelete($id_admin,$url_cv_admin,$picture_admin);
                return $this->messageCUD(true,'Administrateur supprimer avec succès','');
            }
    
    
        }
        else{
            return $this->messageCUD(false,'','erreur dans la suppresion');
        }
    
    }

    function administrationDelete($id_admin,$url_cv_admin,$picture_admin){
        $AdministrationRepository=new Administration($this->getDB());
        $AdministrationRepository->deleteAdministration($id_admin);
    
        if($url_cv_admin!=null){
            $FileManagement=new FileManagement();
            $FileManagement->deleteFile($url_cv_admin);
        }
        if($picture_admin!=null){
            $FileManagement=new FileManagement();
            $FileManagement->deleteFile($picture_admin);
        }
    }

    function verifAdministration($errorMSG)
    {
        if(isset($_FILES['picture_admin']) && $_FILES['picture_admin']['name'] !== ''){
            $FileManagement=new FileManagement();
            if(!in_array(strtolower(pathinfo($_FILES['picture_admin']['name'], PATHINFO_EXTENSION)), array('png', 'jpeg', 'webp', 'gif', 'jpg'))){
                $errorMSG .= "<li>L'extension de l'image est invalide. Les formats acceptés sont : png, jpeg, webp, gif, jpg.</li>";
            }
            elseif(!$FileManagement->isImageValid($_FILES['picture_admin'])){
                $errorMSG .= "<li>L'image est invalide. Veuillez vérifier que l'image est correcte et qu'elle est bien de format jpg, jpeg, gif, webp ou png.</li>";
            }
        }


        if(isset($_FILES['url_cv_admin']) && $_FILES['url_cv_admin']['name'] !== ''){
            $FileManagement=new FileManagement();

            if(strtolower(pathinfo($_FILES['url_cv_admin']['name'], PATHINFO_EXTENSION)) !== 'pdf'){
                $errorMSG .= "<li>L'extension du fichier CV est invalide. Seul le format PDF est accepté.</li>";
            }
            elseif(!$FileManagement->isPdfValid($_FILES['url_cv_admin'])){
                $errorMSG .= "<li>Le fichier CV est invalide. Veuillez vérifier que le fichier est bien un PDF valide.</li>";
            }
        }

        if(!empty(trim($_POST["description_admin"]))){
            if (strlen($_POST["description_admin"]) < 10 || strlen($_POST["description_admin"]) > 500) {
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