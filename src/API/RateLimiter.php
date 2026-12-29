<?php

namespace GB\API;

use GB\API\Core;
use GB\API\Auth;

class RateLimiter {
    private $core;
    private $db;

    public $login_attempts;
    public $entries_per_ip;

    function __construct() {
        $this->core = new Core();
        $this->db = new Database();
    
        // Get Settings
        $this->login_attempts = $this->core->getSetting("login_attempts_per_ip");
        $this->entries_per_ip = $this->core->getSetting("entries_per_ip");

        // Clean UP!
        $this->dailyCleanUp();
    }

    function countUp($mode, $ip) {
        if ($mode !== "entry" && $mode !== "login") {
            $this->core->answer(500, [
                "error" => "code_error",
                "error_text" => "Someone requested a mode in the RateLimerter library that does not exists."
            ]);
            return;
        }

        $count = $this->getCounts($mode, $ip);

        $count++;

        if (!$this->writeCount($mode, $ip, $count)) {
            return;
        }

        return $count;
    }

    function countDown($mode, $ip) {
        if ($mode !== "entry" && $mode !== "login") {
            $this->core->answer(500, [
                "error" => "code_error",
                "error_text" => "Someone requested a mode in the RateLimerter library that does not exists."
            ]);
            return;
        }

        $count = $this->getCounts($mode, $ip);

        $count--;

        if (!$this->writeCount($mode, $ip, $count)) {
            return;
        }

        return $count;
    }

    function getCounts($mode, $ip) {
        if ($mode !== "entry" && $mode !== "login") {
            $this->core->answer(500, [
                "error" => "code_error",
                "error_text" => "Someone requested a mode in the RateLimerter library that does not exists."
            ]);
            return;
        }

        if ($mode == "entry") {
            $sql = "SELECT entry_attempts FROM rate_limits WHERE ip = :ip";
            $result = $this->db->dbCommand($sql, true, true, [
                ":ip" => $ip
            ]);

            if ($result == NULL) {
                return 0;
            }

            return intval($result[0]["entry_attempts"]);
        }elseif ($mode == "login") {
            $sql = "SELECT login_attempts FROM rate_limits WHERE ip = :ip";
            $result = $this->db->dbCommand($sql, true, true, [
                ":ip" => $ip
            ]);

            if ($result == NULL) {
                return 0;
            }

            return intval($result[0]["login_attempts"]);
        }
    }

    function writeCount($mode, $ip, $count) {
        if ($mode !== "entry" && $mode !== "login") {
            $this->core->answer(500, [
                "error" => "code_error",
                "error_text" => "Someone requested a mode in the RateLimerter library that does not exists."
            ]);
            return;
        }

        $sql = "SELECT * FROM rate_limits WHERE ip = :ip";
        $result = $this->db->dbCommand($sql, true, true, [
            ":ip" => $ip
        ]);

        if (!$result) {
            $sql = "INSERT INTO rate_limits (ip, login_attempts, entry_attempts) VALUES(:ip, :login, :entries)";
            $result = $this->db->dbCommand($sql, false, true, [
                ":ip" => $ip,
                ":login" => 0,
                ":entries" => 0
            ]);
        }

        if ($mode == "entry") {
            $sql = "UPDATE rate_limits SET entry_attempts = :count WHERE ip = :ip";
            $result = $this->db->dbCommand($sql, false, true, [
                ":count" => $count,
                ":ip" => $ip
            ]);

            if (!$result) {
                return;
            }

            return true;
        }elseif ($mode == "login") {
            $sql = "UPDATE rate_limits SET login_attempts = :count WHERE ip = :ip";
            $result = $this->db->dbCommand($sql, false, true, [
                ":count" => $count,
                ":ip" => $ip
            ]);

            if (!$result) {
                return;
            }

            return true;
        }
    }

    function dailyCleanUp() {
        $today = gmdate("Y-m-d");

        $sql = "SELECT * FROM rate_limit_meta WHERE key = 'last_clean_up'";
        $result = $this->db->dbCommand($sql, true, false);

        if (!$result) {
            return;
        }

        $last = $result[0]["value"];

        if ($last === $today) {
            return;
        }

        $this->db->dbCommand("DELETE FROM rate_limits", false, false);

        $this->db->dbCommand("UPDATE rate_limit_meta SET value = :today WHERE key = 'last_clean_up'", false, true, [
            ":today" => $today
        ]);
    }
}