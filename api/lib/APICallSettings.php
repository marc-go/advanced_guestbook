<?php
namespace GB;

class APICallSettings {
    public $internal;
    public $input;

    function __construct() {
        if (isset($GLOBALS["API_INTERNAL"])) {
            $this->input = $GLOBALS["API_INPUT"];
            $this->internal = true;
        }else{
            $this->internal = false;
        }
    }
}