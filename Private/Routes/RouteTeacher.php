<?php
namespace App\Routes;

use AltoRouter;

class RouteTeacher {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define() {
        $this->router->map('GET', '/admin/teacher', 'TeacherC#viewAll','admin-teacher');
        $this->router->map('GET', '/admin/teacher/single/[*:id_teacher]', 'TeacherC#showSingle','admin-teacher-single');
        $this->router->map('GET', '/admin/teacher/form', 'TeacherC#formAdd','admin-teacher-form');
        $this->router->map('POST', '/admin/teacher/add', 'TeacherC#insertTeacher','insert-teacher');
        $this->router->map('POST', '/admin/teacher/update', 'TeacherC#editTeacher','update-teacher');
        $this->router->map('POST', '/admin/teacher/delete', 'TeacherC#deleteTeacher','delete-teacher');
    }
}
