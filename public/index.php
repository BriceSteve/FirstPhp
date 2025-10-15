<?php

use Core\Session;

const BASE_PATH = __DIR__ . '/../';

//Charger toutes les routes et tous les fichiers
 require BASE_PATH . 'Core/function.php';
 require base_path("vendor/autoload.php");
// spl_autoload_register(function ($class) {
//   //Core\Database
//   $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
//   require  base_path("{$class}.php");
// });


require base_path('bootstrap.php');
session_start();

$router = new \Core\Router();

require base_path('routes.php');

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];
$router->route($uri, $method);

//clear out the session flash data
Session::unflash();
