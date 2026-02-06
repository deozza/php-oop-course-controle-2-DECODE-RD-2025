<?php
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';



use App\Core\Request;
use App\Core\Router;
use App\Core\ExceptionHandler;
use App\Middleware\CorsMiddleware;

use App\Controllers\Api\AuthController;
use App\Controllers\Api\BlogController;
use App\Controllers\Api\CommentController;
use App\Controllers\Api\UserController;

set_exception_handler([new ExceptionHandler(), 'handle']);

$request = Request::fromGlobals();

$router = new Router();

$router->get('/api/health', fn(Request $req) => \App\Core\JsonResponse::ok(['status' => 'ok']));

$router->post('/api/auth/register', [new AuthController(), 'register']);
$router->post('/api/auth/login',    [new AuthController(), 'login']);
$router->post('/api/auth/logout',   [new AuthController(), 'logout']); 

$router->get('/api/blogs',      [new BlogController(), 'index']);
$router->get('/api/blogs/{id}', [new BlogController(), 'show']);
$router->post('/api/blogs',     [new BlogController(), 'store']); 

$router->post('/api/blogs/{id}/comments', [new CommentController(), 'store']); 

$router->get('/api/users/{id}/blogs', [new UserController(), 'blogsByUser']);
$router->put('/api/me', [new UserController(), 'updateMe']); 

$cors = new CorsMiddleware();
$response = $cors->handle($request, fn(Request $r) => $router->dispatch($r));
$response->send();
