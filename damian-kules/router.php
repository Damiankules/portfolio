<?php
// Local preview only (not used on the hosting):
//   php -S localhost:8000 router.php
// It does what .htaccess does on Apache: language addresses, sitemap, robots, private folders.

$path = rawurldecode((string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH));

if (preg_match('#^/(inc|lang|templates|storage)(/|$)|/\.(?!well-known/)#', $path) || in_array($path, ['/config.php', '/router.php'], true) || str_ends_with($path, '.md')) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}
if ($path === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}
if ($path === '/llms.txt') {
    require __DIR__ . '/llms.php';
    return true;
}
if ($path === '/robots.txt') {
    require __DIR__ . '/robots.php';
    return true;
}
if (preg_match('#^/demo(/[a-z]+\.html|/?)$#', $path)) {
    require __DIR__ . '/index.php';
    return true;
}
if ($path !== '/' && is_file(__DIR__ . $path)) {
    return false; // let the built-in server send the file (or run contact.php)
}
require __DIR__ . '/index.php';
return true;
