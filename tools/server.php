<?php
declare(strict_types=1);

// Router for PHP's local development server. Production uses Apache or Nginx.
$root = dirname(__DIR__);
$config = require $root . '/config.php';
if (is_file($root . '/config.local.php')) {
    $config = array_replace($config, require $root . '/config.local.php');
}
$base = $config['base_path'] ?? '';
$path = rawurldecode(explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0]);
$prefix = $base . '/assets/';
if (str_starts_with($path, $prefix)) {
    $assetRoot = realpath($root . '/public/assets');
    $file = realpath($root . '/public/assets/' . substr($path, strlen($prefix)));
    $types = [
        'css' => 'text/css; charset=UTF-8', 'js' => 'text/javascript; charset=UTF-8',
        'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'ico' => 'image/x-icon',
        'woff2' => 'font/woff2', 'zip' => 'application/zip',
    ];
    $extension = $file ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : '';
    if (!$file || !is_file($file) || !str_starts_with($file, $assetRoot . DIRECTORY_SEPARATOR) || !isset($types[$extension])) {
        http_response_code(404);
        return;
    }
    if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
        http_response_code(405);
        header('Allow: GET, HEAD');
        return;
    }
    header('Content-Type: ' . $types[$extension]);
    header('X-Content-Type-Options: nosniff');
    header('Content-Length: ' . filesize($file));
    if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        readfile($file);
    }
    return;
}
require $root . '/public/index.php';
