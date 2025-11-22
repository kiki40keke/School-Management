<?php

namespace App\Controllers;

use App\Models\Course;
use App\Models\Program;
use App\Models\Session;
use App\Lib\FileManagement;
use App\Models\TimeTraining;
use App\Models\TypeTraining;
use App\Controllers\Controller;

class ProgramC extends Controller
{

  public function listAdminProgram()
  {
    $typeProgramRepository = new TypeTraining($this->getDB());
    $alltypeprogram = $typeProgramRepository->findAllTypeProgram();

    $timeProgramRepository = new TimeTraining($this->getDB());
    $alltimeprogram = $timeProgramRepository->findAllTimeProgram();

    $programRepository = new Program($this->getDB());

    $allprogram = $programRepository->findAllProgram();

    return $this->view('admin.program', compact('alltypeprogram', 'alltimeprogram', 'allprogram'));
  }

  public function programAdminSingle($id_program)
  {
    $programRepository = new Program($this->getDB());
    $program = $programRepository->findProgramById($id_program);

    if ($program == null) {
      header("Location:" . $this->generatepath('admin-program'));
    }

    $session = $programRepository->countSession($id_program);

    $allsession = $programRepository->listSessionByProgram($id_program);

    $typeProgramRepository = new TypeTraining($this->getDB());
    $alltypeprogram = $typeProgramRepository->findAllTypeProgram();

    $timeProgramRepository = new TimeTraining($this->getDB());
    $alltimeprogram = $timeProgramRepository->findAllTimeProgram();

    $courseRepository = new Course($this->getDB());

    $allcourse = $courseRepository->findAllCourse();

    $allcourseprogram = $courseRepository->findAllCourseByProgram($id_program);

    $numbercourse = $courseRepository->countCourse($id_program);

    return $this->view('admin.programsingle', compact(
      'program',
      'session',
      'allsession',
      'alltypeprogram',
      'alltimeprogram',
      'allcourse',
      'allcourseprogram',
      'numbercourse'
    ));
  }

  public function viewClientPogram()
  {
    $typeProgramRepository = new TypeTraining($this->getDB());
    $alltypeprogram = $typeProgramRepository->findAllTypeProgram();

    $programRepository = new Program($this->getDB());

    $allprogram = $programRepository->findAllProgram();
    return $this->view('client.program', compact('alltypeprogram', 'allprogram'));
  }

  public function viewClientProgramSingle($id_program)
  {
    $programRepository = new Program($this->getDB());
    $program = $programRepository->findProgramById($id_program);

    if ($program == null) {
      $this->Redirection($this->generatepath('client-program'));
    }

    $session = $programRepository->countSession($id_program);

    $courseRepository = new Course($this->getDB());

    $numbercourse = $courseRepository->countCourse($id_program);

    $sessiondb = new Session($this->getDB());
    
    $starts = $sessiondb->findAllSession();
    foreach($starts as $start){
      $id_session_promo= $start->id_session_promo;
      $detailSession=$programRepository->findFeeProgramBySession($id_session_promo,$id_program);
      if($detailSession!=null){
        break;
      }
      
    }

    $allprogram = $programRepository->findAllProgram();


    $this->view('client.programSingle', compact('program', 'session','detailSession','numbercourse','allprogram'));
  }


  public function checkProgram()
  {
    $verif = $this->checkNameProgram();
    if ($verif == true) {
      echo "true";
    }else {
      echo "false";
    }
  }

  private function checkNameProgram(): bool
  {
    $name_program = isset($_POST['name_program']) ? trim(htmlspecialchars($_POST['name_program'], ENT_QUOTES, 'UTF-8')) : '';
    $v_name_program = isset($_POST['v_name_program']) ?  trim(htmlspecialchars($_POST['v_name_program'], ENT_QUOTES, 'UTF-8')) : '';

    if ($name_program === $v_name_program) {
      return true;
    } 
    else 
    {
      $programRepository = new Program($this->getDB());
      if($programRepository->findProgramByName($name_program)==null){
        return true;
      }
      else{
        return false;
      }
    }
  }

