<?php
namespace App\Controllers;

use App\Models\Galery;
use App\Models\Program;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Controllers\Controller;

class HomeC extends Controller{
    public function admin() {
        $program=(new Program($this->getDB()))->countProgram();
        $teacher=(new Teacher($this->getDB()))->countTeacher();
        $student=(new Student($this->getDB()))->countStudent();
        $requestStudent=(new Student($this->getDB()))->countRequestAdmission();
        return $this->view('admin.home',compact('program','teacher','student','requestStudent'));
    }
    public function client(){
        $programRepository=new Program($this->getDB());
        $allprogram=$programRepository->findAllProgramLimit();

        $testimonialRepository=new Testimonial($this->getDB());
        $alltestimonials=$testimonialRepository->viewTestimonials();

        $galleryRepository=new Galery($this->getDB());
        $allpicture=$galleryRepository->findAllGaleryLimit();

        return $this->view('client.home',compact('allprogram','alltestimonials','allpicture'));
    }
}