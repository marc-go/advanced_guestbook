<?php
namespace GB\API\Entries;

use GB\API\Core;
use GB\API\Database;

class Entry {
    private $db;
    private $core;

    function __construct() {
        // Load Database Connection
        $this->db = new Database();

        // Load Core Library
        $this->core = new Core();
    }

    /*
    * Status         Number
    * ---------------------
    * Pending        0
    * Approved       1
    * Blocked        2
    */

    // This function gets all entries. Standart value is 1, for approved entries.
    function getEntries($status = 1) {
        // In the Database Library, there is not a function to get items with a specific status, so we must build the SQL Command ourselves
        // and execute it with dbCommand()
        $sql = "SELECT * FROM entries WHERE status = :status ORDER BY date DESC";
        $result = $this->db->dbCommand($sql, true, true, [
            ":status" => $status
        ]);

        return $result;
    }

    function getAllEntries() {
        // Now we use $db->getAll("entries"), because we don't want a specific status
        $entries = $this->db->getAll("entries");

        return $entries;
    }

    function getEntry($id) {
        if (!$this->checkEntry($id)) {
            return false;
        }

        $sql = "SELECT * FROM entries WHERE id = :id";
        $result = $this->db->dbCommand($sql, true, true, [
            ":id" => $id
        ]);

        return $result[0];
    }

    function changeStatus($id, $status) {
        if (
            $status != 0 &&
            $status != 1 &&
            $status != 2
        ) {
            $this->core->answer(500, [
                "error" => "code_error",
                "error_text" => "Requested a status that does not exists."
            ], true);
            return false;
        }

        if (!$this->checkEntry($id)) {
            $this->core->answer(400, [
                "error" => "item_not_exists",
                "error_text" => "The entry does not exists."
            ], true);
            return false;
        }

        $sql = "UPDATE entries SET status = :status WHERE id = :id";
        $this->db->dbCommand($sql, false, true, [
            ":id" => $id,
            ":status" => $status
        ]);
        return true;
    }

    function addEntry($name, $text, $status) {
        $date = date("Y-m-d H:i:s");

        $sql = "INSERT INTO entries (name, text, date, status) VALUES (:name, :text, :date, :status)";
        $this->db->dbCommand($sql, false, true, [
            ":name" => $name, 
            ":text" => $text,
            ":date" => $date,
            ":status" => $status
        ]);
        return true;
    }

    function checkEntry($id) {
        $sql = "SELECT * FROM entries WHERE id = :id";
        $result = $this->db->dbCommand($sql, true, true, [
            ":id" => $id
        ]);

        if ($result) {
            if ($result[0]["id"] == $id) {
                return true;
            }
        }else{
            return false;
        }
    }

    function deleteEntry($id) {
        if (!$this->checkEntry($id)) {
            $this->core->answer(400, [
                "error" => "item_not_exists",
                "error_text" => "The entry does not exists."
            ]);
            return;
        }

        $this->db->deleteItem("entries", $id);
        return true;
    }

    function editEntry($id, $name, $text) {
        if (!$this->checkEntry($id)) {
            $this->core->answer(400, [
                "error" => "item_not_exists",
                "error_text" => "The entry does not exists."
            ]);
            return;
        }

        $sql = "UPDATE entries SET name = :name, text = :text WHERE id = :id";
        $this->db->dbCommand($sql, false, true, [
            ":name" => $name,
            ":text" => $text,
            ":id" => $id
        ]);

        return true;
    }
}