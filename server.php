<?php

/**
 * Laravel Router Script
 * Untuk PHP built-in server (lokal & Railway)
 * Jalankan: php -S 127.0.0.1:8000 server.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve file statis langsung (css, js, gambar, dll)
if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    return false;
}

// Semua request lain → Laravel
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/public/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';

require_once __DIR__ . '/public/index.php';
