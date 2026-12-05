<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load Main Library
require_once API_DIR . "vendor/autoload.php";

use GB\Core;
use GB\Auth;

$api = new Core();
$auth = new Auth();

$is_auth = $auth->checkAuth();

$lastError = $api->returnLastError();

if ($lastError == NULL) {
    if ($is_auth) {
        $api->answer(200, [
            "login" => true,
            "username" => $auth->username
        ]);
    }else{
        $api->answer(401, [
            "login" => false,
            "username" => ""
        ]);
    }
}