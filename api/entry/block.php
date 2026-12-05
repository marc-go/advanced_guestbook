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

if (!$auth->requireAuth()) {
    return;
}

$input = $api->getInput();

if (!isset($input["id"])) {
    $api->errorTemplate("missing_fields");
    return;
}

$id = intval($input["id"]);

// Check if Entry exists
if (!$entry->checkEntry($id)) {
    $api->answer(400, [
        "error" => "item_not_exists",
        "error_text" => "The entry does not exists."
    ], true);
    return;
}

// Set status to approved
$entry->changeStatus($id, 2);

// Send success Message
$api->answer(200, [
    "id" => $id
]);