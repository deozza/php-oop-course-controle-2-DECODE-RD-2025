<?php
declare(strict_types=1);

namespace App\Core;

final class TokenService
{
    public function __construct(
        private string $secret,
        private int $ttlSeconds = 86400 
    ) {}

    public static function fromConfig(): self
    {
        $config = require __DIR__ . '/../../config/config.php';
        return new self((string)$config['app_secret'], 86400);
    }

    public function create(int $userId): string
    {
        $header = $this->b64url(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = $this->b64url(json_encode([
            'uid' => $userId,
            'exp' => time() + $this->ttlSeconds,
        ]));

        $sig = $this->sign("$header.$payload");
        return "$header.$payload.$sig";
    }

    public function verify(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;

        [$h, $p, $s] = $parts;

        $expected = $this->sign("$h.$p");
        if (!hash_equals($expected, $s)) return null;

        $payload = json_decode($this->b64urlDecode($p), true);
        if (!is_array($payload)) return null;

        if (!isset($payload['uid'], $payload['exp'])) return null;
        if ((int)$payload['exp'] < time()) return null;

        return $payload;
    }

    private function sign(string $data): string
    {
        return $this->b64url(hash_hmac('sha256', $data, $this->secret, true));
    }

    private function b64url(string $raw): string
    {
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    private function b64urlDecode(string $b64): string
    {
        $pad = strlen($b64) % 4;
        if ($pad) $b64 .= str_repeat('=', 4 - $pad);
        return base64_decode(strtr($b64, '-_', '+/')) ?: '';
    }
}
