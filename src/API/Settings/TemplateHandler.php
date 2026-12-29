<?php
namespace GB\API\Settings;

use GB\API\Core;
use GB\API\Auth;

class TemplateHandler {
    function __construct() {
        $api = new Core();
        $auth = new Auth();

        if (!$auth->requireAuth()) {
            return;
        }

        // Get Template
        $template = $api->getSetting("template");

        $file = file_get_contents(APP_PATH . "public/templates/templates.json");
        $json = json_decode($file, true);

        $templates = [];

        foreach($json as $template => $content) {
            $template_data = [
                "name" => $template,
                "display_name" => $content["name"]
            ];

            array_push($templates, $template_data);
        }

        if ($template !== NULL) {
            $api->answer(200, [
                "template_name" => $template,
                "avalible_templates" => $templates
            ]);
        }
    }
}