<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load API Library
require_once API_DIR . "vendor/autoload.php";

use GB\Core;
use GB\Auth;
use GB\User;

$api = new Core();
$auth = new Auth();
$user = new User();

if (!$auth->requireAuth()) {
    return;
}

$input = $api->getInput();

if (!isset($input["id"])) {
    $api->errorTemplate("missing_fields");
    return;
}

$id = intval($input["id"]);

if (!$user->deleteUser($id)) {
    return;
}

$api->answer(200);