  function verifProgram(string $errorMSG): string
  {
    if (empty($_POST["name_program"])) {
      $errorMSG .= "<li>Titre  programme requis</li>";
    } elseif (strlen($_POST["name_program"]) < 3 || strlen($_POST["name_program"]) > 100) {
      $errorMSG .= "<li> le nom doit comporter entre 3 et 100 caractères.</li>";
    } else {

      $verif = $this->checkNameProgram();
      if (!$verif) {
        $errorMSG .= "<li>Ce nom de programme existe déjà</li>";
      }
    }

    if (empty($_POST["id_program_duration"])) {
      $errorMSG .= "<li>Durer programme requis</li>";
    }

    if (empty($_POST["id_program_type"])) {
      $errorMSG .= "<li>Type  programme requis</li>";
    }


    if (empty($_POST["profile_program"])) {
      $errorMSG .= "<li>une présentation du formation est requise</li>";
    } else if (strlen($_POST["profile_program"]) < 10) {
      $errorMSG .= "<li> la présentation doit comporter minimum 10 caractères.</li>";
    }

    if (empty($_POST["description_program"])) {
      $errorMSG .= "<li>une description du formation est requise</li>";
    } else if (strlen($_POST["description_program"]) < 10) {
      $errorMSG .= "<li> la description doit comporter minimum 10 caractères.</li>";
    }
    if (empty($_POST["course_grid_program"])) {
      $errorMSG .= "<li>une grille de cours du formation est requise</li>";
    } else if (strlen($_POST["course_grid_program"]) < 10) {
      $errorMSG .= "<li> la grille de cours doit comporter minimum 10 caractères.</li>";
    }

    if (empty($_POST["seo_program"])) {
      $errorMSG .= "<li>le référencement  du formation est requise</li>";
    } elseif (strlen($_POST["seo_program"]) < 10 || strlen($_POST["seo_program"]) > 150) {
      $errorMSG .= "<li> le référencement doit comporter entre 3 et 100 caractères.</li>";
    }

    return $errorMSG;
  }

  public function verifPicture($errorMSG)
  {
    if (isset($_FILES['picture_program']) && $_FILES['picture_program']['name'] !== '') {
      $FileManagement = new FileManagement();
      if (!in_array(strtolower(pathinfo($_FILES['picture_program']['name'], PATHINFO_EXTENSION)), array('png', 'jpeg', 'webp', 'gif', 'jpg'))) {
        $errorMSG .= "<li>L'extension de l'image est invalide. Les formats acceptés sont : png, jpeg, webp, gif, jpg.</li>";
      } elseif (!$FileManagement->isImageValid($_FILES['picture_program'])) {
        $errorMSG .= "<li>L'image est invalide. Veuillez vérifier que l'image est correcte et qu'elle est bien de format jpg, jpeg, gif, webp ou png.</li>";
      }
    }

    if (isset($_FILES['file_program']) && $_FILES['file_program']['name'] !== '') {
      $FileManagement = new FileManagement();
      if (!in_array(strtolower(pathinfo($_FILES['file_program']['name'], PATHINFO_EXTENSION)), array('pdf'))) {
        $errorMSG .= "<li>L'extension du fichier est invalide. Les formats acceptés sont : pdf.</li>";
      } elseif (!$FileManagement->isPdfValid($_FILES['file_program'])) {
        $errorMSG .= "<li>Le fichier est invalide. Veuillez vérifier que le fichier est correct et qu'elle est bien de format pdf.</li>";
      }
    }

    return $errorMSG;
  }

  function addProgram()
  {
    $programRepository = new Program($this->getDB());
    $name_program = trim(htmlspecialchars(strip_tags($_POST['name_program'])));
    $id_program_type = trim($_POST['id_program_type']);
    $id_program_duration = trim($_POST['id_program_duration']);
    $profile_program = trim($_POST['profile_program']);
    $description_program = trim($_POST['description_program']);
    $course_grid_program = trim($_POST['course_grid_program']);
    $seo_program = trim(htmlspecialchars(strip_tags($_POST['seo_program'])));

    $id_program = $programRepository->generateProgramID();

    if (isset($_FILES['picture_program']) && $_FILES['picture_program']['name'] !== '') {
      $FileManagement = new FileManagement();
      $picture_program = $FileManagement->saveFile($_FILES['picture_program'], $id_program);
    } else {
      $picture_program = null;
    }

    if (isset($_FILES['file_program']) && $_FILES['file_program']['name'] !== '') {
      $FileManagement = new FileManagement();
      $file_program = $FileManagement->saveFile($_FILES['file_program'], $id_program);
    } else {
      $file_program = null;
    }

    return $programRepository->createProgram([
      $id_program, $id_program_duration, $id_program_type, $name_program,
      $profile_program, $description_program, $course_grid_program, $picture_program,$file_program,$seo_program, true, $this->currentDate
    ]);
  }

  function saveProgram()
  {
    $errorMSG = "";

    $errorMSG = $this->verifProgram($errorMSG);

    $errorMSG = $this->verifPicture($errorMSG);

    if (empty($errorMSG)) {
      $verif = $this->addProgram();
      return $this->messageCUD($verif, 'Programme inserer avec succès', 'erreur dans l\'enregistrement');
    } else {
      return $this->messageCUD(false, '',$errorMSG);
    }
  }

