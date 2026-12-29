<?php
// Set debug to false
$debug = false;

// Load Librarys
use GB\Frontend\Main;
use GB\Frontend\HTMLLoader;
use GB\Frontend\APICall;

// Init Classes
$gb = new Main($debug);

// Init HTML Loader
$htmlloader = new HTMLLoader();

// Check Login
$call = new APICall("/api/auth");
$response = $call->response;

if (!$response["data"]["login"]) {
    $htmlloader->setPage("login");
    $htmlloader->show([], true);
}else{
    $htmlloader->setPage("admin_settings");
    $htmlloader->show([], true);
}