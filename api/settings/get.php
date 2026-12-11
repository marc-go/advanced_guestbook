<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

require API_DIR . "vendor/autoload.php";

use GB\Core;
use GB\Auth;
use GB\Database;

$api = new Core();
$auth = new Auth();
$db = new Database;

if (!$auth->requireAuth()) {
    return;
}

$settings = $db->getAll("settings");

if (!$settings) {
    return;
}

$api->answer(200, [
    "settings" => $settings
]);