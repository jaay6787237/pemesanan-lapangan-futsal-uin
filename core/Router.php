<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Clean Front-Controller Router
 */
final class Router
{
    /** @var array<string, array<string, callable|array{0: class-string, 1: string}>> */
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, callable|array $handler): void
    {
        $normalized = '/' . trim($path, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }
        $this->routes[strtoupper($method)][$normalized] = $handler;
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $uriPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        $normalized = '/' . trim($uriPath, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }

        $httpMethod = strtoupper($method);
        $handler = $this->routes[$httpMethod][$normalized] ?? null;

        if ($handler === null) {
            http_response_code(404);
            header('Content-Type: text/html; charset=UTF-8');
            echo '<!doctype html><html lang="id"><body style="font-family:sans-serif;padding:40px;text-align:center;"><h1>404 - Halaman Tidak Ditemukan</h1><p><a href="/">Kembali ke Beranda</a></p></body></html>';
            return;
        }

        if (is_array($handler)) {
            [$controllerClass, $action] = $handler;
            $controller = new $controllerClass();
            $controller->{$action}();
            return;
        }

        $handler();
    }
}
