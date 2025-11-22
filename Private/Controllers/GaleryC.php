<?php 
namespace App\Controllers;

use App\Models\Galery;
use App\Lib\FileManagement;

class GaleryC extends Controller{
    public function adminListGallery(){
        $galleryRepository=new Galery($this->getDB());
        $allpicture=$galleryRepository->findAllGalery();
         $this->view('admin.gallery',compact('allpicture'));
    }

    public function clientListGallery(){
        $galleryRepository=new Galery($this->getDB());
        $allpicture=$galleryRepository->findAllGalery();
         $this->view('client.gallery',compact('allpicture'));
    }

    public function insertPicture() {
        $galleryRepository=new Galery($this->getDB());
        $title_picture_galery = trim(htmlspecialchars(strip_tags($_POST['title_picture_galery'])));
        $number = rand(100, 999999);
        $FileManagement=new FileManagement();
        $picture_galery=$FileManagement->saveFile($_FILES['picture_galery'],$number.'gallery');

        $verif=$galleryRepository->addPicture([null,$title_picture_galery,$picture_galery,$this->currentDate]);
         $this->messageCUD($verif,'Image ajouter avec succès dans la gallerie','Insertion échoué pour des raisons systématiques');
    }

    public function updatePicture(){
        $galleryRepository=new Galery($this->getDB());
        $title_picture_galery = trim(htmlspecialchars(strip_tags($_POST['title_picture_galery'])));
        $id_picture_galery = trim(htmlspecialchars(strip_tags($_POST['id_picture_galery'])));
        $verif=$galleryRepository->updateGalery($title_picture_galery,$id_picture_galery);
         $this->messageCUD($verif,'Titre de l\'image modifier avec succès dans la gallerie','Modification échoué pour des raisons systématiques');
    }

    public function deletePicture(){
        $galleryRepository=new Galery($this->getDB());
        $id_picture_galery = trim(htmlspecialchars(strip_tags($_POST['id_picture_galery'])));
        $picture_galery = trim(htmlspecialchars(strip_tags($_POST['picture_galery'])));

        $verif=$galleryRepository->deleteGalery($id_picture_galery);
        if($verif){
            $FileManagement=new FileManagement();
            $FileManagement->deleteFile($picture_galery);
             $this->messageCUD(true,'Image supprimer avec succès dans la gallerie','');
        }
        else{
             $this->messageCUD(false,'','Suppression échoué pour des raisons systématiques');
        }
    }


}