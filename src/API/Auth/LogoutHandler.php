<?php
namespace GB\API\Auth;

class LogoutHandler {
    function __construct() {
        setcookie("auth_token", "", [
            "expires" => time() - 3600,
            "path" => "/",
            "secure" => true,
            "httponly" => true,
            "samesite" => "Lax"
        ]);    
    }
}