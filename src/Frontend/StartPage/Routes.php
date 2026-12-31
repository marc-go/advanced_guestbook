<?php

return [
    ["path" => "/", "handler" => "src/Frontend/StartPage/Entries.php", "controller" => "frontend"],
    ["path" => "/assets/*", "handler" => "src/Frontend/StartPage/Assets.php", "controller" => "frontend"]
];