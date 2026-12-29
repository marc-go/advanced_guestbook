<?php
// Set debug to false
$debug = false;

// Load Librarys
use GB\Frontend\Main;
use GB\Frontend\HTMLLoader;
use GB\Frontend\APICall;

// Init Main Class
$gb = new Main($debug);

// Init HTML Loader Library
$htmlloader = new HTMLLoader();

// Check Login
$call = new APICall("/api/auth");
$response = $call->response;

if (!$response["data"]["login"]) {
    header("Location: /admin/login");
    exit;
}else{
    // Get all Entries
    $call = new APICall("/api/entry");
    $response = $call->response;

    // Check Response
    if ($response == NULL) {
        error_log("Error in " . __FILE__ . ": API answerd with status " . $response["status"] . " and the following JSON: " . json_encode($response));
        $htmlloader->showError('API Call for entries failed (API answerd with code <span class="code">' . $response["status"] . "</span>). More details in the server log.");
    }
    $html_block = "";

    $htmlloader->setPage("admin_entries");

    if (!$response["data"]["empty"]) {
        $pending = array_filter(
            $response["data"]["entries"],
            fn($entry) => (int)$entry["status"] === 0
        );

        $approved = array_filter(
            $response["data"]["entries"],
            fn($entry) => (int)$entry["status"] === 1
        );

        $blocked = array_filter(
            $response["data"]["entries"],
            fn($entry) => (int)$entry["status"] === 2
        );

        if (count($pending) !== 0) {
            foreach ($pending as $entry) {
                $htmlloader->addCompletion("pending_entries", [
                    "%id%" => $entry["id"],
                    "%name%" => htmlspecialchars($entry["name"]),
                    "%date%" => htmlspecialchars($entry["date"]),
                    "%text%" => htmlspecialchars($entry["text"])
                ]);
            }
        }else{
            $pending_entries_empty = true;
        }

        // Approved entries
        if (count($approved) !== 0) {
            foreach ($approved as $entry) {
                $htmlloader->addCompletion("approved_entries", [
                    "%id%" => $entry["id"],
                    "%name%" => htmlspecialchars($entry["name"]),
                    "%date%" => htmlspecialchars($entry["date"]),
                    "%text%" => htmlspecialchars($entry["text"])
                ]);
            }
        }else{
            $approved_entries_empty = true;
        }

        // Blocked Entries
        if (count($blocked) !== 0) {
            foreach ($blocked as $entry) {
                $htmlloader->addCompletion("blocked_entries", [
                    "%id%" => $entry["id"],
                    "%name%" => htmlspecialchars($entry["name"]),
                    "%date%" => htmlspecialchars($entry["date"]),
                    "%text%" => htmlspecialchars($entry["text"])
                ]);
            }
        }else{
            $blocked_entries_empty = true;
        }

        $completions = [];
        $args = [];

        if (isset($blocked_entries_empty)) {
            $args["%blocked_entries%"] = "";
        }else{
            $completions["blocked_entries"] = "%blocked_entries%";
        }

        if (isset($approved_entries_empty)) {
            $args["%approved_entries%"] = "";
        }else{
            $completions["approved_entries"] = "%approved_entries%";
        }

        if (isset($pending_entries_empty)) {
            $args["%pending_entries%"] = "";
        }else{
            $completions["pending_entries"] = "%pending_entries%";
        }

        $htmlloader->show($args, true, $completions);
    }else{
        $htmlloader->show([
            "%approved_entries%" => "",
            "%pending_entries%" => "",
            "%blocked_entries%" => ""
        ], true);
    }
}