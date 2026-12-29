<?php
namespace GB\API;

use GB\API\Router;
use GB\API\NotFound;

class APICallHelper {
    function __construct($path, $data, $method) {
        $router = new Router();

        $routes = $router->getRoutes();

        $found = false;

        foreach($routes as $route) {
            if (fnmatch($route["path"], $path)) {
                $found = true;

                $GLOBALS["API_INTERNAL"] = true;
                $GLOBALS["API_INPUT"] = $data;
                $GLOBALS["API_PATH"] = $path;
                $GLOBALS["API_METHOD"] = $method;

                $router->handle($route);
            }
        }

        if (!$found) {
            $GLOBALS["API_INTERNAL"] = true;
            new NotFound();
        }
    }

    function getResponse() {
        if (isset($GLOBALS["API_OUTPUT"])) {
            return $GLOBALS["API_OUTPUT"];
        }else{
            return [
                "status" => 500,
                "error" => "empty_api_return",
                "error_text" => "API returned nothing"
            ];
        }
    }
}