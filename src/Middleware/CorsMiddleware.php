<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;

final class CorsMiddleware
{
    public function handle(Request $request, callable $next): Response
    {
        if ($request->method() === 'OPTIONS') {
            return $this->withCors(new Response(204, [], ''));
        }

        $response = $next($request);
        return $this->withCors($response);
    }

    private function withCors(Response $response): Response
    {
        return $response
            ->withHeader('Access-Control-Allow-Origin', '*')
            ->withHeader('Access-Control-Allow-Methods', 'GET,POST,PUT,DELETE,OPTIONS')
            ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
    }
}
