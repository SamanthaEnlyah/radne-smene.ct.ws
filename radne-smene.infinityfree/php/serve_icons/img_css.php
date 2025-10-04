<?php

declare(strict_types=1);

// Prevent warnings from breaking binary output
@ini_set('display_errors', '0');
@ini_set('html_errors', '0');
error_reporting(0);

// Clear any previous output/buffers
while (ob_get_level() > 0) {
    ob_end_clean();
}

$root = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/css/jquery_ui/images/';

$f = $_GET['f'] ?? '';
if (!preg_match('~^[a-z0-9/_\-]+\.(?:png|jpe?g|gif|webp|svg|ico)$~i', $f)) {
    http_response_code(400);
    exit;
}

$rel  = ltrim($f, '/');

$path = realpath($root . $rel);

$rootReal = realpath($root) . DIRECTORY_SEPARATOR;
if (!$path || strpos($path, $rootReal) !== 0 || !is_file($path)) {
    http_response_code(404);
    exit;
}

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$types = [
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'svg' => 'image/svg+xml',
    'ico' => 'image/x-icon'
];

// Send headers first
header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=31536000, immutable');
$size = filesize($path);
if ($size !== false) {
    header('Content-Length: ' . $size);
}

// Output the file and exit
$fp = fopen($path, 'rb');
if ($fp) {
    fpassthru($fp);
    fclose($fp);
} else {
    http_response_code(500);
}
exit;
