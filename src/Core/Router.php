<?php

namespace App\Core;

class Router
{
    protected array $routes = [];

    public function get($path, $callback)
    {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback)
    {
        $this->routes['POST'][$path] = $callback;
    }

    public function resolve()
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path if needed (e.g. /doccure/public)
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        if (strpos($path, $scriptName) === 0) {
            $path = substr($path, strlen($scriptName));
        }
        $path = '/' . ltrim($path, '/');

        $method = $_SERVER['REQUEST_METHOD'];
        $callback = $this->routes[$method][$path] ?? false;

        if ($callback === false) {
            // Try matching dynamic routes
            foreach ($this->routes[$method] as $route => $handler) {
                $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_]+)', $route);
                $pattern = "#^" . $pattern . "$#";
                
                if (preg_match($pattern, $path, $matches)) {
                    $callback = $handler;
                    $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                    
                    if (is_array($callback)) {
                        $controller = new $callback[0]();
                        $action = $callback[1];
                        return call_user_func([$controller, $action], ...array_values($params));
                    }
                    return call_user_func($callback, ...array_values($params));
                }
            }

            http_response_code(404);
            echo "Not Found";
            return;
        }

        if (is_string($callback)) {
            return $this->renderView($callback);
        }

        if (is_array($callback)) {
            $controller = new $callback[0]();
            $action = $callback[1];
            return call_user_func([$controller, $action]);
        }

        return call_user_func($callback);
    }

    public function renderView($view, $params = [])
    {
        return View::render($view, $params);
    }
}
