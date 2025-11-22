<?php

namespace App\Routes;

use AltoRouter;

class RouteHome
{
    private $router;

    public function __construct(AltoRouter $router)
    {
        $this->router = $router;
    }

    public function define()
    {
        //home
        $this->router->map('GET', '/', 'HomeC#client', 'client');
        $this->router->map('GET', '/admin/home', 'HomeC#admin', 'admin');
    }
}
