<?php

declare(strict_types=1);

namespace Core;

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $action, array $middleware = []): void
    {
        $this->add('GET', $pattern, $action, $middleware);
    }

    public function post(string $pattern, array $action, array $middleware = []): void
    {
        $this->add('POST', $pattern, $action, $middleware);
    }

    private function add(string $method, string $pattern, array $action, array $middleware): void
    {
        $this->routes[] = compact('method', 'pattern', 'action', 'middleware');
    }

    public function dispatch(string $method, string $uri): void
    {
        $basePath = parse_url(base_url(), PHP_URL_PATH) ?: '';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        if ($basePath !== '' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }

        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }

        foreach ($this->routes as $route) {

            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = $this->convertPatternToRegex($route['pattern']);

            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }

            // extract named params only
            $params = array_filter(
                $matches,
                static fn ($key) => !is_int($key),
                ARRAY_FILTER_USE_KEY
            );

            // run middleware BEFORE controller
            foreach ($route['middleware'] as $middleware) {
                $this->runMiddleware($middleware);
            }

            [$controllerClass, $controllerMethod] = $route['action'];
            $controller = new $controllerClass();
            call_user_func_array([$controller, $controllerMethod], $params);
            return;
        }

        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
    }

    private function convertPatternToRegex(string $pattern): string
    {
        $pattern = '/' . trim($pattern, '/');

        if ($pattern === '//') {
            $pattern = '/';
        }

        $regex = preg_replace(
            '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
            '(?P<$1>[^/]+)',
            $pattern
        );

        return '#^' . $regex . '$#';
    }

    private function runMiddleware(string $middleware): void
    {
        $middlewareClass = "App\\Middleware\\$middleware";

        if (class_exists($middlewareClass)) {
            $instance = new $middlewareClass();
            if (method_exists($instance, 'handle')) {
                $instance->handle();
            }
        }
    }
    
}