<?php
// Local development only: php -S localhost:8000 dev-router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(assets/|uploads/|sw\.js$)#', $path) && is_file(__DIR__ . $path)) return false;
require __DIR__ . '/index.php';
