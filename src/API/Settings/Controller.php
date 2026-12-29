<?php
namespace GB\API\Settings;

// Load Librarys
use GB\API\Core;
use GB\API\Router;
use GB\API\Settings\GetHandler;
use GB\API\Settings\ChangeHandler;
use GB\API\Settings\TemplateHandler;

// Init Router
$api = new Core();
$router = new Router();

// Get and Method
$path = explode("/", $api->path);
$method = $router->method;

if ($path[2] !== "setting" && $path[2] !== "template") {
    $api->errorTemplate("wrong_controller");
    return;
}

if ($path[2] == "template") {
    if ($method !== "GET") {
        $api->errorTemplate("false_method");
        return;
    }
    $handler = new TemplateHandler();
}else{
    // Handle Request and check Method
    switch($method) {
        case "GET":
            $handler = new GetHandler($path);
            break;
        
        case "PATCH":
            $handler = new ChangeHandler($path);
            break;

        default:
            $api->errorTemplate("false_method");
            return;
    }
}