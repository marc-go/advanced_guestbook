<?php
if (!defined("API_DIR")) {
    define("API_DIR", "../");
}

// Load Main Libary
require_once API_DIR . "vendor/autoload.php";

use GB\Core;

$api = new Core();

// Check Request body
$input = $api->getInput();

if (!isset($input["username"]) || !isset($input["password"]) || !isset($input["password_repeat"])) {
    $api->errorTemplate("missing_fields");
    return;
}

// Check if application already configurated
if (is_file(APP_PATH . ".env")) {
    $api->answer(503, [
        "error" => "already_configurated",
        "error_text" => "The application is already configurated."
    ]);
    return;
}

// Check PDO drivers
if (!extension_loaded("pdo_sqlite") || !extension_loaded("sqlite3")) {
    $api->answer(500, [
        "error" => "missing_drives",
        "error_text" => "Please install the extensions pdo_sqlite and sqlite3."
    ]);
    return;
}

$username = $input["username"];
$password = $input["password"];
$password_repeat = $input["password_repeat"];

// Check Passwords
if ($password !== $password_repeat) {
    $api->answer(400, [
        "error" => "passwords_dont_match",
        "error_text" => "The passwords does not match."
    ]);
    return;
}

// Hash Password
$hash = password_hash($password, PASSWORD_DEFAULT);



// CREATE DATABASE STRUCTURE
$sql_file = file_get_contents(APP_PATH . "db_structure.sql");

$db_path = APP_PATH . "database.db";

$db = new PDO("sqlite:" . $db_path);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec($sql_file);



// INSERT USER
$command = "INSERT INTO users (username, password, owner) VALUES (:username, :password, :owner)";

$stmt = $db->prepare($command);
$stmt->execute([":username" => $username, ":password" => $hash, ":owner" => 1]);


// INSERT SETTINGS
$command = "INSERT INTO settings (name, value, type, display_name) VALUES (:name, :value, :type, :dname)";

$settings = [
    "application_name" => [
        "display_name" => "Application Name",
        "value" => "Guestbook",
        "type" => "text"
    ],

    "approve_entries" => [
        "display_name" => "Approve Entries",
        "value" => "true",
        "type" => "checkbox"
    ],

    "allow_new_entries" => [
        "display_name" => "Allow new entries",
        "value" => "true",
        "type" => "checkbox",
    ],

    "template" => [
        "display_name" => "Template",
        "value" => "standard",
        "type" => "select"
    ],

    "login_attempts_per_ip" => [
        "display_name" => "Login attempts per ip",
        "value" => 3,
        "type" => "number"
    ],

    "entries_per_ip" => [
        "display_name" => "Entries per ip",
        "value" => 3,
        "type" => "number"
    ]
];

foreach ($settings as $key => $setting) {
    $stmt = $db->prepare($command);
    $stmt->execute([":name" => $key, ":value" => $setting["value"], ":type" => $setting["type"], ":dname" => $setting["display_name"]]);
}

// WRITE .env AND GENERATE SECRETS
$env = "";

$cookie_token = bin2hex(random_bytes(32));
$env .= "COOKIE_TOKEN_SIGNATURE=" . $cookie_token . "\n";
$env .= "COOKIE_TOKEN_LIFETIME=86400\n";

$api_token = bin2hex(random_bytes(32));
$env .= "API_TOKEN_SIGNATURE=" . $api_token . "\n";

$env .= "DB_FILE=database.db";

file_put_contents(APP_PATH . ".env", $env);


// RETURN SUCCESS MESSAGE
$api->answer(200);