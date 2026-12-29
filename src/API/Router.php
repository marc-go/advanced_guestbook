<?php
namespace GB\API;

use GB\API\NotFound;

class Router {
    public $path;
    public $method;

    function __construct() {
        $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
        $this->path = rtrim($path, "/") ?: "/";

        if (isset($GLOBALS["API_METHOD"])) {
            $this->method = $GLOBALS["API_METHOD"];
        }else{
            $this->method = $_SERVER["REQUEST_METHOD"];
        }
    }

    function getRoutes() {
        $dir = scandir(APP_DIR . "src/API");

        $routes = [];

        foreach (glob(APP_DIR . "src/API/*/Routes.php") as $file) {
            $routes = array_merge($routes, require $file);
        }

        return $routes;
    }

    function handle($route) {
        require APP_DIR . $route["handler"];
    }

    function noRouteFound() {
        new NotFound();
    }
}