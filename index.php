<?php
$isLoggedIn    = isset($_SESSION['user']);
$user          = $_SESSION['user'] ?? null;
$isAdmin       = $isLoggedIn && ($user['role'] === 'admin');
$categories    = $categories ?? [];
$posts         = $posts ?? [];
$currentCategory = $currentCategory ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CMS – Home</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/navbar.css') ?>">
<link rel="stylesheet" href="<?= asset('css/home.css') ?>">
</head>
<body>

<!-- NAVBAR -->

<!-- FLASH MESSAGES -->
<?php
$success = flash('success');
$error   = flash('error');
?>
<?php if ($success || $error): ?>
<div class="flash-wrap">
    <?php if ($success): ?>
        <div class="flash-success"><i class="fas fa-circle-check"></i> <?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="flash-error"><i class="fas fa-triangle-exclamation"></i> <?= e($error) ?></div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- HERO -->
<div class="hero-strip">
    <?php if (!empty($currentCategory)): ?>
        <div class="category-heading">
            <span><i class="fas fa-folder" style="margin-right:6px"></i><?= e($currentCategory) ?></span>
        </div>
        <h1>Articles in <em><?= e($currentCategory) ?></em></h1>
    <?php else: ?>
        <h1>Stories worth <em>reading</em></h1>
        <p>Explore the latest articles, guides, and updates from our community of writers.</p>
    <?php endif; ?>
</div>

<!-- FEED -->
<div class="feed-wrap">

    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $post): ?>
            <?php
                $postUrl  = base_url('post/' . $post['slug']);
                $readTime = reading_time($post['content']);
                $dateStr  = date('M j, Y', strtotime($post['created_at']));
            ?>
            <article class="post-card">

                <div class="post-img">
                    <?php if (!empty($post['image'])): ?>
                        <img src="<?= uploads_url($post['image']) ?>" alt="<?= e($post['title']) ?>">
                    <?php else: ?>
                        <div class="post-img-placeholder">
                            <i class="fas fa-image"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="post-body">
                    <div class="post-meta">
                        <span class="cat-badge"><?= e($post['category_name']) ?></span>
                        <span><i class="far fa-calendar"></i><?= $dateStr ?></span>
                        <span><i class="far fa-clock"></i><?= $readTime ?> min read</span>
                    </div>
                    <a href="<?= $postUrl ?>" class="post-title"><?= e($post['title']) ?></a>
                    <p class="post-excerpt"><?= e(excerpt($post['content'], 180)) ?></p>
                    <a href="<?= $postUrl ?>" class="read-link">
                        Read article <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

            </article>
        <?php endforeach; ?>

    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <p>No posts found<?= $currentCategory ? ' in this category' : '' ?>.</p>
        </div>
    <?php endif; ?>

</div>

<footer class="site-footer">
    &copy; <?= date('Y') ?> CMS &mdash; Built by RORO.
</footer>

</body>
</html>