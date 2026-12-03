<?php
/**
 * Router for PHP's built-in dev server only:
 *   php -S localhost:8787 router.php
 *
 * Apache uses .htaccess instead; this just makes the dev server behave the
 * same way for clean URLs, the 404 page and blocked directories.
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . ltrim($path, '/');
$root = __DIR__;

// Never serve private directories.
foreach (['/storage/', '/includes/', '/lib/'] as $blocked) {
    if (str_starts_with($path, $blocked)) {
        http_response_code(403);
        exit('Forbidden');
    }
}

// Existing static file or script: let the server handle it.
$file = realpath($root . $path);
if ($file !== false && str_starts_with($file, $root) && is_file($file)) {
    return false;
}

// /services -> /services.php
if (preg_match('#^/([a-z0-9\-]+)/?$#i', $path, $matches)) {
    $candidate = $root . '/' . $matches[1] . '.php';
    if (is_file($candidate)) {
        require $candidate;
        return true;
    }
}

if ($path === '/') {
    require $root . '/index.php';
    return true;
}

require $root . '/404.php';
return true;
