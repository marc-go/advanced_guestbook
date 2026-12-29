<?php
namespace GB\API\Settings;

use GB\API\Core;
use GB\API\Auth;
use GB\API\Database;

class ChangeHandler {
    function __construct() {
        $api = new Core();
        $auth = new Auth();
        $db = new Database();

        if (!$auth->requireAuth()) {
            return;
        }

        $input = $api->getInput();

        foreach($input as $setting => $value) {
            if (is_bool($value)) {
                $value = $value ? "true" : "false"; 
            }

            $sql = "UPDATE settings SET value = :value WHERE name = :setting";
            $result = $db->dbCommand($sql, false, true, [
                ":value" => $value,
                ":setting" => $setting
            ]);

            if (!$result) {
                return;
            }
        }

        $api->answer(200);
    }
}