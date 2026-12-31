<?php
use GB\Frontend\NotFound;

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$path = explode("/", rtrim($path, "/"));

if (($path[1] ?? "") !== "assets" || ($path[2] ?? "") !== "templates" || count($path) !== 6) {
    new NotFound();
    return;
}

$base = realpath(APP_DIR . "src/Frontend/Templates");
$file = realpath($base . "/" . $path[3] . "/" . $path[4] . "/" . $path[5]);

$allowed = [
    "css"   => "text/css; charset=utf-8",
    "js"    => "text/javascript; charset=utf-8",
    "png"   => "image/png",
    "jpg"   => "image/jpeg",
    "svg"   => "image/svg+xml",
    "woff2" => "font/woff2",
];

$type = $file ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : "";

if (!$file || !str_starts_with($file, $base . DIRECTORY_SEPARATOR) || !is_file($file) || !isset($allowed[$type])) {
    new NotFound();
    return;
}

header("Content-Type: " . $allowed[$type]);
readfile($file);