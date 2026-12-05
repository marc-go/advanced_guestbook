<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load Main Library
require_once API_DIR . "vendor/autoload.php";

use GB\Core;

$api = new Core();

// Get Template
$template = $api->getSetting("template");
if ($template !== NULL) {
    $api->answer(200, [
        "template_name" => $template
    ]);
}