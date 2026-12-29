<?php
namespace GB\API\Users;

// Load Librarys
use GB\API\Core;
use GB\API\Auth;
use GB\API\Router;
use GB\API\Users\GetHandler;
use GB\API\Users\CreateHandler;
use GB\API\Users\EditHandler;
use GB\API\Users\DeleteHandler;

// Init Librarys
$api = new Core();
$router = new Router();
$auth = new Auth();

// All Endpoints of the user API need an authentication, so we do that here instead in every handler
if (!$auth->requireAuth()) {
    return;
}

// Get Path and Method
$path = explode("/", $api->path);
$method = $router->method;

if ($path[2] !== "user") {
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
        $handler = new EditHandler($path, $auth->username);
        break;

    case "DELETE":
        $handler = new DeleteHandler($path);
        break;

    default:
        $api->errorTemplate("false_method");
        return;
}