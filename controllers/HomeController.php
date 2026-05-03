<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\Category;
use Models\Comment;
use Models\Post;

class HomeController extends Controller
{
    private Post $posts;
    private Category $categories;
    private Comment $comments;

    public function __construct()
    {
        $this->posts = new Post();
        $this->categories = new Category();
        $this->comments = new Comment();
    }

    public function index(): void
    {
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $search  = trim($_GET['q'] ?? '');
        $perPage = (int) app_config('per_page', 6);

        $result = $this->posts->paginatePublic($page, $perPage, null, $search);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        $this->view('home/index', [
            'title' => 'Homepage',
            'posts' => $result['data'],
            'categories' => $this->categories->all(),
            'search' => $search,

            'heading' => $search === '' ? 'Latest Posts' : 'Search Results',
        ]);
    }

    public function search(): void
    {
        $this->index();
    }

    public function category(string $slug): void
    {
        $category = $this->categories->findBySlug($slug);

        if (! $category) {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Category Not Found']);
            return;
        }

        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) app_config('per_page', 6);

        $result = $this->posts->paginatePublic($page, $perPage, (int) $category['id']);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        $this->view('home/index', [
            'title' => $category['name'],
            'posts' => $result['data'],
            'categories' => $this->categories->all(),
            'search' => '',

            'heading' => 'Category: ' . $category['name'],
        ]);
    }

    public function show(string $slug): void
    {
        $post = $this->posts->findBySlug($slug);

        if (! $post) {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Post Not Found']);
            return;
        }

        $this->view('home/show', [
            'title' => $post['title'],
            'post' => $post,
            'comments' => $this->comments->forPost((int) $post['id']),
            'commentCount' => $this->comments->countForPost((int) $post['id']),
        ]);
    }
}