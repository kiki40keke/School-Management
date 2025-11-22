<?php
namespace App\Controllers;

use App\Models\Course;

class CourseC extends Controller{
    public function listAdminCourse(){
        $courseRepository=new Course($this->getDB());

        $allcourse=$courseRepository->findAllCourse();
        return $this->view('admin.course',compact('allcourse'));
    }

    public function checkCourse() 
    {
        $name_course = isset($_POST['name_course']) ?  trim(htmlspecialchars($_POST['name_course'], ENT_QUOTES, 'UTF-8')) : '';
        $v_name_course = isset($_POST['v_name_course']) ?  trim(htmlspecialchars($_POST['v_name_course'], ENT_QUOTES, 'UTF-8')) : '';
    
        if ($name_course === $v_name_course) {
            echo "true";
            return;
        }
    
        $courseRepository=new Course($this->getDB());
        $verif = $courseRepository->findCourseByName($name_course);
    
        if ($verif !== null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    function addCourse()
    {
        $courseRepository=new Course($this->getDB());    
        $name_course = trim($_POST['name_course']);
        $id_course=$courseRepository->generateCourseID();
        $result=$courseRepository->saveCourse([$id_course,$name_course,$this->currentDate]);
        return $this->messageCUD($result,'Cours ajouter avec succès','');
    }

    function editCourse(){
        $courseRepository=new Course($this->getDB());    
        $name_course = trim($_POST['name_course']);
        $id_course = trim($_POST['id_course']);
        $result= $courseRepository->updateCourse($name_course,$id_course);
        return $this->messageCUD($result,'Modification effectuer avec succès','');
    }

    function deleteCourse(){
        $courseRepository=new Course($this->getDB());    
        $id_course = trim($_POST['id_course']);
        $result=$courseRepository->deleteCourse($id_course);
        return $this->messageCUD($result,'Suppression effectuer avec succès','');
    }

    function checkAffiliate(){
        $courseRepository=new Course($this->getDB());    
        $id_course = trim(htmlspecialchars(strip_tags($_POST['id_course'])));
        $id_session_program = trim(htmlspecialchars(strip_tags($_POST['id_session_program'])));
        $verif=$courseRepository->findCourseByProgram($id_session_program,$id_course);
        if($verif!=null){
            echo "false";
        }
        else{
            echo "true";
        }
    }

    function affiliateCourse(){
        $courseRepository=new Course($this->getDB());    
        $id_session_program = trim($_POST['id_session_program']);
        $id_course = trim($_POST['id_course']);
        $result= $courseRepository->affiliateCourseByProgram([null,$id_session_program,$id_course,$this->currentDate]);
        return $this->messageCUD($result,'Affiliation effectuer avec succès','');
    }

    function deaffiliateCourse(){
        $courseRepository=new Course($this->getDB());    
        $id_course_program = trim($_POST['id_course_program']);
        $result=$courseRepository->deAffiiationCourse($id_course_program);
        return $this->messageCUD($result,'Desaffiliation effectuer avec succès','');
    }

    public function viewHtmlCourse() {
        $id_program = trim(htmlspecialchars(strip_tags($_POST['id_program'])));
        $courseRepository=new Course($this->getDB());
        $allcourseprogram=$courseRepository->findAllCourseByProgram($id_program);
        $courses='<option  value="">-- Sélectionner --</option>';
        foreach($allcourseprogram as $course){
            $courses.="<option value='$course->id_course_program'>$course->name_course</option>";
            PHP_EOL;
        }
        echo $courses;
    }


}