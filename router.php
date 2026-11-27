<?php
// Local development only:  php -S localhost:8000 router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;
if ($path !== '/' && is_file($file) && !preg_match('#^/(includes|pages|actions|database|storage|tools)/#', $path)) {
    return false; // serve static file
}
$_GET['route'] = trim($path, '/');
require __DIR__ . '/index.php';
