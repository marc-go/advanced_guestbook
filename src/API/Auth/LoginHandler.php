<?php
namespace GB\API\Auth;

use GB\API\Core;
use GB\API\Auth;
use GB\API\RateLimiter;

class LoginHandler {
    function __construct() {
        $api = new Core();
        $auth = new Auth();
        $rate_limiter = new RateLimiter();

        // Check Request Body
        $input = $api->getInput();

        if (!isset($input["username"]) || !isset($input["password"])) {
            $api->errorTemplate("missing_fields");
            return;
        }

        $username = $input["username"];
        $password = $input["password"];

        // Rate Limit
        if ($rate_limiter->getCounts("login", $api->ip) >= $rate_limiter->login_attempts) {
            $api->answer(429, [
                "error" => "too_many_login_attempts",
                "error_text" => "You entered the wrong crendentials to often. Please try again later."
            ], true);
            return;
        }

        // Check User and Password
        if ($auth->checkUserPasswd($username, $password)) {
            // Generate Token
            $token = $auth->generateCookieToken($username);

            // Set Cookie
            setcookie("auth_token", $token, [
                "expires" => time() + 86400,
                "path" => "/",
                "domain" => "",
                "secure" => true,
                "httponly" => true,
                "samesite" => "Strict"
            ]);

            $api->answer(200, [
                "auth_token" => $token
            ]);
        }else{
            $rate_limiter->countUp("login", $api->ip);


            $api->answer(401, [
                "error" => "user_or_passwd_false",
                "error_text" => "The username or the password are false."
            ], true);
        }
    }
}