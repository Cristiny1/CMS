<?php

declare(strict_types=1);

$appConfig = require dirname(__DIR__) . '/config/app.php';

session_name((string) $appConfig['session_name']);
session_start();

require dirname(__DIR__) . '/helpers/helpers.php';

spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'Core\\' => dirname(__DIR__) . '/core/',
        'Controllers\\' => dirname(__DIR__) . '/controllers/',
        'Models\\' => dirname(__DIR__) . '/models/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $relativeClass = substr($class, strlen($prefix));
        $path = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($path)) {
            require $path;
        }
    }
});

use Controllers\AuthController;
use Controllers\CategoryController;
use Controllers\CommentController;
use Controllers\DashboardController;
use Controllers\HomeController;
use Controllers\PostController;
use Controllers\PostEngagementController;
use Controllers\ProfileController;
use Core\Router;

$router = new Router();

/* =========================
   PUBLIC ROUTES
========================= */
$router->get('/', [HomeController::class, 'index']);
$router->get('/search', [HomeController::class, 'search']);
$router->get('/category/{slug}', [HomeController::class, 'category']);
$router->get('/post/{slug}', [HomeController::class, 'show']);
$router->post('/post/{id}/like', [PostEngagementController::class, 'like']);
$router->post('/post/{id}/share', [PostEngagementController::class, 'share']);

/* =========================
   AUTH ROUTES
========================= */
$router->get('/register', [AuthController::class, 'showRegister'], ['guest']);
$router->post('/register', [AuthController::class, 'register'], ['guest']);
$router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->post('/logout', [AuthController::class, 'logout'], ['auth']);

/* =========================
   DASHBOARD
========================= */
$router->get('/dashboard', [DashboardController::class, 'index'], ['auth']);

/* =========================
   POSTS MANAGEMENT
========================= */
$router->get('/posts', [PostController::class, 'index'], ['auth']);
$router->get('/posts/create', [PostController::class, 'create'], ['auth']);
$router->post('/posts/store', [PostController::class, 'store'], ['auth']);
$router->get('/posts/{id}/edit', [PostController::class, 'edit'], ['auth']);
$router->post('/posts/{id}/update', [PostController::class, 'update'], ['auth']);
$router->post('/posts/{id}/delete', [PostController::class, 'delete'], ['auth']);

/* =========================
   CATEGORIES
========================= */
$router->get('/categories', [CategoryController::class, 'index'], ['auth']);
$router->get('/categories/create', [CategoryController::class, 'create'], ['auth']);
$router->post('/categories/store', [CategoryController::class, 'store'], ['auth']);
$router->get('/categories/{id}/edit', [CategoryController::class, 'edit'], ['auth']);
$router->post('/categories/{id}/update', [CategoryController::class, 'update'], ['auth']);
$router->post('/categories/{id}/delete', [CategoryController::class, 'delete'], ['auth']);

/* =========================
   COMMENTS
========================= */
$router->post('/comments/store', [CommentController::class, 'store'], ['auth']);
$router->post('/comments/{id}/delete', [CommentController::class, 'delete'], ['auth']);

/* =========================
   PROFILE
========================= */
$router->get('/profile', [ProfileController::class, 'index'], ['auth']);
$router->get('/profile/edit', [ProfileController::class, 'edit'], ['auth']);
$router->post('/profile/update', [ProfileController::class, 'update'], ['auth']);
$router->post('/profile/upload-avatar', [ProfileController::class, 'uploadAvatar'], ['auth']);
$router->post('/profile/remove-avatar', [ProfileController::class, 'removeAvatar'], ['auth']);
$router->post('/profile/change-password', [ProfileController::class, 'changePassword'], ['auth']);

/* =========================
   DISPATCH (VERCEL FIXED)
========================= */

/* Get request URI safely */
$uri = $_SERVER['REQUEST_URI'] ?? '/';

/* Remove query string (?x=1) */
$uri = explode('?', $uri)[0];

/* Fix Vercel /index.php or /public issues */
$uri = str_replace('/public', '', $uri);
$uri = str_replace('/index.php', '', $uri);

/* Ensure root route is correct */
if ($uri === '' || $uri === false) {
    $uri = '/';
}

/* Dispatch request */
$router->dispatch(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $uri
);
