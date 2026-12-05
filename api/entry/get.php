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

// Get Entries
$result = $entries_lib->getEntries(1);

if (!$result) {
    $api->answer(200, [
        "entries" => [],
        "empty" => true
    ]);
    return;
}

foreach($result as $row) {
    $entry_name = $row["name"];
    $entry_text = $row["text"];
    $date = new DateTime($row["date"]);
    $entry_date = $date->format("d.m.Y H:i:s");

    $entry = [
        "name" => $entry_name,
        "text" => $entry_text,
        "date" => $entry_date
    ];

    $entries[] = $entry;    
}

$json = json_encode($entries);

$api->answer(200, [
    "entries" => $json,
    "empty" => false
]);