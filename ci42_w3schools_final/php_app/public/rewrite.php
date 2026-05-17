<?php
// Router for PHP built-in dev server. Returns false for real files (so PHP serves them),
// otherwise forwards to CodeIgniter's front controller.
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $uri;
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}
require __DIR__ . '/index.php';
