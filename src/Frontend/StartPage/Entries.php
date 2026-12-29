<?php
// Debug setting
$debug = false;

// Load GB Libary
use GB\Frontend\Main;
use GB\Frontend\APICall;
use GB\Frontend\HTMLLoader;

// Init GB Class
$gb = new Main($debug);

// Init HTMLLoader Library
$htmlLoader = new HTMLLoader();

// Build Entry Page
$htmlLoader->setPage("entries_frontend");

// Get entries
$call = new APICall("/api/entry");
$response = $call->response;

if ($call->getError() !== false) {
    $htmlLoader->showError("Entry API Returned an error: " . $call->getError()["error_text"]);
}

if ($response["data"]["empty"]) {
    $htmlLoader->show(["%entries%" => "<p>There aren't any entries yet. Be the first one!</p>"]);
}else{
    $entries = $response["data"]["entries"];

    foreach($entries as $entry) {
        $name = htmlspecialchars($entry["name"]);
        $text = htmlspecialchars($entry["text"]);
        $date = htmlspecialchars($entry["date"]);

        $htmlLoader->addCompletion("entries", [
            "%name%" => $name,
            "%date%" => $date,
            "%text%" => $text
        ]);
    }

    $htmlLoader->show([], true, ["entries" => "%entries%"]);
}