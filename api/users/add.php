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

if (
    !isset($input["username"]) ||
    !isset($input["passwd1"]) ||
    !isset($input["passwd2"])
) {
    $api->errorTemplate("missing_fields");
    return;
}

$username = $input["username"];
$passwd1 = $input["passwd1"];
$passwd2 = $input["passwd2"];

if ($passwd1 !== $passwd2) {
    $api->answer(400, [
        "error" => "passwords_dont_match",
        "error_text" => "The passwords does not match."
    ], true);
    return;
}

$password = password_hash($passwd2, PASSWORD_DEFAULT);

if (!$user->addUser($username, $password)) {
    return;
}

$users = $user->getUsers();

foreach($users as $user) {
    if ($user["username"] == $username) {
        $api->answer(200, [
            "id" => $user["id"]
        ]);
        return;
    }
}

$api->answer(500, [
    "error" => "unknown_error",
    "error_text" => "User was created but not found in database. More details in the server log."
], true);