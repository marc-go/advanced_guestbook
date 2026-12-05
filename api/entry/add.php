<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load Main Library
require_once API_DIR . "vendor/autoload.php";

use GB\Core;
use GB\Entry;

$api = new Core();
$entries_lib = new Entry();

$input = $api->getInput();

if (!isset($input["name"]) || !isset($input["text"])) {
    $api->errorTemplate("missing_fields");
    return;
}

if (!is_string($input["name"]) || !is_string($input["text"])) {
    $api->errorTemplate("missing_fields");
    return;
}

$name = trim($input["name"]);
$text = trim($input["text"]);

$approve = $api->getSetting("approve_entries") == "true" ? true : false;

if ($approve) {
    $status = 0;
}else{
    $status = 1;
}


// Insert Into Database
$entries_lib->addEntry($name, $text, $status);

$api->answer(200);