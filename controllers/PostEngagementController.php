<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\Post;

class PostEngagementController extends Controller
{
    private Post $posts;

    public function __construct()
    {
        $this->posts = new Post();
    }

    public function like(string $id): void
    {
        verify_csrf();

        $post = $this->posts->find((int) $id);
        if (! $post) {
            $this->respondNotFound();
        }

        if (! is_logged_in()) {
            $this->respondUnauthorized();
        }

        $result = $this->posts->toggleLike((int) $id, (int) auth_user()['id']);

        if ($this->expectsJson()) {
            $this->json([
                'liked' => $result['liked'],
                'likes_count' => $result['likes_count'],
            ]);
            return;
        }

        flash('success', $result['liked'] ? 'Post liked.' : 'Like removed.');
        redirect('post/' . $post['slug']);
    }

    public function share(string $id): void
    {
        verify_csrf();

        $post = $this->posts->find((int) $id);
        if (! $post) {
            $this->respondNotFound();
        }

        $sharesCount = $this->posts->incrementShareCount((int) $id);

        if ($this->expectsJson()) {
            $this->json([
                'shares_count' => $sharesCount,
            ]);
            return;
        }

        flash('success', 'Post shared.');
        redirect('post/' . $post['slug']);
    }

    private function expectsJson(): bool
    {
        return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
    }

    private function respondUnauthorized(): void
    {
        if ($this->expectsJson()) {
            $this->json([
                'message' => 'Please log in to like posts.',
                'login_url' => base_url('login'),
            ], 401);
            return;
        }

        flash('error', 'Please log in to like posts.');
        redirect('login');
    }

    private function respondNotFound(): void
    {
        if ($this->expectsJson()) {
            $this->json(['message' => 'Post not found.'], 404);
            return;
        }

        http_response_code(404);
        $this->view('errors/404', ['title' => 'Post Not Found']);
    }

    private function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload, JSON_THROW_ON_ERROR);
        exit;
    }
}
