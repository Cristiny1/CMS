<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\Category;
use Models\Comment;
use Models\Post;
use Models\User;

class DashboardController extends Controller
{
    public function index(): void
    {
        $postModel = new Post();
        $commentModel = new Comment();
        $categoryModel = new Category();
        $userModel = new User();

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => [
                'posts' => $postModel->countAll(),
                'users' => $userModel->countAll(),
                'categories' => $categoryModel->countAll(),
                'comments' => $commentModel->countAll(),
            ],
            'recentPosts' => $postModel->recent(5),
            'recentComments' => $commentModel->recent(5),
            'recentCategories' => $categoryModel->recentWithPostCounts(5),
        ]);
    }
}
