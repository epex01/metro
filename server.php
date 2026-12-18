<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    if (preg_match('#^/(\.env|\.git|app|bootstrap|config|database|resources|routes|storage|tests|vendor|composer\.(json|lock)|artisan|server\.php|Dockerfile|otradeoctV5DB\.sql)#i', $uri)) {
        http_response_code(403);
        exit('Forbidden');
    }
    return false;
}

require_once __DIR__ . '/index.php';
