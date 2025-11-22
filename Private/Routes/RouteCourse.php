<?php
namespace App\Routes;

use AltoRouter;

class RouteCourse {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define() {
        $this->router->map('GET', '/admin/course', 'CourseC#listAdminCourse','admin-course');
        $this->router->map('POST','/admin/course/check', 'CourseC#checkCourse','check-course');
        $this->router->map('POST', '/admin/course/add', 'CourseC#addCourse','insert-course');
        $this->router->map('POST', '/admin/course/update', 'CourseC#editCourse','update-course');
        $this->router->map('POST', '/admin/course/delete', 'CourseC#deleteCourse','delete-course');
        $this->router->map('POST', '/admin/course/get', 'CourseC#viewHtmlCourse','get-course');


        //affiliate
        $this->router->map('POST','/admin/course/affiliate/check', 'CourseC#checkAffiliate','check-course-affiliate');
        $this->router->map('POST', '/admin/course/affiliate/add', 'CourseC#affiliateCourse','insert-course-affiliate');
        $this->router->map('POST', '/admin/course/affiliate/delete', 'CourseC#deaffiliateCourse','delete-course-affiliate');

    }
}