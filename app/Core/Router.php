<?php

declare(strict_types=1);

class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $upperMethod = strtoupper($method);
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $normalizedPath = $this->normalize($path);

        $handler = $this->routes[$upperMethod][$normalizedPath] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '404 - Halaman tidak ditemukan: ' . htmlspecialchars($normalizedPath, ENT_QUOTES, 'UTF-8');
            return;
        }

        $handler();
    }

    private function normalize(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        return $trimmed === '//' ? '/' : $trimmed;
    }
}
