<?php
namespace GB\API\Entries;

use GB\API\Core;
use GB\API\Entries\Entry;
use GB\API\RateLimiter;

class CreateHandler {
    function __construct() {
        $api = new Core();
        $entries_lib = new Entry();
        $rate_limiter = new RateLimiter();

        $active = $api->getSetting("allow_new_entries") == "true" ? true : false;

        if (!$active) {
            $api->answer(503, [
                "error" => "new_entries_disabled",
                "error_text" => "New entries are disabled."
            ], true);
            return;
        }

        $input = $api->getInput();

        if (!isset($input["name"]) || !isset($input["text"])) {
            $api->errorTemplate("missing_fields");
            return;
        }

        if (!is_string($input["name"]) || !is_string($input["text"])) {
            $api->errorTemplate("missing_fields");
            return;
        }

        $name = trim($input["name"]);
        $text = trim($input["text"]);

        $approve = $api->getSetting("approve_entries") == "true" ? true : false;

        if ($approve) {
            $status = 0;
        }else{
            $status = 1;
        }

        // Rate Limiter
        if ($rate_limiter->getCounts("entry", $api->ip) >= $rate_limiter->entries_per_ip) {
            $api->answer(429, [
                "error" => "too_many_entries",
                "error_text" => "Too many entries. Please try again later."
            ], true);
            return;
        }

        $rate_limiter->countUp("entry", $api->ip);


        // Insert Into Database
        $entries_lib->addEntry($name, $text, $status);

        $api->answer(200);
    }
}