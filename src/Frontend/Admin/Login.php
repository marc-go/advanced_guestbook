<?php
// Set debug to false
$debug = false;

// Load Main Library
use GB\Frontend\Main;
use GB\Frontend\APICall;
use GB\Frontend\HTMLLoader;

// Init Main Class
$gb = new Main($debug);

// Init HTML Loader Library
$htmlloader = new HTMLLoader();

// Check if Login
$call = new APICall("/api/auth");
$response = $call->response;

if ($response == NULL) {
    $htmlloader->showError("Login API returned Nothing.");
    exit;
}

if ($response["data"]["login"]) {
    header("Location: /admin");
    exit;
}

// Set and show Login Page
$htmlloader->setPage("login");
$htmlloader->show([], true, []);