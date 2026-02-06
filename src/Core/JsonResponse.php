<?php
declare(strict_types=1);

namespace App\Core;

final class JsonResponse extends Response
{
    public static function ok(mixed $data, int $status = 200): self
    {
        return new self($status, ['Content-Type' => 'application/json'], json_encode(['data' => $data], JSON_UNESCAPED_UNICODE));
    }

    public static function created(mixed $data): self
    {
        return self::ok($data, 201);
    }

    public static function noContent(): self
    {
        return new self(204, ['Content-Type' => 'application/json'], '');
    }

    public static function error(string $message, int $status = 400, mixed $details = null): self
    {
        $payload = ['error' => ['message' => $message]];
        if ($details !== null) $payload['error']['details'] = $details;

        return new self($status, ['Content-Type' => 'application/json'], json_encode($payload, JSON_UNESCAPED_UNICODE));
    }

    public static function notFound(string $message = 'Not found'): self
    {
        return self::error($message, 404);
    }

    public static function unauthorized(string $message = 'Unauthorized'): self
    {
        return self::error($message, 401);
    }

    public static function forbidden(string $message = 'Forbidden'): self
    {
        return self::error($message, 403);
    }

    public static function unprocessable(string $message = 'Validation error', mixed $details = null): self
    {
        return self::error($message, 422, $details);
    }
}
