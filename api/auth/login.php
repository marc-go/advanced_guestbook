<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load API Library
require_once API_DIR . "vendor/autoload.php";

use GB\Core;
use GB\Auth;

$api = new Core();
$auth = new Auth();

// Check Request Body
$input = $api->getInput();

if (!isset($input["username"]) || !isset($input["password"])) {
    $api->answer(400, [
        "error" => "missing_fields",
        "error_text" => "Some fields are missing"
    ], true);
    return;
}

$username = $input["username"];
$password = $input["password"];

// Check User and Password
if ($auth->checkUserPasswd($username, $password)) {
    // Generate Token
    $token = $auth->generateCookieToken($username);

    // Set Cookie
    setcookie("auth_token", $token, [
        "expires" => time() + 86400,
        "path" => "/",
        "domain" => "",
        "secure" => true,
        "httponly" => true,
        "samesite" => "Strict"
    ]);

    $api->answer(200, [
        "auth_token" => $token
    ]);
}else{
    $api->answer(401, [
        "error" => "user_or_passwd_false",
        "error_text" => "The username or the password are false."
    ], true);
}