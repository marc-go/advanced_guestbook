<?php
namespace GB\API\Users;

use GB\API\Core;
use GB\API\Users\User;

class EditHandler {
    function __construct($path, $username) {
        $api = new Core();
        $user_lib = new User();

        if (!isset($path[3])) {
            $api->errorTemplate("wrong_method");
        }

        $id = intval($path[3]);
        $input = $api->getInput();

        if ($user_lib->checkUser($id)) {
            $user = $user_lib->getUser($id);
        }else{
            $api->answer(404, [
                "error" => "item_not_found",
                "error_text" => "This item was not found."
            ], true);
            return;
        }

        if ($user["owner"] == 1 && $username !== $user["username"]) {
            $api->answer(403, [
                "error" => "forbidden",
                "error_text" => "You can't edit this user because it's the owner."
            ], true);
            return;
        }

        if (isset($input["username"])) {
            $user["username"] = $input["username"];
        }

        if (isset($input["password1"]) && isset($input["password2"]) && $input["password1"] !== NULL && $input["password2"] !== NULL) {
            @$passwd1 = $input["password1"];
            @$passwd2 = $input["password2"];

            if (
                $passwd1 == "" ||
                $passwd2 == "" ||
                $passwd1 !== $passwd2
            ) {
                $api->answer(400, [
                    "error" => "passwords_not_match",
                    "error_text" => "The passwords doesn't match."
                ], true);
                return;
            }

            $user["password"] = password_hash($passwd2, PASSWORD_DEFAULT);
        }

        if (!$user_lib->editUser($id, $user["username"], $user["password"])) {
            return;
        }

        $api->answer(200);
    }
}