<?php
namespace GB\Controller;

use GB\API\Router;

class APIController {
    private $router;

    function __construct() {
        $this->router = new Router();
    }

    function getRoutes() {
        $routes = $this->router->getRoutes();

        return $routes;
    }

    function handle($route) {
        $this->router->handle($route);
    }

    function noRouteFound() {
        $this->router->noRouteFound();
    }
}