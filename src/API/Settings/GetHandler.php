<?php
namespace GB\API\Settings;

use GB\API\Core;
use GB\API\Database;

class GetHandler {
    function __construct($path) {
        $api = new Core();
        $db = new Database();

        if (!$db->ok) {
            return;
        }

        if (isset($path[3]) && $path[3] !== "") {
            $setting_name = $path[3];

            $sql = "SELECT * FROM settings WHERE name = :name";
            $result = $db->dbCommand($sql, true, true, [":name" => $setting_name]);

            if ($result == NULL) {
                $api->answer(404, [
                    "error" => "setting_not_found",
                    "error_text" => "This setting does not exists."
                ], true);
                
                return;
            }

            $api->answer(200, $result[0]);
        }else{
            $settings = $db->getAll("settings");

            if (!$settings) {
                return;
            }

            $api->answer(200, [
                "settings" => $settings
            ]);
        }
    }
}