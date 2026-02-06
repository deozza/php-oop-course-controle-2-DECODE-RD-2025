<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\JsonResponse;
use App\Core\Request;
use App\Core\Response;
use App\Core\TokenService;

final class AuthMiddleware
{
    public function __construct(
        private TokenService $tokens = new TokenService('dev_secret_change_me')
    ) {
        $this->tokens = TokenService::fromConfig();
    }

    public function __invoke(Request $request, array $params, callable $next): Response
    {
        $token = $request->bearerToken();
        if (!$token) return JsonResponse::unauthorized('Missing Bearer token');

        $payload = $this->tokens->verify($token);
        if (!$payload) return JsonResponse::unauthorized('Invalid token');

        $request->setAttribute('user_id', (int)$payload['uid']);
        return $next();
    }
}
