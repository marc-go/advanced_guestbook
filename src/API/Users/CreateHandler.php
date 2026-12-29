<?php
namespace GB\API\Users;

use GB\API\Core;
use GB\API\Database;

class CreateHandler {
    private $db;

    function __construct($path) {
        $api = new Core();
        $db = new Database();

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

        $sql = "INSERT INTO users (username, password) VALUES (:user, :passwd)";
        $result = $db->dbCommand($sql, false, true, [
            ":user" => $username,
            ":passwd" => $password
        ]);

        if (!$result) {
            return;
        }

        $sql = "SELECT * FROM users WHERE username = :user";
        $users = $db->dbCommand($sql, true, true, [
            ":user" => $username
        ]);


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
    }
}