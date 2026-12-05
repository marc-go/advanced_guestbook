<?php

namespace GB;

use GB\Core;
use PDO;
use PDOException;

class Database {
    private $conf;
    private $db;
    private $core;

    function __construct() {
        $core = new Core();
        
        $this->core = $core;
        $this->conf = $core->getConfig();
    }

    function getAll($table) {
        $tables = array_column($this->getTables(), "name");

        if (!in_array($table, $tables, true)) {
            $api->answer(500, [
                "error" => "code_error",
                "error_text" => "Someone wants to delete an item from a table that does not exists."
            ]);
            return false;
        }
        
        $sql = "SELECT * FROM " . $table;
        $result = $this->dbCommand($sql, true, true, [
            ":table" => $table
        ]);

        return $result;
    }

    function getTables() {
        $sql = "SELECT * FROM sqlite_master WHERE type = 'table'";
        $result = $this->dbCommand($sql, true, false);

        return $result;
    }

    function deleteItem($table, $id) {
        $tables = array_column($this->getTables(), "name");

        if (!in_array($table, $tables, true)) {
            $api->answer(500, [
                "error" => "code_error",
                "error_text" => "Someone wants to delete an item from a table that does not exists."
            ]);
            return false;
        }

        $sql = "DELETE FROM " . $table . " WHERE id = :id";
        $this->dbCommand($sql, false, true, [
            ":id" => $id
        ]);

        return true;
    }

    function dbCommand($command, $expectResult, $stmtArgsRequired = false, $stmtArgs = []) {
        if (isset($this->db)) {
            $db = $this->db;
        }else{
            $config = $this->conf;
            $db_name = $config["DB_FILE"];
            $db_path = APP_PATH . $db_name;

            if (!is_file($db_path)) {
                $error_payload = [
                    "error" => "database_not_found",
                    "error_text" => "The Database was not found."
                ];

                $this->core->lastError = $error_payload;

                $this->core->answer(500, $error_payload, true);
                return;
            }

            if (!is_writeable($db_path)) {
                $error_payload = [
                    "error" => "database_not_writeable",
                    "error_text" => "The Database is not writeable."
                ];

                $this->core->lastError = $error_payload;

                $this->core->answer(500, $error_payload, true);
                return;
            }

            $db = new PDO("sqlite:" . $db_path);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $this->db = $db;
        }

        try {
            $stmt = $db->prepare($command);
            $stmt->execute($stmtArgs);
        } catch (PDOException $e) {
            $error_payload = [
                "error" => "pdo_error",
                "error_text" => "PDO returned an Error. More details in the server log."
            ];

            error_log("PDO Error: " . $e);
            $this->core->lastError = $error_payload;
            $this->core->answer(500, $error_payload, true);
            return;
        }

        if ($expectResult) {
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($result !== NULL) {
                return $result;
            }else{
                $error_payload = [
                    "error" => "empty_result",
                    "error_text" => "Database query returned nothing useable."
                ];

                $this->core->lastError = $error_payload;
                $this->core->answer(500, $error_payload, true);
                return;
            }   
        }else{
            return true;
        }
    }
}