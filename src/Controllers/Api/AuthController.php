<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\JsonResponse;
use App\Core\Request;
use App\Core\TokenService;
use App\Repositories\UserRepository;

final class AuthController
{
    public function __construct(
    ?UserRepository $users = null,
    ?TokenService $tokens = null
) {
    $this->users  = $users  ?? new UserRepository();
    $this->tokens = $tokens ?? TokenService::fromConfig();
}


    public function register(Request $request): JsonResponse
    {
        $data = $request->json();
        if (!$data) return JsonResponse::unprocessable('JSON body required');

        $name = trim((string)($data['name'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');

        $errors = [];
        if ($name === '') $errors['name'] = 'required';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'invalid';
        if (strlen($password) < 6) $errors['password'] = 'min 6 chars';

        if ($errors) return JsonResponse::unprocessable('Validation error', $errors);

        if ($this->users->findByEmail($email)) {
            return JsonResponse::unprocessable('Validation error', ['email' => 'already exists']);
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $id = $this->users->create($name, $email, $hash);

        $token = $this->tokens->create($id);

        return JsonResponse::created([
            'user' => ['id' => $id, 'name' => $name, 'email' => $email],
            'token' => $token,
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->json();
        if (!$data) return JsonResponse::unprocessable('JSON body required');

        $email = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if ($email === '' || $password === '') {
            return JsonResponse::unprocessable('Validation error', ['email' => 'required', 'password' => 'required']);
        }

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, (string)$user['password'])) {
            return JsonResponse::unauthorized('Invalid credentials');
        }

        $token = $this->tokens->create((int)$user['id']);

        return JsonResponse::ok([
            'user' => [
                'id' => (int)$user['id'],
                'name' => (string)$user['name'],
                'email' => (string)$user['email'],
            ],
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        // Stateless: côté client on supprime le token
        return JsonResponse::noContent();
    }
}
