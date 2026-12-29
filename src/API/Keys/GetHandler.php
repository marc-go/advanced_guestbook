<?php
namespace GB\API\Keys;

use GB\API\Core;
use GB\API\Database;

class GetHandler {
    function __construct($path, $user) {
        $api = new Core();
        $db = new Database();

        if (isset($path[3]) && $path[3] !== "") {
            $id = intval($path[3]);

            $sql = "SELECT id, key FROM api_keys WHERE user = :user AND id = :id";

            $result = $db->dbCommand($sql, true, true, [
                ":user" => $user,
                ":id" => $id
            ]);

            if ($result == NULL) {
                $api->answer(404, [
                    "error" => "item_not_found",
                    "error_text" => "This item was not found or it's not yours."
                ], true);
                return;
            }

            $api->answer(200, $result[0]);
        }else{
            $sql = "SELECT id, key FROM api_keys WHERE user = :user";
            $result = $db->dbCommand($sql, true, true, [
                ":user" => $user
            ]);

            if ($result == NULL) {
                $api->answer(200, [
                    "keys" => [],
                    "empty" => true
                ]);
                return;
            }

            $api->answer(200, [
                "keys" => $result,
                "empty" => false
            ]);
            return;
        }
    }
}