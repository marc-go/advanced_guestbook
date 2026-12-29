<?php
namespace GB\API;

// Set display_errors and display_startup_errors to 0 but error_reporting to E_ALL so all errors appears in the error log
ini_set("display_errors", 0);
ini_set("display_startup_errors", 0);
error_reporting(E_ALL);

use GB\API\Core;
use GB\API\Database;
use GB\API\User;

class Auth {
    private $core;
    private $db;
    private $user;
    private $conf;
    private $token;
    private $token_sig;

    public $username;
    public $userid;

    private function b64url_encode($data) {
        return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
    }

    private function b64url_decode($data) {
        return base64_decode(strtr($data, "-_", "+/"));
    }


    function __construct() {
        // Init librarys
        $this->core = new Core();
        $this->db = new Database();
        $this->user = new User();

        // Get config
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
                
                // Get Userid
                $sql = "SELECT id FROM users WHERE username = :user";
                $result = $this->db->dbCommand($sql, true, true, [
                    ":user" => $this->username
                ]);

                if (isset($result[0]["id"])) {
                    $this->userid = $result[0]["id"];
                }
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

                // Check if user exists
                $sql = "SELECT * FROM users WHERE username = :user";
                $result = $this->db->dbCommand($sql, true, true, [
                    ":user" => $body["user"]
                ]);

                if ($result == NULL) {
                    return false;
                }

                if ($body["exp"] > time()) {
                    $this->username = $body["user"];
                    // Get Userid
                    $sql = "SELECT id FROM users WHERE username = :user";
                    $result = $this->db->dbCommand($sql, true, true, [
                        ":user" => $this->username
                    ]);

                    if ($result !== NULL) {
                        $this->userid = $result[0]["id"];
                    }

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
        }elseif (isset(getallheaders()["Authorization"])) {
            $header = getallheaders()["Authorization"];
            
            if (preg_match('/^Bearer\s+(\S+)$/i', $header, $matches)) {
                $key = $matches[1];
            }

            // Prepare SQL Command
            $sql = "SELECT * FROM api_keys WHERE key = :key";
            $result = $this->db->dbCommand($sql, true, true, [
                ":key" => $key
            ]);

            if (isset($result[0]["key"]) && $result[0]["key"] === $key) {
                $this->userid = $result[0]["user"];
                $this->username = $this->getUsernameById($result[0]["user"]);
                return true;
            }else{
                return false;
            }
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

    function getUsernameById($id) {
        $sql = "SELECT username FROM users WHERE id = :id";
        $result = $this->db->dbCommand($sql, true, true, [
            ":id" => $id
        ]);

        if ($result !== NULL) {
            return $result[0]["username"];
        }
    }
}