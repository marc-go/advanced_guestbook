<?php
namespace GB\Frontend\Admin;

use GB\Frontend\APICall;

$call = new APICall("/api/auth");
$response = $call->response;

if ($response["data"]["login"]) {
    header("Location: /admin/overview");
}else{
    header("Location: /admin/login");
}

exit;