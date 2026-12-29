<?php
namespace GB\Controller;

use GB\Controller\APIController;
use GB\Controller\FrontendController;

class Router {
    private $routes = [];
    private $api;
    private $frontend;

    public $path;

    function __construct() {
        if (!defined("APP_DIR")) {
            define("APP_DIR", "../../");
        }

        // Set Path
        $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
        $this->path = rtrim($path, "/") ?: "/";

        // Collect Routes
        $this->frontend = new FrontendController();
        $this->api = new APIController();

        
        $this->routes = array_merge($this->routes, $this->frontend->getRoutes());
        $this->routes = array_merge($this->routes, $this->api->getRoutes());
    }

    function get($path) {
        foreach($this->routes as $route) {
            if (fnmatch($route["path"], $path)) {
                return $route;
            }
        }

        return false;
    }

    function notFound() {
        if ($this->path === "/api" || str_starts_with($this->path, "/api/")) {
            $this->api->noRouteFound();
        }else{
            $this->frontend->noRouteFound();
        }
    }

    function dispatch($route) {
        if ($route["controller"] == "api") {
            $this->api->handle($route);
        }

        if ($route["controller"] == "frontend") {
            $this->frontend->handle($route);
        }
    }
}