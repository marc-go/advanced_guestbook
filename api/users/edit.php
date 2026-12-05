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
$user = new User();

if (!$auth->requireAuth()) {
    return;
}

// Check Input
$input = $api->getInput();

if (!isset($input["id"]) || !isset($input["username"]) || !isset($input["password1"]) || !isset($input["password2"])) {
    $api->errorTemplate("missing_fields");
    return;
}

$id = intval($input["id"]);
$username = $input["username"];
$password1 = $input["password1"];
$password2 = $input["password2"];

// Check Passwords
if ($password1 === "" && $password2 === "") {
    $changePW = false;
}else{
    $changePW = true;
}

if ($password1 !== $password2) {
    $api->answer(400, [
        "error" => "passwords_dont_match",
        "error_text" => "The passwords does not match."
    ], true);
    return;
}

$password = password_hash($password2, PASSWORD_DEFAULT);

// Prepare SQL
if ($changePW) {
    if (!$user->editUser($id, $username, $password)) {
        return;
    }

    $api->answer(200);
}else{
    if (!$user->editUser($id, $username)) {
        return;
    }

    $api->answer(200);
}