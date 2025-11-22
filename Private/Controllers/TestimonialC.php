<?php
namespace App\Controllers;

use App\Lib\FileManagement;
use App\Models\Testimonial;

class TestimonialC extends Controller{
    public function allTestimonial(){
        $testimonialRepository=new Testimonial($this->getDB());
        $alltestimonials=$testimonialRepository->viewTestimonials();
        return $this->view('admin.testimonial',compact('alltestimonials'));
    }

    public function checkTestimonial() 
    {
        $name_testimonial = isset($_POST['name_testimonial']) ?  trim(htmlspecialchars($_POST['name_testimonial'], ENT_QUOTES, 'UTF-8')) : '';
        $v_name_testimonial = isset($_POST['v_name_testimonial']) ?  trim(htmlspecialchars($_POST['v_name_testimonial'], ENT_QUOTES, 'UTF-8')) : '';
    
        if ($name_testimonial === $v_name_testimonial) {
            echo "true";
            return;
        }
    
        $testimonialRepository=new Testimonial($this->getDB());
        $verif = $testimonialRepository->checkNameTestimonialExist($name_testimonial);
    
        if ($verif !== null) {
            echo "false";
        } else {
            echo "true";
        }
    }

    public function insertTestimonial() {
        $testimonialRepository=new Testimonial($this->getDB());
        $name_testimonial = trim(htmlspecialchars(strip_tags($_POST['name_testimonial'])));
        $profession_testimonial = trim(htmlspecialchars(strip_tags($_POST['profession_testimonial'])));
        $description_testimonial = trim(htmlspecialchars(strip_tags($_POST['description_testimonial'])));
        
        $FileManagement=new FileManagement();
        $image_testimonial=$FileManagement->saveFile($_FILES['image_testimonial'],'testimonial'.$name_testimonial);

        $verif=$testimonialRepository->createTestimonial([null,$name_testimonial,$profession_testimonial,$description_testimonial,$image_testimonial,$this->currentDate]);
        return $this->messageCUD($verif,'Témoignage ajouter avec succès','Insertion échoué pour des raisons systématiques');
    }

    public function editTestimonial(){
        $testimonialRepository=new Testimonial($this->getDB());
        $id_testimonial = trim(htmlspecialchars(strip_tags($_POST['id_testimonial'])));
        $name_testimonial = trim(htmlspecialchars(strip_tags($_POST['name_testimonial'])));
        $v_name_testimonial = trim(htmlspecialchars(strip_tags($_POST['v_name_testimonial'])));
        $profession_testimonial = trim(htmlspecialchars(strip_tags($_POST['profession_testimonial'])));
        $description_testimonial = trim(htmlspecialchars(strip_tags($_POST['description_testimonial'])));
        $FileManagement=new FileManagement();

        if (!empty($_FILES["image_testimonial"]["tmp_name"])) {
            $image_testimonial=$FileManagement-> replaceFile($_POST['v_image_testimonial'],$_FILES['image_testimonial'],'testimonial'.$name_testimonial);
        }
        else{
            if($name_testimonial!=$v_name_testimonial)
            {
                $image_testimonial=$FileManagement->renameFile($_POST['v_image_testimonial'],'testimonial'.$name_testimonial);
            }
            else{
                $image_testimonial = trim($_POST['v_image_testimonial']);

            }
        }

        $verif=$testimonialRepository->updateTestimonial([$name_testimonial,$profession_testimonial,$description_testimonial,$image_testimonial,$id_testimonial]);
        return $this->messageCUD($verif,'Témoignage modifier avec succès','Modification échoué pour des raisons systématiques');
    }

    public function deleteTestimonial(){
        $testimonialRepository=new Testimonial($this->getDB());
        $id_testimonial = trim(htmlspecialchars(strip_tags($_POST['id_testimonial'])));
        $image_testimonial = trim(htmlspecialchars(strip_tags($_POST['image_testimonial'])));
        $verif=$testimonialRepository->deleteTestimonial($id_testimonial);

        if($verif){
            $FileManagement=new FileManagement();
            $FileManagement->deleteFile($image_testimonial);

            return $this->messageCUD(true,'Témoignage supprimer avec succès','');
        }
        else{
            return $this->messageCUD(false,'','Suppression échoué pour des raisons systématiques');
        }
    }
}