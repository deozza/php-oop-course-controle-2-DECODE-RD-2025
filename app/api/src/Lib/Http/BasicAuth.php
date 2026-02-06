<?php

namespace App\Lib\Http;

use App\Lib\Http\Response;

class BasicAuth
{
    public function requireAuth():void {
        $headers = getallheaders();
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $headers['Authorization'] ?? $headers['authorization'] ?? '';


    }

    private function deny(): void{
        $response = new Response();

    }

}