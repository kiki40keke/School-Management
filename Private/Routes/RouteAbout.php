<?php
namespace App\Routes;

use AltoRouter;

class RouteAbout {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define() {
        //about
        $this->router->map('GET', '/admin/about', 'AboutC#viewAboutAdmin','admin-about');
        $this->router->map('GET', '/about', 'AboutC#viewAboutClient','client-about');
        $this->router->map('GET', '/contact', 'AboutC#viewContact','client-contact');
        $this->router->map('GET', '/search', 'AboutC#viewSearch','client-search');

        $this->router->map('POST','/admin/about/update/objective', 'AboutC#updateObjective','update-objective');
        $this->router->map('POST','/admin/about/update/vision', 'AboutC#updateVision','update-vision');
        $this->router->map('POST','/admin/about/update/mission', 'AboutC#updateMission','update-mission');
        $this->router->map('POST','/admin/about/update/presentation', 'AboutC#updatePresentation','update-presentation');
        $this->router->map('POST','/admin/about/update/philosophy', 'AboutC#updatePhilosophy','update-philosophy');
        $this->router->map('POST','/admin/about/update/contact', 'AboutC#updateContact','update-contact');
        $this->router->map('POST','/admin/about/update/media', 'AboutC#updateSocialmedia','update-media');

        ///testimonial
        $this->router->map('GET', '/admin/testimonial', 'TestimonialC#allTestimonial','admin-testimonial');
        $this->router->map('POST','/admin/testimonial/check', 'TestimonialC#checkTestimonial','check-testimonial');
        $this->router->map('POST','/admin/testimonial/add', 'TestimonialC#insertTestimonial','add-testimonial');
        $this->router->map('POST','/admin/testimonial/update', 'TestimonialC#editTestimonial','update-testimonial');
        $this->router->map('POST','/admin/testimonial/delete', 'TestimonialC#deleteTestimonial','delete-testimonial');

        //administrator
        $this->router->map('GET', '/admin/team', 'TeamC#allTeam','admin-team');
        $this->router->map('GET', '/admin/team/single/[*:id_admin]', 'TeamC#showSingleTeam','admin-team-single');
        $this->router->map('GET', '/admin/team/form', 'TeamC#teamForm','admin-team-form');
        $this->router->map('POST','/admin/team/add', 'TeamC#InsertTeam','add-team');
        $this->router->map('POST','/admin/team/update', 'TeamC#updateTeam','update-team');
        $this->router->map('POST','/admin/team/delete', 'TeamC#deleteTeam','delete-team');

        $this->router->map('GET', '/admin/galery', 'GaleryC#adminListGallery','admin-galery');
        $this->router->map('GET', '/galery', 'GaleryC#clientListGallery','client-galery');
        $this->router->map('POST','/admin/galery/add', 'GaleryC#insertPicture','add-galery');
        $this->router->map('POST','/admin/galery/update', 'GaleryC#updatePicture','update-galery');
        $this->router->map('POST','/admin/galery/delete', 'GaleryC#deletePicture','delete-galery');

        //message
        $this->router->map('POST','/admin/contact/', 'AboutC#manageMessageContact','send-message');

    }
}