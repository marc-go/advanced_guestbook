<?php
namespace GB\API;

use GB\API\Core;
use GB\API\Database;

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

    function getUsernameById($id) {
        $sql = "SELECT username FROM users WHERE id = :id";
        $result = $this->db->dbCommand($sql, true, true, [
            ":id" => $id
        ]);

        if (isset($result[0]["username"])) {
            return $result[0]["username"];
        }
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

    function generateAPIKey($user) {
        $key = bin2hex(random_bytes(32));

        $sql = "INSERT INTO api_keys (user, key) VALUES (:user, :key)";
        if (!$this->db->dbCommand($sql, false, true, [
            ":user" => $user,
            ":key" => $key
        ])) {
            return;
        }

        return $key;
    }
}