<?php
namespace GB;

use GB\Core;
use GB\Database;

class Auth {
    private $core;
    private $conf;
    private $token;
    private $token_sig;

    public $username;

    private function b64url_encode($data) {
        return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
    }

    private function b64url_decode($data) {
        return base64_decode(strtr($data, "-_", "+/"));
    }


    function __construct() {
        // Get Config
        $this->core = new Core();
        $conf = $this->core->getConfig();

        $this->conf = $conf;

        $this->readCookies();
    }

    function generateCookieToken($username) {
        $config = $this->conf;

        // Generate Token
        $payload = [
            "user" => $username,
            "auth" => true,
            "exp" => time() + $config["COOKIE_TOKEN_LIFETIME"]
        ];
        $string = $this->b64url_encode(json_encode($payload));
        $secret = $config["COOKIE_TOKEN_SIGNATURE"];

        $sig = hash_hmac("sha256", $string, $secret);
        return $string . "." . $sig;
    }

    function generateAPIToken($username) {
        $config = $this->conf;

        // Generate Token
        $payload = [
            "user" => $username,
            "auth" => true
        ];
        $string = $this->b64url_encode(json_encode($payload));
        $secret = $config["API_TOKEN_SIGNATURE"];

        $sig = hash_hmac("sha256", $string, $secret);
        return $string . "." . $sig;
    }

    function readCookies() {
        if (isset($_COOKIE["auth_token"])) {
            // Get Config
            $config = $this->conf;
        
            // Check Token
            $given = $_COOKIE["auth_token"];
            if (!is_string($given)) {
                return false;
            }

            $given_string = explode(".", $given);

            if (count($given_string) !== 2) {
                return false;
            }

            $this->token = $given_string[0];
            $this->token_sig = $given_string[1];

            $body = json_decode($this->b64url_decode($given_string[0]), true);

            if (isset($body["user"])) {
                $this->username = $body["user"];
            }
        }
    }

    function checkAuth() {
        if (isset($_COOKIE["auth_token"])) {
            // Get Config
            $config = $this->conf;
        
            // Check Token
            $given = $_COOKIE["auth_token"];
            if (!is_string($given)) {
                return false;
            }

            $given_string = explode(".", $given);

            if (count($given_string) !== 2) {
                return false;
            }

            $sig_expected = hash_hmac("sha256", $given_string[0], $config["COOKIE_TOKEN_SIGNATURE"]);

            @$result = hash_equals($sig_expected, $given_string[1]);
            if ($result) {
                $body = json_decode($this->b64url_decode($given_string[0]), true);

                if ($body["exp"] > time()) {
                    $this->username = $body["user"];
                    return true;
                }else{
                    return false;
                }

                if ($body["auth"]) {
                    return true;
                }else{
                    return false;
                }

            }else{
                return false;
            }
        }elseif (isset($_SERVER["HTTP_X_API_KEY"])) {
            // Get config
            $config = $this->conf;

            // Decode Token
            $given = $_SERVER["HTTP_X_API_KEY"];

            if (!is_string($given)) {
                return false;
            }

            $given_string = explode(".", $given);

            if (count($given_string) !== 2) {
                return false;
            }

            $sig_expected = hash_hmac("sha256", $given_string[0], $config["API_TOKEN_SIGNATURE"]);
            
            @$result = hash_equals($sig_expected, $given_string[1]);
        }

        return false;
    }

    function checkUserPasswd($user, $passwd) {
        $sql = "SELECT username, password FROM users WHERE username = :user";
        
        if (!isset($this->db)) {
            $db = new Database();
            $this->db = $db;
        }else{
            $db = $this->db;
        }

        $result = $db->dbCommand($sql, true, true, [
            ":user" => $user
        ]);

        if ($result) {
            if (password_verify($passwd, $result[0]["password"])) {
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    function requireAuth() {
        if ($this->checkAuth()) {
            return true;
        }else{
            $this->core->errorTemplate("no_auth");
            return false;
        }
    }
}