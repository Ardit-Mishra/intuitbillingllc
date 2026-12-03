<?php
declare(strict_types=1);

// Render the existing PHP templates at build time. Only public HTML and assets
// are copied into dist; server code, storage, and local credentials stay out.
$root = __DIR__;
define('NETLIFY_STATIC_BUILD', true);
$dist = $root . '/dist';
if (!is_dir($dist) && !mkdir($dist, 0775, true)) {
    throw new RuntimeException('Could not create dist directory');
}

$pages = [
    'index', 'services', 'pricing', 'about', 'contact', 'thanks',
    'pay', 'terms', 'privacy', 'refunds', 'billing', 'delivery', '404',
];
foreach ($pages as $page) {
    $_SERVER['SCRIPT_NAME'] = '/' . $page . '.php';
    $_SERVER['REQUEST_METHOD'] = 'GET';
    ob_start();
    require $root . '/' . $page . '.php';
    $html = ob_get_clean();
    if (!is_string($html) || !str_contains($html, '<!doctype html>')) {
        throw new RuntimeException('Page failed to render: ' . $page);
    }
    $html = preg_replace('~(?<=/)(index)\.php(?=[#?"\x27])~', 'index.html', $html);
    $html = preg_replace('~(?<=/)(services|pricing|about|contact|thanks|pay|terms|privacy|refunds|billing|delivery|404)\.php(?=[#?"\x27])~', '$1.html', $html);
    file_put_contents($dist . '/' . $page . '.html', $html);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root . '/assets', FilesystemIterator::SKIP_DOTS)
);
foreach ($iterator as $file) {
    $relative = substr($file->getPathname(), strlen($root));
    $destination = $dist . $relative;
    if (!is_dir(dirname($destination))) {
        mkdir(dirname($destination), 0775, true);
    }
    copy($file->getPathname(), $destination);
}

$sitemap = file_get_contents($root . '/sitemap.xml');
$sitemap = str_replace('https://intuitbillings.com', 'https://intuitbillingsllc.com', $sitemap);
$sitemap = preg_replace('~/(services|pricing|about|contact|pay|terms|privacy|refunds|billing|delivery)\.php~', '/$1.html', $sitemap);
file_put_contents($dist . '/sitemap.xml', $sitemap);
file_put_contents($dist . '/robots.txt', "User-agent: *\nAllow: /\nDisallow: /thanks.html\nSitemap: /sitemap.xml\n");
echo 'Rendered ' . count($pages) . " pages to dist\n";
