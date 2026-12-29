<?php
namespace GB\API\Entries;

// Load Librarys
use GB\API\Core;
use GB\API\Router;
use GB\API\Entries\GetHandler;
use GB\API\Entries\CreateHandler;
use GB\API\Entries\EditHandler;
use GB\API\Entries\DeleteHandler;

// Init Router
$api = new Core();
$router = new Router();

// Get and Method
$path = explode("/", $api->path);
$method = $router->method;

if ($path[2] !== "entry") {
    $api->errorTemplate("wrong_controller");
    return;
}

// Handle Request and check Method
switch($method) {
    case "GET":
        $handler = new GetHandler($path);
        break;
    
    case "POST":
        $handler = new CreateHandler($path);
        break;

    case "PATCH":
        $handler = new ChangeHandler($path);
        break;

    case "DELETE":
        $handler = new DeleteHandler($path);
        break;

    default:
        $api->errorTemplate("false_method");
        return;
}