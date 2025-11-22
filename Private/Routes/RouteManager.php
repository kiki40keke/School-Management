<?php

namespace App\Routes;


use App\Lib\DatabaseConnection;

class RouteManager extends RouteDefine
{

    public function handleRoute(): void
    {
        $url = $_SERVER['REQUEST_URI'];

        $this->defineRoutes(); // Appel de la méthode defineRoutes()

        $match = $this->router->match();
        if ($match) {
            list($controllerName, $action) = explode('#', $match['target']);

            $controllerClass = 'App\Controllers\\' . $controllerName;
            $controllerInstance = new $controllerClass(new DatabaseConnection(), $this->router, $url); // Passer $this->router

            if (is_callable([$controllerInstance, $action])) {
                call_user_func_array([$controllerInstance, $action], $match['params']);
            } else {
                echo "L'action '$action' n'existe pas dans le contrôleur '$controllerName'";
            }
        } else {
            $controllerClass = 'App\Controllers\ErrorController';
            $controllerInstance = new $controllerClass(new DatabaseConnection(), $this->router, $url); // Passer $this->router
            $controllerInstance->notFound();
            exit;
        }
    }
}
