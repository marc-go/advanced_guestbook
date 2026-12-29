<?php
namespace GB\API\Auth;

use GB\API\Core;
use GB\API\Auth;

class GetHandler {
    function __construct() {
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
    }
}