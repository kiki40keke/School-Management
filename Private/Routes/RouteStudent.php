<?php
namespace App\Routes;

use AltoRouter;

class RouteStudent {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define(){
        $this->router->map('GET', '/admin/student', 'StudentC#allStudent','admin-student');
        $this->router->map('GET', '/admin/student/single/[*:id_student]', 'StudentC#showAdminSingle','admin-student-single');
        $this->router->map('GET', '/admin/student/form', 'StudentC#showFormStudent','admin-student-form');

        $this->router->map('GET', '/admin/student/affiliation', 'StudentC#allAffiliation','admin-student-affiliation');
        $this->router->map('GET', '/admin/student/affiliation-form', 'StudentC#showAffiliationForm','admin-student-affiliation-form');

        $this->router->map('GET', '/admin/student/admission', 'StudentC#ViewAdmission','admin-student-admission');
        $this->router->map('GET', '/admission', 'StudentC#viewFormAdmission','client-admission');
        $this->router->map('POST','/admin/student/admission/request', 'StudentC#saveAdmission','save-request');
        $this->router->map('POST','/admin/student/admission/delete', 'StudentC#deleteRequestAdmission','delete-request');


        $this->router->map('POST','/admin/student/add', 'StudentC#insertStudent','add-student');
        $this->router->map('POST','/admin/student/update', 'StudentC#editStudent','update-student');
        $this->router->map('POST','/admin/student/delete', 'StudentC#deleteStudent','delete-student');

        $this->router->map('POST', '/admin/student/affiliation/check', 'StudentC#checkAffiliation','check-affiliation');
        $this->router->map('POST', '/admin/student/affiliation/add', 'StudentC#addAffiliationStudent','add-affiliation');
        $this->router->map('POST', '/admin/student/affiliation/delete', 'StudentC#deleteAffiliation','delete-affiliation');
    }
}
