<?php
namespace App\Controllers;

use App\Models\Program;
use App\Models\TimeTraining;
use App\Models\TypeTraining;
use App\Controllers\ProgramC;

class VariationTrainingC extends ProgramC{
    public function allVariation()  {
        $typetraining=new TypeTraining($this->getDB());
        $alltype=$typetraining->findAllTypeProgram();
        $timetraining=new TimeTraining($this->getDB());
        $alltime=$timetraining->findAllTimeProgram();

        return $this->view('admin.variation',compact('alltype','alltime'));
    }

    function insertTime()
    {
        $timeProgramRepository=new TimeTraining($this->getDB());
        (int) $range_program_duration = trim(htmlspecialchars($_POST['range_program_duration'], ENT_QUOTES, 'UTF-8')) ;

       $result= $timeProgramRepository->createTimeProgram([null,$range_program_duration,$this->currentDate]);
        //
        return $this->messageCUD($result,'Durer programme inserer avec succès','');
    }

    function updateTime()
    {
        $timeProgramRepository=new TimeTraining($this->getDB());
       (int) $range_program_duration = trim(htmlspecialchars($_POST['range_program_duration'], ENT_QUOTES, 'UTF-8')) ;
       (int) $id_program_duration = trim(htmlspecialchars($_POST['id_program_duration'], ENT_QUOTES, 'UTF-8')) ;
    
       $result= $timeProgramRepository->updateTimeProgram($id_program_duration,$range_program_duration);
       return $this->messageCUD($result,"Durer programme modifier avec succès",'',true);    
    }

    public function checkTime() 
    {
        $range_program_duration = isset($_POST['range_program_duration']) ? (int) trim(htmlspecialchars($_POST['range_program_duration'], ENT_QUOTES, 'UTF-8')) : 0;
        $v_range_program_duration = isset($_POST['v_range_program_duration']) ? (int) trim(htmlspecialchars($_POST['v_range_program_duration'], ENT_QUOTES, 'UTF-8')) : 0;
    
        if ($range_program_duration === $v_range_program_duration) {
            echo "true";
            return;
        }
    
        $timeProgramRepository=new TimeTraining($this->getDB());
        $verif = $timeProgramRepository->findTimeProgramByTime($range_program_duration);
    
        if ($verif !== null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    function deleteTime()
    {
        $timeProgramRepository=new TimeTraining($this->getDB());
        (int) $id_program_duration = trim(htmlspecialchars(strip_tags($_POST['id_program_duration'])));
     
        $programRepository=new Program($this->getDB());
    
        $times=$programRepository->findAllProgramByTime($id_program_duration);
    
        foreach($times as $time){
            $this->ProgramDelete((string)$time->id_program);
            
        }
    
       $result= $timeProgramRepository->deleteTimeProgram($id_program_duration);
       return $this->messageCUD($result,'Durer programme supprimer avec succès','',true);
    }

    function insertType()
    {
        $typeProgramRepository=new TypeTraining($this->getDB());
        $title_program_type = trim(htmlspecialchars($_POST['title_program_type'], ENT_QUOTES, 'UTF-8')) ;
        $result= $typeProgramRepository->createTypeProgram($title_program_type,$this->currentDate);
        return $this->messageCUD($result,'Type programme inserer avec succès','');
    }

    function updateType()
    {
        $typeProgramRepository=new TypeTraining($this->getDB());
        (int)$id_program_type = trim(htmlspecialchars(strip_tags($_POST['id_program_type'])));
        (string)$title_program_type = trim(htmlspecialchars(strip_tags($_POST['title_program_type'])));
        $result= $typeProgramRepository->updateTypeProgram($id_program_type,$title_program_type);
        return $this->messageCUD($result,'Type programme modifier avec succès','');
    }

    public function checkType() 
    {
        $title_program_type = isset($_POST['title_program_type']) ? (int) trim(htmlspecialchars($_POST['title_program_type'], ENT_QUOTES, 'UTF-8')) : 0;
        $v_title_program_type = isset($_POST['v_title_program_type']) ? (int) trim(htmlspecialchars($_POST['v_title_program_type'], ENT_QUOTES, 'UTF-8')) : 0;
    
        if ($title_program_type === $v_title_program_type) {
            echo "true";
            return;
        }
    
        $timeProgramRepository=new TypeTraining($this->getDB());
        $verif = $timeProgramRepository->findTypeProgramByTitle($title_program_type);
    
        if ($verif !== null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    function deleteType()
    {
        $typeProgramRepository=new TypeTraining($this->getDB());
        (int)$id_program_type = trim(htmlspecialchars(strip_tags($_POST['id_program_type'])));
    
        $programRepository=new Program($this->getDB());
    
        $types=$programRepository->findAllProgramByType($id_program_type);
    
        foreach($types as $type){
            $this->ProgramDelete((string)$type->id_program);
        }
    
      $result=$typeProgramRepository->deleteTypeProgram($id_program_type);

        $this->messageCUD($result,'Type programme supprimer avec succès','');
    }
    
}