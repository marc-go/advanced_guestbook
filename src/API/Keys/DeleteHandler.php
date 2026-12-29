<?php
namespace GB\API\Keys;

use GB\API\Core;
use GB\API\Database;

class DeleteHandler {
    function __construct($path, $user) {
        $api = new Core();
        $db = new Database();

        $id = intval($path[3]);

        // Check if key exists
        $sql = "SELECT * FROM api_keys WHERE id = :id AND user = :user";
        $result = $db->dbCommand($sql, true, true, [
            ":id" => $id,
            ":user" => $user
        ]);        

        if (!isset($result[0]["id"]) || $result[0]["id"] !== $id) {
            $api->answer(404, [
                "error" => "item_not_found",
                "error_text" => "This item was not found or it's not yours."
            ], true);
            return;
        }

        $sql = "DELETE FROM api_keys WHERE id = :id AND user = :user";
        $result = $db->dbCommand($sql, false, true, [
            ":id" => $id,
            ":user" => $user
        ]);

        if (!$result) {
            return;
        }

        $api->answer(200);
    }
}