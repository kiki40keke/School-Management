<?php
namespace App\Routes;

use AltoRouter;

class RouteAcademic {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define() {
        //classroom
        $this->router->map('GET', '/admin/classroom', 'ClassroomC#listAll','admin-classroom');
        $this->router->map('POST','/admin/classroom/check', 'ClassroomC#checkClassroom','check-classroom');
        $this->router->map('POST','/admin/classroom/add', 'ClassroomC#addClassroom','add-classroom');
        $this->router->map('POST','/admin/classroom/update', 'ClassroomC#updateClassroom','update-classroom');
        $this->router->map('POST','/admin/classroom/delete', 'ClassroomC#deleteClassroom','delete-classroom');

        //session
        $this->router->map('GET', '/admin/session', 'SessionC#excecuteListSession','admin-session');
        $this->router->map('GET', '/admin/session/single/[*:id_session_promo]', 'SessionC#executeSignleSession','admin-session-single');
        $this->router->map('POST', '/admin/session/check', 'SessionC#checkSession','check-session');
        $this->router->map('POST', '/admin/session/group/get', 'SessionC#viewHtmlGroupSession','get-group');
        $this->router->map('POST', '/admin/session/add', 'SessionC#addSession','insert-session');
        $this->router->map('POST', '/admin/session/delete', 'SessionC#deleteSession','delete-session');
        $this->router->map('POST', '/admin/session/group/add', 'SessionC#addGroup','insert-group');
        $this->router->map('POST', '/admin/session/group/delete', 'SessionC#deleteGroup','delete-group');

    }

    
}