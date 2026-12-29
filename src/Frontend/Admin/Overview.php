<?php
// Set debug to false
$debug = false;

// Load Main Library
use GB\Frontend\Main;
use GB\Frontend\APICall;
use GB\Frontend\HTMLLoader;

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
    // Get pending entries
    $call = new APICall("/api/entry");
    $response = $call->response;

    // Check Response
    if ($response !== NULL && $response["status"] == 200) {
        $html_block = "";

        $htmlloader->setPage("admin_home");

        if (!$response["data"]["empty"]) {
            $entries = [];

            foreach ($response["data"]["entries"] as $entry) {
                if ($entry["status"] !== 0) {
                    continue;
                }
                
                $htmlloader->addCompletion("entries", [
                    "%id%" => $entry["id"],
                    "%name%" => htmlspecialchars($entry["name"]),
                    "%date%" => htmlspecialchars($entry["date"]),
                    "%text%" => htmlspecialchars($entry["text"])
                ]);

                $entries[] = $entry;
            }

            if (count($entries) == 0) {
                $htmlloader->show(["%entries%" => ""], true);
            }
        }else{
            $htmlloader->show(["%entries%" => ""], true);
        }
    }else{
        error_log("Error in " . __FILE__ . ": API answerd with status " . $response["status"] . " and the following JSON: " . json_encode($response));
        $htmlloader->showError('API Call for entries failed (API answerd with code <span class="code">' . $response["status"] . "</span>). More details in the server log.");
    }

    $htmlloader->show([], true, ["entries" => "%entries%"]);
}