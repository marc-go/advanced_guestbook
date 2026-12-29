<?php
namespace GB\API\Entries;

use GB\API\Core;
use GB\API\Auth;
use GB\API\Entries\Entry;

class DeleteHandler {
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

        if ($entry_lib->deleteEntry($id)) {
            $api->answer(200);
        }
    }
}