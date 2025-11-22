<?php
namespace App\Routes;

use AltoRouter;

class RouteSchedule{
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define() {
        $this->router->map('GET', '/admin/assignement', 'ScheduleC#listAllAssignement','admin-assignement');
        $this->router->map('GET', '/admin/schedule', 'ScheduleC#listSchedule','admin-schedule');
        $this->router->map('POST', '/admin/assignement/check', 'ScheduleC#checkAffiliation','check-assignement');
        $this->router->map('POST', '/admin/assignement/add', 'ScheduleC#insertAffiliation','insert-assignement');
        $this->router->map('POST', '/admin/assignement/delete', 'ScheduleC#deleteAffiliation','delete-assignement');
        $this->router->map('POST', '/admin/assignement/schedule/get', 'ScheduleC#viewHtmlSchedule','get-schedule');
        $this->router->map('POST', '/admin/schedule/delete', 'ScheduleC#deleteSchedule','delete-schedule');
        $this->router->map('POST', '/admin/schedule/add', 'ScheduleC#insertSchedule','add-schedule');

    }
}