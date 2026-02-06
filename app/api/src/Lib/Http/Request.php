<?php

namespace App\Lib\Http;

class Request {
    private string $uri;
    private string $path;
    private string $method;
    private array $headers;
    private array $params;
    private array $urlParams;
    private string $payload;

    public function __construct() {
        $this->uri = $_SERVER['REQUEST_URI'];
        $this->path = parse_url($this->uri, PHP_URL_PATH);
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->headers = getallheaders();
        $this->params = [];
        $this->urlParams = $_GET;
        $this->payload = file_get_contents('php://input');
    }

    public function getUri(): string {
        return $this->uri;
    }

    public function getPath(): string {
        return $this->path;
    }

    public function getMethod(): string {
        return $this->method;
    }

    public function addParam(string $key, string $value): self {
        $this->params[$key] = $value;
        
        return $this;
    }

    public function setParams(array $params): void {
        $this->params = $params;
    }

    public function getParams(): array {
        return $this->params;
    }

    public function getParam(string $key): string {
        if(!isset($this->params[$key])) {
            return '';
        }
        
        return $this->params[$key];
    }

    public function getUrlParams(): array {
        return $this->urlParams;
    }
    
    public function getHeaders(): array {
        return $this->headers;
    }

    public function getPayload(): string {
        return $this->payload;
    }
}
