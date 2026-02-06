<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\JsonResponse;
use App\Core\Request;
use App\Core\TokenService;
use App\Repositories\CommentRepository;
use App\Repositories\BlogRepository;

final class CommentController
{
    public function __construct(
        private CommentRepository $comments = new CommentRepository(),
        private BlogRepository $blogs = new BlogRepository()
    ) {}

    public function store(Request $request, array $params): JsonResponse
    {
        $token = $request->bearerToken();
        $payload = $token ? TokenService::fromConfig()->verify($token) : null;
        if (!$payload) return JsonResponse::unauthorized('Missing or invalid token');

        $userId = (int)$payload['uid'];

        $postId = (int)($params['id'] ?? 0);
        if ($postId <= 0) return JsonResponse::notFound('Post introuvable');

        if (!$this->blogs->findOne($postId)) {
            return JsonResponse::notFound('Post introuvable');
        }

        $data = $request->json();
        if (!$data) return JsonResponse::unprocessable('JSON body required');

        $content = trim((string)($data['content'] ?? ''));
        if ($content === '') return JsonResponse::unprocessable('Validation error', ['content' => 'required']);

        $id = $this->comments->create($postId, $userId, $content);

        return JsonResponse::created([
            'id' => $id,
            'post_id' => $postId,
            'user_id' => $userId,
            'content' => $content,
        ]);
    }
}
