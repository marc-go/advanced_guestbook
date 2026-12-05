<?php
class APICallHelper {
    function __construct($endpoint, $input) {
        $GLOBALS["API_INTERNAL"] = true;
        $GLOBALS["API_INPUT"] = $input;
    
        require $endpoint;
    }

    function getResponse() {
        if (isset($GLOBALS["API_OUTPUT"])) {
            return $GLOBALS["API_OUTPUT"];
        }else{
            return [
                "status" => 500,
                "error" => "empty_api_return",
                "error_text" => "API returned nothing"
            ];
        }
    }
}