  function updateProgram()
  {
    $errorMSG = "";
    $errorMSG = $this->verifProgram($errorMSG);

    if (empty($errorMSG)) {
      $verif = $this->programUpdate();
      return $this->messageCUD($verif, 'Programme modifier avec succès', 'erreur dans la modification');
    } else {
      return $this->messageCUD(false, '', $errorMSG);
    }
  }

  function programUpdate()
  {
    $programRepository = new Program($this->getDB());

    $id_program = trim($_POST['id_program']);
    $name_program = trim(htmlspecialchars(strip_tags($_POST['name_program'])));
    $id_program_type = trim($_POST['id_program_type']);
    $id_program_duration = trim($_POST['id_program_duration']);
    $profile_program = trim($_POST['profile_program']);
    $description_program = trim($_POST['description_program']);
    $course_grid_program = trim($_POST['course_grid_program']);
    $seo_program = trim(htmlspecialchars(strip_tags($_POST['seo_program'])));

    if (empty($_FILES["picture_program"]["tmp_name"])) {
      $picture_program = trim($_POST['vpicture_program']);
    } else {
      $FileManagement = new FileManagement();
      $picture_program = $FileManagement->replaceFile($_POST['vpicture_program'], $_FILES['picture_program'], $id_program);
    }

    if (empty($_FILES["file_program"]["tmp_name"])) {
      $file_program = trim($_POST['vfile_program']);
    } else {
      $FileManagement = new FileManagement();
      $file_program = $FileManagement->replaceFile($_POST['vfile_program'], $_FILES['file_program'], $id_program);
    }

    return $programRepository->updateProgram([
      $id_program_duration, $id_program_type, $name_program,
      $profile_program, $description_program, $course_grid_program, $picture_program,$file_program, $seo_program, $id_program
    ]);
  }



  function deleteProgram()
  {
    $id_program = htmlspecialchars($_POST['id_program']);

    $program = $this->ProgramDelete($id_program);
    return $this->messageCUD($program, 'Programme supprimer avec succès', 'la supression du programme a echoue', true);
  }

  public function ProgramDelete(string $id_program): bool
  {
    $programRepository = new Program($this->getDB());
    $program = $programRepository->findProgramById($id_program);

    if ($program != null) {
      $FileManagement = new FileManagement();
      $FileManagement->deleteFile($program->picture_program);
      $FileManagement->deleteFile($program->file_program);

      return $programRepository->deleteProgram($program->id_program);
    } else {
      return false;
    }
  }

  public function listFee()
  {
    $programRepository = new Program($this->getDB());

    $allprogram = $programRepository->findAllProgram();

    $sessionRepository = new Session($this->getDB());
    $allsession = $sessionRepository->findAllSession();

    $allfee = $programRepository->findAllFeeProgram();

    return $this->view('admin.programfee', compact('allprogram', 'allsession', 'allfee'));
  }

  public function saveFee()
  {
    $programRepository = new Program($this->getDB());
    $id_session_promo = trim($_POST['id_session_promo']);
    $id_program = trim($_POST['id_program']);
    $registration_fee = trim($_POST['registration_fee']);
    $entrance_fee = trim($_POST['entrance_fee']);
    $enabled_month_fee = trim($_POST['enabled_month_fee']);
    $session_or_month_fee = trim($_POST['session_or_month_fee']);
    $total_fee_program = trim($_POST['total_fee_program']);
    $details_fee_program = trim($_POST['details_fee_program']);

    $result = $programRepository->saveFeeProgram([null, $id_program, $id_session_promo, $registration_fee, $entrance_fee, $enabled_month_fee, $session_or_month_fee, $total_fee_program, $details_fee_program, $this->currentDate]);
    return $this->messageCUD($result, 'Frais de programme ajouter avec succès', '');
  }

