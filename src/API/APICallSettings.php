<?php
namespace GB\API;

class APICallSettings {
    public $internal;
    public $input;
    public $path;

    function __construct() {
        if (isset($GLOBALS["API_INTERNAL"])) {
            $this->input = $GLOBALS["API_INPUT"];
            $this->internal = true;
            $this->path = $GLOBALS["API_PATH"];
        }else{
            $this->internal = false;
        }
    }
}