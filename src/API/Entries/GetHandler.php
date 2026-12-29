<?php
namespace GB\API\Entries;

use GB\API\Core;
use GB\API\Auth;
use GB\API\Entries\Entry;

class GetHandler {
    function __construct($path) {
        $api = new Core();
        $auth = new Auth();
        $entry_lib = new Entry();

        if (isset($path[3]) && $path[3] !== "") {
            if (!$auth->requireAuth()) {
                return;
            }

            $entry = $entry_lib->getEntry(intval($path[3]));

            if (!$entry) {
                $api->answer(404, [
                    "error" => "item_not_found",
                    "error_text" => "This item was not found."
                ], true);
            }

            $api->answer(200, $entry);
        }elseif ($auth->checkAuth()) {
            $entries = $entry_lib->getAllEntries();

            if ($entries == NULL) {
                $answer["empty"] = true;
                $answer["entries"] = [];
            }else{
                $answer["empty"] = false;
                $answer["entries"] = $entries;
            }

            $api->answer(200, $answer);
        }else{
            $entries = $entry_lib->getEntries();

            if ($entries == NULL) {
                $answer["entries"] = [];
                $answer["empty"] = true;
            }else{
                $answer["entries"] = $entries;
                $answer["empty"] = false;
            }

            $api->answer(200, $answer);
            return;
        }
    }
}