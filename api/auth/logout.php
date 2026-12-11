<?php
// Here, we don't need any librarys because we only send an empty auth_token cookie
setcookie("auth_token", "", [
    "expires" => time() - 3600,
    "path" => "/",
    "secure" => true,
    "httponly" => true,
    "samesite" => "Lax"
]);