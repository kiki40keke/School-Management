<?php 
namespace App\Models;

use stdClass;

class About extends Model{
    public function viewAbout() :stdClass {
        return $this->selectOne("SELECT * FROM about");
    }

    public function updateObjective($objective): bool
    {
        return $this->executeCUD("UPDATE about SET objective = ?",[$objective]);
    }

    public function updateMission($mission): bool
    {
        return $this->executeCUD("UPDATE about SET mission = ?",[$mission]);
    }

    public function updateVision($vision): bool
    {
        return $this->executeCUD("UPDATE about SET vision = ?",[$vision]);
    }

    public function updatePresentation($presentation,$image_presentation): bool
    {
        return $this->executeCUD("UPDATE about SET presentation = ? , image_presentation=?",[$presentation,$image_presentation]);
    }

    public function updatePhilosophy($philosophy,$image_philosophie): bool
    {
        return $this->executeCUD("UPDATE about SET philosophy = ?, image_philosophie=?",[$philosophy,$image_philosophie]);
    }

    public function viewContact()
    {
        return $this->selectOne("SELECT * FROM contact");
    }

    public function updateContact($phone,$segond_phone,$email_domain,$email_gmail,$adress): bool
    {
        return $this->executeCUD("UPDATE contact SET phone = ? , segond_phone=? , email_domain=?, email_gmail=? ,adress=?",
        [$phone,$segond_phone,$email_domain,$email_gmail,$adress]);
    }

    public function updateSocialMedia($url_facebook,$url_instagram,$url_twitter,$url_linkedin,$url_youtube,$url_github,$url_vimeo): bool
    {
        return $this->executeCUD("UPDATE socialmedia SET url_facebook = ? , url_instagram=? , url_twitter=?, url_linkedin=? ,url_youtube=?, url_github=?, url_vimeo=?",[$url_facebook,$url_instagram,$url_twitter,$url_linkedin,$url_youtube,$url_github,$url_vimeo]);
    }

    public function viewSocialMedia()
    {
        return $this->selectOne("SELECT * FROM socialmedia");
    }

}