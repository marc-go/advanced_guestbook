<?php
namespace GB\API;

use GB\API\Core;

class NotFound {
    function __construct() {
        $api = new Core();

        $api->answer(404, [
            "error" => "not_found",
            "error_text" => "The requested API was not found."
        ], true);
    }
}