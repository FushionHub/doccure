<?php
namespace App;

class Router
{
    private $routes = [];

    public function get(string $path, callable $handler)
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler)
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        $handler = $this->routes[$method][$uri] ?? null;
        if ($handler && is_callable($handler)) {
            return call_user_func($handler);
        }

        // fallback: try to include a PHP file based on path (preserve compatibility)
        $clean = trim($uri, '/');
        if ($clean === '' || $clean === 'index.php') {
            include __DIR__ . '/../index.php';
            return;
        }

        $candidate = __DIR__ . "/../{$clean}.php";
        if (file_exists($candidate)) {
            include $candidate;
            return;
        }

        // simple 404
        header("HTTP/1.1 404 Not Found");
        echo "404 Not Found";
    }
}
