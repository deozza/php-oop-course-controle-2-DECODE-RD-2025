<?php
declare(strict_types=1);

namespace App\Core;

use Throwable;

final class ExceptionHandler
{
    public function handle(Throwable $e): void
    {
        $config = require __DIR__ . '/../../config/config.php';
        $debug = (bool)($config['debug'] ?? false);

        $payload = [
            'message' => 'Internal Server Error',
        ];

        if ($debug) {
            $payload['exception'] = get_class($e);
            $payload['details'] = $e->getMessage();
            $payload['file'] = $e->getFile() . ':' . $e->getLine();
        }

        JsonResponse::error($payload['message'], 500, $payload)->send();
    }
}
