<?php
// Define Path
define("APP_DIR", "../");

// Load Librarys
require "vendor/autoload.php";

// Load Router
use GB\Controller\Router;

// Init Router
$router = new Router();

// Get Route
$route = $router->get($router->path);

// Check if route exists
if (!$route) {
    // Show 404 Page
    $router->notFound();
}else{
    // Dispatch
    $router->dispatch($route);
}