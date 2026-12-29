<?php

namespace GB\API;

use GB\API\APICallSettings;
use GB\API\Database;


class Core {
    private $internal;
    private $input;
    private $config;

    public $lastError;
    public $ip;
    public $path;

    function __construct() {
        if (!defined("APP_PATH")) {
            define("APP_PATH", __DIR__ . "/../../");
        }

        $api = new APICallSettings();

        if ($api->internal) {
            $this->internal = true;
            $this->input = $api->input;
            $this->path = $api->path;
        }else{
            $this->internal = false;
            $this->path = $_SERVER["REQUEST_URI"];
        }

        $this->ip = $_SERVER["REMOTE_ADDR"];
    }

    function getInput() {
        if (isset($this->input)) {
            return $this->input;
        }else{
            try {
                $input = json_decode(file_get_contents("php://input"), true);
            } catch (JsonException $error) {
                $error_payload = [
                    "error" => "invalid_body",
                    "error_text" => "Can not read request body: " . $error
                ];

                $this->lastError = $error_payload;

                $this->answer(400, $error_payload, true);
            }
            return $input;
        }
    }

    function getConfig() {
        if (isset($this->config)) {
            return $this->config;
        }else{
            $this->config = parse_ini_file(APP_PATH . ".env");
            return parse_ini_file(APP_PATH . ".env");
        }
    }

    function answer($status, $data = [], $error = false) {
        if ($error) {
            $return = [];

            $return["status"] = $status;

            foreach ($data as $key => $value) {
                $return[$key] = $value;
            }
        }else{
            $return = [
                "status" => $status,
                "data" => $data
            ];
        }

        // Check if request is internal or external
        if ($this->internal) {
            $GLOBALS["API_OUTPUT"] = $return;

            return;
        }else{
            http_response_code($status);
            header("Content-Type: application/json; charset=UTF-8");

            $return = json_encode($return);
            die($return);
        }
    }

    function returnLastError() {
        if (isset($this->lastError)) {
            return $this->lastError;
        }else{
            return NULL;
        }
    }

    function getSetting($key) {
        $command = "SELECT name, value FROM settings WHERE name = :name";

        $db = new Database();

        $value = $db->dbCommand($command, true, true, [":name" => $key]);
        
        if (isset($value[0]["value"])) {
            return $value[0]["value"];
        }else{
            $this->answer(500, [
                "error" => "query_returned_nothing",
                "error_text" => "The SQL Query Returned nothing usable. Check Database Permissions."
            ], true);
        }
    }

    function errorTemplate($error) {
        $errors = [
            "no_auth" => [
                "status" => 401,
                "error" => "unauthorized",
                "error_text" => "Not Authenticated."
            ],

            "invalid_body" => [
                "status" => 400,
                "error" => "invalid_input",
                "error_text" => "The input is not JSON."
            ],

            "db_error" => [
                "status" => 500,
                "error" => "database_error",
                "error_text" => "The SQL Query returned nothing usable. Check database permissions."
            ],

            "false_method" => [
                "status" => 405,
                "error" => "false_request_method",
                "error_text" => "This Method is not allowed."
            ],

            "missing_fields" => [
                "status" => 400,
                "error" => "missing_fields",
                "error_text" => "Some fields are missing."
            ],

            "wrong_controller" => [
                "status" => 500,
                "error" => "wrong_controller",
                "error_text" => "The Route gone to the wrong controller."
            ]
        ];

        if (array_key_exists($error, $errors)) {
            $err_template = $errors[$error];
            $this->answer($err_template["status"], [
                "error" => $err_template["error"],
                "error_text" => $err_template["error_text"]
            ], true);
        }
    }
}