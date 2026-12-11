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

$file = file_get_contents(APP_PATH . "public/templates/templates.json");
$json = json_decode($file, true);

$templates = [];

foreach($json as $template => $content) {
    $template_data = [
        "name" => $template,
        "display_name" => $content["name"]
    ];

    array_push($templates, $template_data);
}

if ($template !== NULL) {
    $api->answer(200, [
        "template_name" => $template,
        "avalible_templates" => $templates
    ]);
}