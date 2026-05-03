<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\Comment;
use Models\Post;

class CommentController extends Controller
{
    private Comment $comments;
    private Post $posts;

    public function __construct()
    {
        $this->comments = new Comment();
        $this->posts = new Post();
    }

    public function store(): void
    {
        verify_csrf();

        $postId = (int) ($_POST['post_id'] ?? 0);
        $parentId = max(0, (int) ($_POST['parent_id'] ?? 0));
        $body = trim($_POST['body'] ?? '');
        $post = $this->posts->find($postId);

        if (! $post) {
            flash('error', 'Post not found.');
            redirect('dashboard');
        }

        if ($body === '') {
            flash('error', 'Comment body is required.');
            redirect('post/' . $post['slug'] . '#comments');
        }

        if ($parentId > 0) {
            $parentComment = $this->comments->find($parentId);
            if (! $parentComment || (int) $parentComment['post_id'] !== $postId) {
                flash('error', 'Reply target is invalid.');
                redirect('post/' . $post['slug'] . '#comments');
            }
        }

        $this->comments->create([
            'post_id' => $postId,
            'user_id' => (int) auth_user()['id'],
            'parent_id' => $parentId > 0 ? $parentId : null,
            'body' => $body,
        ]);

        flash('success', $parentId > 0 ? 'Reply added successfully.' : 'Comment added successfully.');
        redirect('post/' . $post['slug'] . '#comments');
    }

    public function delete(string $id): void
    {
        verify_csrf();

        $comment = $this->comments->find((int) $id);
        if (! $comment) {
            flash('error', 'Comment not found.');
            redirect('dashboard');
        }

        if (! is_admin() && (int) $comment['user_id'] !== (int) auth_user()['id']) {
            flash('error', 'You cannot delete this comment.');
            redirect('dashboard');
        }

        $post = $this->posts->find((int) $comment['post_id']);
        $this->comments->delete((int) $id);
        flash('success', 'Comment deleted successfully.');
        redirect($post ? 'post/' . $post['slug'] . '#comments' : 'dashboard');
    }
}
