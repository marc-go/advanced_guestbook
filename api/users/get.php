<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load Main Library
require_once API_DIR . "vendor/autoload.php";

use GB\Core;
use GB\Auth;
use GB\User;

$api = new Core();
$auth = new Auth();
$user_lib = new User();

if (!$auth->requireAuth()) {
    return;
}

// Get Users
$result = $user_lib->getUsers();

// Collect Users
$users = [];

foreach($result as $user) {
    $id = intval($user["id"]);
    $name = htmlspecialchars($user["username"]);
    $owner = $user["owner"] == 1 ? true : false;

    $users[] = ["id" => $id, "username" => $name, "owner" => $owner];
}

$api->answer(200, [
    "users" => $users
]);