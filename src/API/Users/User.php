<?php
namespace GB\API\Users;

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

    function getUser($id) {
        if (!$this->checkUser($id)) {
            return false;
        }

        $sql = "SELECT * FROM users WHERE id = :id";
        $result = $this->db->dbCommand($sql, true, true, [
            ":id" => $id
        ]);

        return $result[0];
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

    function editUser($id, $name, $passwd) {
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

    function checkUser($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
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

    function isOwner($id) {
        $sql = "SELECT owner FROM users WHERE id = :id";
        $result = $this->db->dbCommand($sql, true, true, [
            ":id" => $id
        ]);

        if ($result) {
            return $result[0]["owner"] == 1 ? true : false;
        }
    }
}