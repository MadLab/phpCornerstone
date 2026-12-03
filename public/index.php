<?php
declare(strict_types=1);

$root = dirname(__DIR__);
// Configuration files are trusted PHP, kept outside the public directory.
ini_set('display_errors', '0');
try {
    if (is_file($root . '/vendor/autoload.php')) {
        require $root . '/vendor/autoload.php';
    } else {
        require $root . '/autoload.php';
    }
    require $root . '/partials/site-examples.php';
    $config = require $root . '/config.php';
    if (is_file($root . '/config.local.php')) {
        $config = array_replace($config, require $root . '/config.local.php');
    }
    $redirects = require $root . '/redirects.php';
    Cornerstone\Site::run($root, $config, $redirects);
} catch (Throwable $error) {
    error_log((string) $error);
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        echo 'The site could not start. Check the server error log.';
    }
}
