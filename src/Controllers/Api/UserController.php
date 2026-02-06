<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\JsonResponse;
use App\Core\Request;
use App\Core\TokenService;
use App\Repositories\BlogRepository;
use App\Repositories\UserRepository;

final class UserController
{
    public function __construct(
        private UserRepository $users = new UserRepository(),
        private BlogRepository $blogs = new BlogRepository()
    ) {}

    public function blogsByUser(Request $request, array $params): JsonResponse
    {
        $id = (int)($params['id'] ?? 0);
        if ($id <= 0) return JsonResponse::notFound('User introuvable');

        if (!$this->users->findById($id)) {
            return JsonResponse::notFound('User introuvable');
        }

        return JsonResponse::ok($this->blogs->findByUserId($id));
    }

    public function updateMe(Request $request): JsonResponse
    {
        $token = $request->bearerToken();
        $payload = $token ? TokenService::fromConfig()->verify($token) : null;
        if (!$payload) return JsonResponse::unauthorized('Missing or invalid token');

        $userId = (int)$payload['uid'];

        $data = $request->json();
        if (!$data) return JsonResponse::unprocessable('JSON body required');

        $name = trim((string)($data['name'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));

        $errors = [];
        if ($name === '') $errors['name'] = 'required';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'invalid';
        if ($errors) return JsonResponse::unprocessable('Validation error', $errors);

        $ok = $this->users->updateProfile($userId, $name, $email);
        if (!$ok) return JsonResponse::error('Unable to update profile', 500);

        return JsonResponse::ok([
            'id' => $userId,
            'name' => $name,
            'email' => $email,
        ]);
    }
}
