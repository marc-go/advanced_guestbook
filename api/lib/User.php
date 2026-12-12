<?php
namespace GB;

use GB\Core;
use GB\Database;

class User {
    private $core;
    private $db;

    function __construct() {
        $this->core = new Core();
        $this->db = new Database();
    }

    function getUsers() {
        $sql = "SELECT * FROM users";
        $result = $this->db->dbCommand($sql, true, false);

        return $result;
    }

    function deleteUser($id) {
        if (!$this->db->deleteItem("users", $id)) {
            return false;
        }

        return true;
    }

    function editUser($id, $name, $passwd = "") {
        $id = intval($id);

        if ($passwd == "") {
            $sql = "UPDATE users SET username = :user WHERE id = :id";
            if (!$this->db->dbCommand($sql, false, true, [
                ":user" => $name,
                ":id" => $id
            ])) {
                return false;
            }

            return true;
        }

        $sql = "UPDATE users SET username = :user, password = :passwd WHERE id = :id";
        if (!$this->db->dbCommand($sql, false, true, [
            ":user" => $name,
            ":passwd" => $passwd,
            ":id" => $id
        ])) {
            return false;
        }

        return true;
    }

    function addUser($username, $passwd) {
        $sql = "INSERT INTO users (username, password) VALUES(:user, :passwd)";

        if (!$this->db->dbCommand($sql, false, true, [
            ":user" => $username,
            ":passwd" => $passwd
        ])) {
            return false;
        }

        return true;
    }
}