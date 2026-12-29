<?php
namespace GB\Frontend;

class Main {
    function __construct($debug) {
        // Debug
        error_reporting(E_ALL);

        if ($debug) {
            ini_set("display_errors", 1);
            ini_set("display_startup_errors", 1);
        }else{
            ini_set("display_errors", 0);
            ini_set("display_startup_errors", 0);
        }

        // Define Paths
        define("APP_DOMAIN", $_SERVER["SERVER_NAME"]);
        define("FRONTEND_PATH", APP_DIR . "src/Frontend/");
        define("API_DIR", APP_DIR . "src/API/");
        define("TEMPLATE_PATH", FRONTEND_PATH . "Templates/");
        define("TEMPLATE_CONF", TEMPLATE_PATH . "templates.json");
        
        // Check Database and show setup if database not exists
        if (!file_exists(APP_DIR . "database.db")) {
            $this->initSetup();
        }
    }

    function initSetup() {
        // Load and init the HTML Loader
        require "html_loader.php";
        $html = new HTMLLoader();

        // Set template to Setup an show it
        $html->setTemplate("standard");
        $html->setPage("setup");
        $html->show([], false);
    }
}
