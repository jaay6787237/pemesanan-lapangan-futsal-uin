<?php

declare(strict_types=1);

/**
 * Vercel Serverless Entry Point
 * Menyajikan aset statis di /assets/* secara aman dan meneruskan request aplikasi ke public/index.php.
 */
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (str_starts_with($uriPath, '/assets/')) {
    $assetsRoot = realpath(dirname(__DIR__) . '/public/assets');
    $relativePath = substr($uriPath, strlen('/assets/'));
    $candidate = $assetsRoot !== false ? realpath($assetsRoot . DIRECTORY_SEPARATOR . $relativePath) : false;

    if ($assetsRoot !== false && $candidate !== false && str_starts_with($candidate, $assetsRoot . DIRECTORY_SEPARATOR) && is_file($candidate)) {
        $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
        $mimeTypes = [
            'js' => 'application/javascript; charset=UTF-8',
            'css' => 'text/css; charset=UTF-8',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
        ];
        header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
        header('Cache-Control: public, max-age=86400');
        readfile($candidate);
        exit;
    }
}

require dirname(__DIR__) . '/public/index.php';
