<?php

use App\Lib\Http\Request;
use App\Lib\Http\Router;
use App\Lib\Http\Response;

$autoload = __DIR__ . '/../vendor/autoload.php';
require_once $autoload;

function sendResponse(Response $response): void {
    http_response_code($response->getStatus());
    foreach ($response->getHeaders() as $name => $values) {
        if (is_array($values)) {
            foreach ($values as $value) {
                header(sprintf('%s: %s', $name, $value));
            }
            continue;
        }
        header(sprintf('%s: %s', $name, $values));
    }
    echo $response->getContent();
}


try {
    $request = new Request();
    $response = Router::route($request);

    sendResponse($response);
    exit();
} catch(\RuntimeException $e) {
    $response = Response::json(['error' => $e->getMessage()], 400);
    sendResponse($response);
} catch(\Exception $e) {
    $status = $e->getCode();
    if (!is_int($status) || $status < 400 || $status > 599) {
        $status = 500;
    }
    $response = Response::json(['error' => $e->getMessage()], $status);
    sendResponse($response);
}
