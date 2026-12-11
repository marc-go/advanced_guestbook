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

$input = $api->getInput();

foreach($input as $key => $value) {
    if (is_bool($value)) {
        $value = $value ? "true" : "false";
    }

    $sql = "SELECT * FROM settings WHERE name = :key";
    $result = $db->dbCommand($sql, true, true, [
        ":key" => $key
    ]);

    if ($result[0]["name"] !== $key) {
        $api->answer(400, [
            "error" => "non_exist_setting",
            "error_text" => "The requested setting does not exists."
        ], true);
        return;
    }

    $sql = "UPDATE settings SET value = :value WHERE name = :key";
    
    if (!$db->dbCommand($sql, false, true, [
        ":value" => $value,
        ":key" => $key
    ])) {
        return;
    }
}

$api->answer(200);