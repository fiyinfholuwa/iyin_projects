<?php
declare(strict_types=1);

namespace FraudGuard;

final class Router
{
    private array $routes = [];

    public function get(string $pattern, callable $handler): void { $this->add('GET', $pattern, $handler); }
    public function post(string $pattern, callable $handler): void { $this->add('POST', $pattern, $handler); }
    public function patch(string $pattern, callable $handler): void { $this->add('PATCH', $pattern, $handler); }

    private function add(string $method, string $pattern, callable $handler): void
    {
        $this->routes[] = [$method, $pattern, $handler];
    }

    public function dispatch(string $method, string $path): never
    {
        foreach ($this->routes as [$routeMethod, $pattern, $handler]) {
            if ($routeMethod !== $method) continue;
            $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
            if ($regex === null) continue;
            if (preg_match('#^' . $regex . '$#', $path, $matches) === 1) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                try {
                    JsonResponse::send($handler($params));
                } catch (\InvalidArgumentException $exception) {
                    JsonResponse::send(['error' => $exception->getMessage()], 422);
                } catch (\Throwable $exception) {
                    error_log($exception->getMessage());
                    JsonResponse::send(['error' => 'An unexpected server error occurred.'], 500);
                }
            }
        }

        JsonResponse::send(['error' => 'Endpoint not found.'], 404);
    }
}

