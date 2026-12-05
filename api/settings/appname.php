<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load Main Library
require_once API_DIR . "vendor/autoload.php";

use GB\Core;

$api = new Core();

// Get App Name
$result = $api->getSetting("application_name");
if ($result !== NULL) {
    $api->answer(200, [
        "application_name" => $result
    ]);
}else{
    $api->answer(500, [
        "error" => "empty_query",
        "error_text" => "Database query returned nothing."
    ]);
}