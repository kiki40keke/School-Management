<?php
require 'vendor/autoload.php';
use App\Routes\RouteManager;
const VIEWS = __DIR__ . '/' . 'Private' . '/' . 'Views' . '/';
 const publicPath = __DIR__;

const SCRIPTS = '/Public/';
const STORAGE = SCRIPTS . 'storage'. '/';
const UPLOAD = publicPath . SCRIPTS . 'storage' . '/';


require_once 'Public/constants.php';
$router=new AltoRouter();


$routeManager = new RouteManager($router);
$routeManager->handleRoute();