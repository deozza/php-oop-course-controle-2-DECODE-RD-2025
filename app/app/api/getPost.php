<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Controller\Post\GetPostController;

header('Content-Type: application/json');

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

try {
    
    $controller = new GetPostController();
    
    $posts = $controller->process($page, $limit);

    echo json_encode([
        'success' => true,
        'data' => $posts
    ]);

} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}