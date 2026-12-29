<?php
namespace GB\API\Users;

use GB\API\Core;
use GB\API\Database;
use GB\API\Users\User;

class DeleteHandler {
    function __construct($path) {
        $api = new Core();
        $user_lib = new User();
        $db = new Database();

        if (!isset($path[3])) {
            $api->errorTemplate("wrong_method");
            return;
        }

        $id = intval($path[3]);

        if ($user_lib->isOwner($id)) {
            $api->answer(403, [
                "error" => "forbidden",
                "error_text" => "The owner can't be deleted."
            ], true);
            return;
        }

        if (!$user_lib->deleteUser($id)) {
            return;
        }

        // Delete API Keys
        $sql = "DELETE FROM api_keys WHERE user = :id";
        $result = $db->dbCommand($sql, false, true, [
            ":id" => $id
        ]);

        if (!$result) {
            return;
        }

        $api->answer(200);
    }
}