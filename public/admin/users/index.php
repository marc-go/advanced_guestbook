<?php
// Set debug to false
$debug = false;

// Load Main Library
require "../../main.php";

// Init Main Class
$gb = new gb($debug);

// Load and init HTML Loader Library
require FRONTEND_PATH . "html_loader.php";
$htmlloader = new HTMLLoader();

// Check Login
$call = new APICall("auth/isauth.php");
$response = $call->response;

if (!$response["data"]["login"]) {
    $htmlloader->setPage("login");
    $htmlloader->show([], true);
}else{
    // Set users Page
    $htmlloader->setPage("admin_users");

    // Get Users
    $call = new APICall("users/get.php");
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

        $htmlloader->show([], true, ["users" => "%users%"]);
    }else{
        error_log("Error in " . __FILE__ . ": API answerd with status " . $response["status"] . " and the following JSON: " . json_encode($response));
        $htmlloader->showError('API Call for users failed (API answerd with code <span class="code">' . $response["status"] . "</span>). More details in the server log.");
    }
}
