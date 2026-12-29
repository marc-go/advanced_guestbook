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
    // Set users Page
    $htmlloader->setPage("admin_users");

    // Get Users
    $call = new APICall("/api/user");
    $response = $call->response;

    // Check Response
    if (isset($response["status"]) && isset($response["data"]["users"]) && $response["status"] == 200) {
        foreach($response["data"]["users"] as $user) {
            $name = $user["username"];
            $owner = $user["owner"] ? '<span class="users_owner">Owner</span>' : '';
            $owner_button = $user["owner"] ? ' style="display: none;"' : '';

            $htmlloader->addCompletion("users", [
                "%id%" => $user["id"],
                "%username%" => htmlspecialchars($name),
                "%owner%" => $owner,
                "%disabled%" => $owner_button
            ]);
        }

        // Get API Keys
        $call = new APICall("/api/key");
        $response = $call->response;

        // Check Response
        if (isset($response["status"]) && isset($response["data"]["keys"]) && $response["status"] == 200) {
            if (count($response["data"]["keys"]) == 0) {
                $htmlloader->show(["%keys%" => '<p id="api_key_list_empty" class="md-typescale-body-large">You don\'t have any api keys.</p>'], true, ["users" => "%users%"]);
            }

            foreach($response["data"]["keys"] as $key) {
                $htmlloader->addCompletion("keys", [
                    "%key%" => $key["key"],
                    "%id%" => $key["id"]
                ]);
            }
        }else{
            error_log("Error in " . __FILE__ . ": API answerd with status " . $response["status"] . " and the following JSON: " . json_encode($response));
            $htmlloader->showError('API Call for API Keys failed (API answerd with code <span class="code">' . $response["status"] . "</span>). More details in the server log.");
        }

        $htmlloader->show([], true, ["users" => "%users%", "keys" => "%keys%"]);
    }else{
        error_log("Error in " . __FILE__ . ": API answerd with status " . $response["status"] . " and the following JSON: " . json_encode($response));
        $htmlloader->showError('API Call for users failed (API answerd with code <span class="code">' . $response["status"] . "</span>). More details in the server log.");
    }
}