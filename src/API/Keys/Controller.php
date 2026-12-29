<?php
namespace GB\API\Keys;

// Load Librarys
use GB\API\Core;
use GB\API\Auth;
use GB\API\Router;
use GB\API\Keys\GetHandler;
use GB\API\Keys\CreateHandler;
use GB\API\Keys\DeleteHandler;

// Init Librarys
$api = new Core();
$router = new Router();
$auth = new Auth();

// All Endpoints of the API Key API need an authentication, so we do that here instead in every handler
if (!$auth->requireAuth()) {
    return;
}

// Get Path and Method
$path = explode("/", $api->path);
$method = $router->method;

if ($path[2] !== "key") {
    $api->errorTemplate("wrong_controller");
    return;
}

// Handle Request and check Method
switch($method) {
    case "GET":
        $handler = new GetHandler($path, $auth->userid);
        break;
    
    case "POST":
        if (isset($path[3])) {
            $api->errorTemplate("false_method");
            return;
            break;
        }

        $handler = new CreateHandler($auth->userid);
        break;

    case "DELETE":
        if (!isset($path[3])) {
            $api->errorTemplate("false_method");
            return;
            break;
        }

        $handler = new DeleteHandler($path, $auth->userid);
        break;

    default:
        $api->errorTemplate("false_method");
        return;
}