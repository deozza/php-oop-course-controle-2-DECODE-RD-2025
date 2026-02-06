<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable ...$handlers): void { $this->add('GET', $path, $handlers); }
    public function post(string $path, callable ...$handlers): void { $this->add('POST', $path, $handlers); }
    public function put(string $path, callable ...$handlers): void { $this->add('PUT', $path, $handlers); }
    public function delete(string $path, callable ...$handlers): void { $this->add('DELETE', $path, $handlers); }

    private function add(string $method, string $path, array $handlers): void
    {
        [$regex, $keys] = $this->compile($path);
        $this->routes[] = [
            'method' => $method,
            'pattern' => $regex,
            'keys' => $keys,
            'handlers' => $handlers,
        ];
    }

    private function compile(string $path): array
    {
        $keys = [];
        $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function ($m) use (&$keys) {
            $keys[] = $m[1];
            return '([0-9A-Za-z\-_]+)';
        }, $path);

        $regex = '#^' . $regex . '$#';
        return [$regex, $keys];
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->method();
        $path = $request->path();

        if ($method === 'OPTIONS') {
            return new Response(204, [], '');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            if (preg_match($route['pattern'], $path, $matches)) {
                array_shift($matches);

                $params = [];
                foreach ($route['keys'] as $i => $k) {
                    $params[$k] = $matches[$i] ?? null;
                }

                return $this->runPipeline($route['handlers'], $request, $params);
            }
        }

        return JsonResponse::notFound('Route not found');
    }

    private function runPipeline(array $handlers, Request $request, array $params): Response
    {
        $index = 0;

        $next = function () use (&$index, $handlers, $request, $params, &$next): Response {
            $handler = $handlers[$index] ?? null;
            if ($handler === null) {
                return JsonResponse::error('No handler', 500);
            }

            $index++;

            if ($this->expectsNext($handler)) {
                return $handler($request, $params, $next);
            }

            $ref = new \ReflectionFunction(\Closure::fromCallable($handler));
            $argc = $ref->getNumberOfParameters();

            if ($argc >= 2) return $handler($request, $params);
            return $handler($request);
        };

        return $next();
    }

    private function expectsNext(callable $handler): bool
    {
        $ref = new \ReflectionFunction(\Closure::fromCallable($handler));
        return $ref->getNumberOfParameters() >= 3;
    }
}
