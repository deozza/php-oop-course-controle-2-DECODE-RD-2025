<?php

namespace App\Lib\Http;

use App\Lib\Controllers\AbstractController;



class Router {

    const string CONTROLLER_NAMESPACE_PREFIX = "App\\Controllers\\";
    const string ROUTE_CONFIG_PATH = __DIR__ . '/../../../config/routes.json';
    

    public static function route(Request $request): Response {
        $config = self::getConfig();

        $requestPath = $request->getPath();
        if (!self::isApiPath($requestPath)) {
            return Response::json(['error' => 'Route not found'], 404);
        }

        $relativePath = self::stripApiPrefix($requestPath);
        $pathMatched = false;
        $allowedMethods = [];

        foreach($config as $route) {
            $params = self::matchUriParams($relativePath, $route);
            if ($params === false) {
                continue;
            }

            $pathMatched = true;
            $allowedMethods[] = $route['method'];

            if(self::checkMethod($request, $route) === false) {
                continue;
            }

            $request->setParams($params);

            $controller = self::getControllerInstance($route['controller']);
            $method = strtolower($request->getMethod());
            if (method_exists($controller, $method)) {
                return $controller->{$method}($request);
            }
            return $controller->process($request);
        }

        if ($pathMatched === false) {
            return Response::json(['error' => 'Route not found'], 404);
        }

        $allow = implode(', ', array_values(array_unique($allowedMethods)));
        return Response::json(['error' => 'Method not allowed'], 405, ['Allow' => $allow]);
    }
    
    private static function getConfig(): array {
        $routesConfigContent = file_get_contents(self::ROUTE_CONFIG_PATH);

        return json_decode($routesConfigContent, true);
    }

    private static function checkMethod(Request $request, array $route): bool {
        return $request->getMethod() === $route['method'];
    }

    private static function matchUriParams(string $requestPath, array $route): array|bool {
        $path = $route['path'];

        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $requestPath, $matches)) {
            return array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        }
        return false;
    }


    private static function getControllerInstance(string $controller): AbstractController {
        $controllerClass = self::CONTROLLER_NAMESPACE_PREFIX . $controller;

        if(class_exists($controllerClass) === false) {
            throw new \Exception('Route not found', 404);
        }

        $controllerInstance = new $controllerClass();

        if(is_subclass_of($controllerInstance, AbstractController::class)=== false){
            throw new \Exception('Route not found', 404);
        }
        
        return $controllerInstance;
    }

    private static function isApiPath(string $path): bool {
        return $path === '/api' || str_starts_with($path, '/api/');
    }

    private static function stripApiPrefix(string $path): string {
        if ($path === '/api') {
            return '/';
        }

        $stripped = substr($path, 4);
        if ($stripped === '') {
            return '/';
        }
        if ($stripped[0] !== '/') {
            return '/' . $stripped;
        }
        return $stripped;
    }
}
