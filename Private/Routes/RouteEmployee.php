<?php
namespace App\Routes;

use AltoRouter;

class RouteEmployee {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define(){
        $this->router->map('GET', '/admin/employee', 'EmployeeC#allEmployee','admin-employee');
        $this->router->map('GET', '/admin/employee/single/[*:id_emp]', 'EmployeeC#showSingle','admin-employee-single');
        $this->router->map('GET', '/admin/employee/form', 'EmployeeC#showForm','admin-employee-form');
        $this->router->map('POST','/admin/employee/add', 'EmployeeC#insertEmployee','add-employee');
        $this->router->map('POST','/admin/employee/update', 'EmployeeC#editEmployee','update-employee');
        $this->router->map('POST','/admin/employee/delete', 'EmployeeC#deleteEmployee','delete-employee');
    }
}