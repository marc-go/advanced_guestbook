<?php
namespace GB\API\Entries;

use GB\API\Core;
use GB\API\Auth;
use GB\API\Entries\Entry;

class ChangeHandler {
    function __construct($path) {
        $api = new Core();
        $auth = new Auth();
        $entry_lib = new Entry();

        $input = $api->getInput();

        if (!$auth->requireAuth()) {
            return;
        }

        if (!isset($path[3])) {
            $api->errorTemplate("wrong_method");
        }

        $id = intval($path[3]);

        if (!$entry_lib->checkEntry($id)) {
            $api->answer(404, [
                "error" => "entry_not_found",
                "error_text" => "This entry does not exists."
            ], true);
        }

        $entry = $entry_lib->getEntry($id);
        unset($entry["id"]);

        if (isset($input["status"])) {
            $entry_lib->changeStatus($id, intval($input["status"]));
        }

        if (isset($input["name"])) {
            $entry["name"] = $input["name"];
            $changed = true;
        }

        if (isset($input["text"])) {
            $entry["text"] = $input["text"];
            $changed = true;
        }

        if (isset($changed)) {
            $entry_lib->editEntry($id, $entry["name"], $entry["text"]);
        }

        $api->answer(200);
    }
}