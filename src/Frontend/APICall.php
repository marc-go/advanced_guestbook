<?php
namespace GB\Frontend;

use GB\API\APICallHelper;

class APICall {
    public $response;
    private $error;

    function __construct($path, $data = [], $method = "GET") {
        // Set $internal to true so the api return does not go to the browser
        $internal = true;

        // Make API Call
        $call = new APICallHelper($path, $data, $method);

        $response = $call->getResponse();

        if ($response["status"] !== 200) {
            $this->error = $response;
        }

        $this->response = $response;
    }

    function getError() {
        if (isset($this->error)) {
            return $this->error;
        }else{
            return false;
        }
    }
}