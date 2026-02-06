<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\JsonResponse;
use App\Core\Request;
use App\Middleware\AuthMiddleware;
use App\Repositories\BlogRepository;
use App\Repositories\CommentRepository;

final class BlogController
{
    public function __construct(
        private BlogRepository $blogs = new BlogRepository(),
        private CommentRepository $comments = new CommentRepository(),
        private AuthMiddleware $auth = new AuthMiddleware(),
    ) {}

    public function index(Request $request): JsonResponse
    {
        return JsonResponse::ok($this->blogs->findAll());
    }

    public function show(Request $request, array $params): JsonResponse
    {
        $id = (int)($params['id'] ?? 0);
        if ($id <= 0) return JsonResponse::notFound('Blog introuvable');

        $blog = $this->blogs->findOne($id);
        if (!$blog) return JsonResponse::notFound('Blog introuvable');

        $blog['comments'] = $this->comments->findByPostId($id);

        return JsonResponse::ok($blog);
    }

    public function store(Request $request): JsonResponse
    {
        $token = $request->bearerToken();
    $payload = $token ? \App\Core\TokenService::fromConfig()->verify($token) : null;
        if (!$payload) return JsonResponse::unauthorized('Missing or invalid token');

        $userId = (int)$payload['uid'];

        $data = $request->json();
        if (!$data) return JsonResponse::unprocessable('JSON body required');

        $title = trim((string)($data['title'] ?? ''));
        $content = trim((string)($data['content'] ?? ''));

        $errors = [];
        if ($title === '') $errors['title'] = 'required';
        if ($content === '') $errors['content'] = 'required';
        if ($errors) return JsonResponse::unprocessable('Validation error', $errors);

        $id = $this->blogs->create($userId, $title, $content);

        return JsonResponse::created([
            'id' => $id,
            'title' => $title,
            'content' => $content,
            'user_id' => $userId,
        ]);
    }
}
