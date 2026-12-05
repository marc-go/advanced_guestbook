<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load Main Library
require_once API_DIR . "vendor/autoload.php";

use GB\Core;
use GB\Auth;
use GB\Entry;

$api = new Core();
$auth = new Auth();
$entry = new Entry();

$input = $api->getInput();

if (!isset($input["id"]) || !isset($input["name"]) || !isset($input["text"])) {
    $api->errorTemplate("missing_fields");
    return;
}

$id = intval($input["id"]);

// Check if Entry exists
if (!$entry->checkEntry($id)) {
    $api->answer(400, [
        "error" => "item_not_exists",
        "error_text" => "The entry does not exists."
    ]);
    return;
}

// Write edit
$name = htmlspecialchars($input["name"]);
$text = htmlspecialchars($input["text"]);

if ($entry->editEntry($id, $name, $text)) {
    // Send success Message
    $api->answer(200, [
        "id" => $id
    ]);
}else{
    return;
}