  public function searchFee()
  {
    $id_fee_program = $_POST['id'];
    $programRepository = new Program($this->getDB());
    $fee = $programRepository->findFeeProgramById($id_fee_program);

    $name_program = $fee->name_program;
    $start_session = $fee->start_session;
    $registration_fee = $fee->registration_fee;
    $entrance_fee = $fee->entrance_fee;
    $enabled_month_fee = $fee->enabled_month_fee;
    $session_or_month_fee = $fee->session_or_month_fee;
    $total_fee_program = $fee->total_fee_program;
    $details_fee_program = $fee->details_fee_program;

    $form = '';

    $form .= '<div class="row">
        <div class="form-group col-md-6">
      
          <label for="registration_fee">Frais d\'inscription</label>
          <input type="number" class="form-control" value="' . $registration_fee . '"  name="registration_fee" >
          
      </div>
  
      <div class="form-group col-md-6">
      
          <label for="entrance_fee">Frais d\'entrée</label>
          <input type="number" class="form-control" value="' . $entrance_fee . '"  name="entrance_fee">
          
      </div>
    
    </div>';
    $form .= '<div class="row">
    <div class="form-group col-md-4">
        
        <label>Type de versement</label>
        <select class="form-control"    name="enabled_month_fee">
            <option  value="">Choisir une type</option>';

    $form .= '<option value="oui"';
    if ($enabled_month_fee == "oui") {
      $form .= ' selected';
    }
    $form .= '>Versement mensuel</option>';

    $form .= '<option value="non"';
    if ($enabled_month_fee == "non") {
      $form .= ' selected';
    }
    $form .= '>Versement par session</option>';

    $form .= '</select>
    
    </div>
  
    <div class="form-group col-md-4">
        <label for="session_or_month_fee">Versement</label>
        <input type="number" class="form-control" value="' . $session_or_month_fee . '"  name="session_or_month_fee" >
    </div>
  
    <div class="form-group col-md-4">
        <label for="total_fee_program">Frais Total</label>
        <input type="number" class="form-control" value="' . $total_fee_program . '"  name="total_fee_program" >
    </div>
  
    <input type="hidden" name="id_fee_program" value="' . $id_fee_program . '" >
  
  
    </div>';

    $form .= '<div class="row">
    <div class="form-group col-md-12">
    <label for="details_fee_program" class="form-label">Details </label>
  
        <textarea class="form-control summernote" name="details_fee_program" id="details_fee_programs"  rows="4" cols="150">' . $details_fee_program . '</textarea>
    </div>
    </div>';

    $form .= ' 
    <div class="form-group">
        <div class="progress d-none">
            <div class="progress-bar" style="width:0%">0%</div>
        </div>
    </div>
    ';


    echo json_encode(['name' => $name_program . ' Session:' . $start_session, 'msg' => $form]);
  }

  function updateFee()
  {
    $programRepository = new Program($this->getDB());
    $id_fee_program  = trim($_POST['id_fee_program']);
    $registration_fee = trim($_POST['registration_fee']);
    $entrance_fee = trim($_POST['entrance_fee']);
    $enabled_month_fee = trim($_POST['enabled_month_fee']);
    $session_or_month_fee = trim($_POST['session_or_month_fee']);
    $total_fee_program = trim($_POST['total_fee_program']);
    $details_fee_program = trim($_POST['details_fee_program']);

    $result = $programRepository->updateFeeProgram([$registration_fee, $entrance_fee, $enabled_month_fee, $session_or_month_fee, $total_fee_program, $details_fee_program, $id_fee_program]);
    return $this->messageCUD($result, 'Frais de programme modifier avec succès', '');
  }

  function deleteFee()
  {
    $programRepository = new Program($this->getDB());
    $id_fee_program  = trim($_POST['id_fee_program']);
    $result = $programRepository->deleteFeeProgram($id_fee_program);
    return $this->messageCUD($result, 'Frais de programme supprimer avec succès', '');
  }

  public function checkFee()
  {
    $programRepository = new Program($this->getDB());

    $id_session_promo = trim(htmlspecialchars(strip_tags($_POST['id_session_promo'])));
    $id_program = trim(htmlspecialchars(strip_tags($_POST['id_program'])));
    $verif = $programRepository->checkFeeProgramExist($id_program, $id_session_promo);
    if ($verif != null) {
      echo "false";
    } else {
      echo "true";
    }
  }


  function incrementSession()
  {
    $programRepository = new Program($this->getDB());
    $id_program = htmlspecialchars($_POST['id_program']);
    $session = $programRepository->countSession($id_program);
    $number_session_program = $session + 1;
    $result = $programRepository->saveSession([null, $id_program, $number_session_program, $this->currentDate]);
    return $this->messageCUD($result, 'Session ' . $number_session_program . ' ajouter avec succès', '');
  }

  function decrementSession()
  {
    $programRepository = new Program($this->getDB());
    $id_program = htmlspecialchars($_POST['id_program']);
    $session = $programRepository->countSession($id_program);
    if ($session > 0) { // vérifie qu'il y a au moins une session à supprimer
      $verif = $programRepository->deleteSession($session, $id_program); // supprime la dernière session
      return $this->messageCUD($verif, 'La dernière session a été supprimée avec succès', 'Impossible de supprimer la dernière session car il n\'y a pas de session existante pour cette formation');
    } else {
      return $this->messageCUD(false, '', 'Impossible de supprimer la dernière session car il n\'y a pas de session existante pour cette formation');
    }
  }
}
