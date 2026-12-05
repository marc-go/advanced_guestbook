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
$entry_lib = new Entry();

if (!$auth->requireAuth()) {
    return;
}

$input = $api->getInput();

// Check given Status
if (!isset($input["status"])) {
    $api->errorTemplate("missing_fields");
    return;
}

$status = intval($input["status"]);

if ($status !== 0 && $status !== 1 && $status !== 2) {
    $api->answer(400, [
        "error" => "status_invalid",
        "error_text" => "The given status is invalid."
    ], true);
    return;
}

$result = $entry_lib->getEntries($status);

if (!$result) {
    $api->answer(200, [
        "entries" => [],
        "empty" => true,
        "requested_status" => $status
    ]);
    return;
}

$entries = [];

foreach($result as $row) {
    $entry_name = $row["name"];
    $entry_text = $row["text"];
    $date = new DateTime($row["date"]);
    $entry_date = $date->format("d.m.Y H:i:s");

    $entry = [
        "id" => $row["id"],
        "name" => $entry_name,
        "text" => $entry_text,
        "date" => $entry_date
    ];

    $entries[] = $entry;
}

$api->answer(200, [
    "entries" => $entries,
    "empty" => false,
    "requested_status" => $status
]);