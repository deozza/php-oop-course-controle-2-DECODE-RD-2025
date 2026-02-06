<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    private array $attributes = [];
    private ?array $jsonBody = null;

    public function __construct(
        private string $method,
        private string $path,
        private array $queryParams,
        private array $headers,
        private string $rawBody
    ) {}

    public static function fromGlobals(): self
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        $headers = [];
        foreach ($_SERVER as $k => $v) {
            if (str_starts_with($k, 'HTTP_')) {
                $name = str_replace('_', '-', substr($k, 5));
                $headers[strtolower($name)] = $v;
            }
        }
        if (isset($_SERVER['CONTENT_TYPE'])) {
            $headers['content-type'] = $_SERVER['CONTENT_TYPE'];
        }

        $rawBody = file_get_contents('php://input') ?: '';

        return new self($method, $path, $_GET ?? [], $headers, $rawBody);
    }

    public function method(): string { return $this->method; }
    public function path(): string { return $this->path; }
    public function query(): array { return $this->queryParams; }
    public function rawBody(): string { return $this->rawBody; }

    public function header(string $name): ?string
    {
        $key = strtolower($name);
        return $this->headers[$key] ?? null;
    }

    public function bearerToken(): ?string
    {
        $auth = $this->header('authorization');
        if (!$auth) return null;
        if (preg_match('/Bearer\s+(.+)/i', $auth, $m)) {
            return trim($m[1]);
        }
        return null;
    }

    public function json(): ?array
    {
        if ($this->jsonBody !== null) return $this->jsonBody;

        $ct = $this->header('content-type') ?? '';
        if (!str_contains(strtolower($ct), 'application/json')) {
            $this->jsonBody = null;
            return null;
        }

        $decoded = json_decode($this->rawBody, true);
        $this->jsonBody = is_array($decoded) ? $decoded : null;
        return $this->jsonBody;
    }

    public function setAttribute(string $key, mixed $value): void
    {
        $this->attributes[$key] = $value;
    }

    public function getAttribute(string $key, mixed $default = null): mixed
    {
        return $this->attributes[$key] ?? $default;
    }
}
