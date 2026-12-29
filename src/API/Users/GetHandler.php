<?php
namespace GB\API\Users;

use GB\API\Core;
use GB\API\Users\User;

class GetHandler {
    function __construct($path) {
        $api = new Core();
        $user_lib = new User;

        if (isset($path[3]) && $path[3] !== "") {
            $result = $user_lib->getUser(intval($path[3]));

            if (!$result) {
                $api->answer(404, [
                    "error" => "item_not_found",
                    "error_text" => "This item was not found."
                ], true);
                return;
            }

            $return["id"] = intval($result["id"]);
            $return["username"] = $result["username"];
            $return["owner"] = $result["owner"] == 1 ? true : false;

            $api->answer(200, $return);
        }else{
            // Get Users
            $result = $user_lib->getUsers();

            // Collect Users
            $users = [];

            foreach($result as $user) {
                $id = intval($user["id"]);
                $name = htmlspecialchars($user["username"]);
                $owner = $user["owner"] == 1 ? true : false;

                $users[] = ["id" => $id, "username" => $name, "owner" => $owner];
            }

            $api->answer(200, [
                "users" => $users
            ]);
        }
    }
}