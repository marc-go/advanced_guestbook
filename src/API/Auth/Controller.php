<?php
namespace GB\API\Auth;

// Load Librarys
use GB\API\Core;
use GB\API\Router;
use GB\API\Auth\GetHandler;
use GB\API\Auth\LoginHandler;
use GB\API\Auth\LogoutHandler;

// Init Router
$api = new Core();
$router = new Router();

// Get Path and Method
$path = explode("/", $api->path);
$method = $router->method;

if ($path[2] !== "auth") {
    $api->errorTemplate("wrong_controller");
    return;
}

// Handle Request and check Method
switch($method) {
    case "GET":
        $handler = new GetHandler($path);
        break;
    
    case "POST":
        $handler = new LoginHandler($path);
        break;

    case "DELETE":
        $handler = new LogoutHandler($path);
        break;

    default:
        $api->errorTemplate("false_method");
        return;
}