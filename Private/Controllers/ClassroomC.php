<?php 
namespace App\Controllers;

use App\Models\Classroom;

class ClassroomC extends Controller{
    public function listAll(){
        $classroomRepository=new Classroom($this->getDB());
        $allClassroom=$classroomRepository->findAllClassroom();
        return $this->view('admin.classroom',compact('allClassroom'));
    }

    public function checkClassroom() 
    {
        $name_classroom = isset($_POST['name_classroom']) ?  trim(htmlspecialchars($_POST['name_classroom'], ENT_QUOTES, 'UTF-8')) : '';
        $v_name_classroom = isset($_POST['v_name_classroom']) ?  trim(htmlspecialchars($_POST['v_name_classroom'], ENT_QUOTES, 'UTF-8')) : '';
    
        if ($name_classroom === $v_name_classroom) {
            echo "true";
            return;
        }
    
        $classroomRepository=new Classroom($this->getDB());
        $verif = $classroomRepository->findClassroomByName($name_classroom);
    
        if ($verif !== null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    function addClassroom()
    {
        $classroomRepository=new Classroom($this->getDB());
        $name_classroom = trim(htmlspecialchars(strip_tags($_POST['name_classroom'])));
        $verif=$classroomRepository->saveClassroom([null,$name_classroom,$this->currentDate]);
        return $this->messageCUD($verif,'Salle insérer avec succès','Insertion échoué pour des raisons systématiques');
    }

    function updateClassroom()
    {
        $classroomRepository=new Classroom($this->getDB());
        $name_classroom = trim(htmlspecialchars(strip_tags($_POST['name_classroom'])));
        $id_classroom = trim(htmlspecialchars(strip_tags($_POST['id_classroom'])));
        $verif=$classroomRepository->updateClassroom($name_classroom,$id_classroom);
        return $this->messageCUD($verif,'Salle modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    function deleteClassroom(){
        $classroomRepository=new Classroom($this->getDB());
        $id_classroom = trim(htmlspecialchars(strip_tags($_POST['id_classroom'])));
        $verif=$classroomRepository->deleteClassroom($id_classroom);
        return $this->messageCUD($verif,'Salle supprimmer avec succès','');
    }

}