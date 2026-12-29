<?php
namespace GB\Frontend;

class Router {
    function getRoutes() {
        $dir = scandir(APP_DIR . "src/Frontend");

        $routes = [];

        foreach (glob(APP_DIR . "src/Frontend/*/Routes.php") as $file) {
            $routes = array_merge($routes, require $file);
        }

        return $routes;
    }

    function handle($route) {
        require APP_DIR . $route["handler"];
    }

    function noRouteFound() {
        require APP_DIR . "src/Frontend/NotFound.php";
    }
}