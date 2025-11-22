<?php
namespace App\Routes;

use AltoRouter;

class RoutePerson {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define() {
        $this->router->map('POST','/admin/person/email/check', 'PersonC#checkAjaxEmail','check-email');
        $this->router->map('POST','/admin/person/nif/check', 'PersonC#checkAjaxNif','check-nif');
        $this->router->map('POST','/admin/person/code/check', 'PersonC#checkAjaxMember','check-code');
        $this->router->map('POST','/admin/person/get', 'PersonC#viewHtmlAllPerson','get-info');
    }
}
