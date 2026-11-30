<?php
/**
 * Router for PHP's built-in server during development:
 *
 *   php -S localhost:8080 -t public router.php
 *
 * Real files in public/ are served as they are; everything else goes to the app.
 */
$path = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$file = __DIR__ . '/public' . $path;

if ($path !== '/' && is_file($file) && !str_ends_with($file, '.php') && !str_contains($path, '/uploads/.')) {
    return false;
}

require __DIR__ . '/public/index.php';
