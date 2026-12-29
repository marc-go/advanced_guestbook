<?php
namespace GB\API\Keys;

use GB\API\Core;
use GB\API\Database;

class CreateHandler {
    function __construct($user) {
        $api = new Core();
        $db = new Database();

        $key = bin2hex(random_bytes(32));

        $sql = "INSERT INTO api_keys (user, key) VALUES (:user, :key)";
        if (!$db->dbCommand($sql, false, true, [
            ":user" => $user,
            ":key" => $key
        ])) {
            return;
        }

        // Get ID
        $sql = "SELECT id FROM api_keys WHERE key = :key";
        $result = $db->dbCommand($sql, true, true, [
            ":key" => $key
        ]);

        if (!$result) {
            return;
        }

        $id = $result[0]["id"];

        $api->answer(200, [
            "key" => $key,
            "id" => $id
        ]);
    }
}