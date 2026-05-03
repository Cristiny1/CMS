<?php
$isLoggedIn = isset($_SESSION['user']);
$user = $_SESSION['user'] ?? null;
$isAdmin = $isLoggedIn && ($user['role'] === 'admin');

$categories    = $categories    ?? [];
$posts         = $posts         ?? [];
$currentCategory = $currentCategory ?? null;
$currentUserProfile = $currentUserProfile ?? null; // For viewing a specific user's posts
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CMS – <?= $currentUserProfile ? $currentUserProfile['username'] . "'s Posts" : 'Home' ?></title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ── TOKENS ─────────────────────────────────────────── */
:root {
    --ink:      #0d0d12;
    --mid:      #64748b;
    --muted:    #94a3b8;
    --line:     #e8edf3;
    --surface:  #f8fafd;
    --white:    #ffffff;
    --accent:   #4f46e5;
    --accent2:  #7c3aed;
    --warm:     #f59e0b;
    --radius:   14px;
    --font-body: 'DM Sans', sans-serif;
    --font-head: 'Playfair Display', Georgia, serif;
    --nav-h:    62px;
    --shadow-sm: 0 2px 8px rgba(0,0,0,.06);
    --shadow-md: 0 6px 24px rgba(0,0,0,.09);
    --trans: all .22s ease;
}

/* ── RESET ───────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
    font-family: var(--font-body);
    background: var(--surface);
    color: var(--ink);
    min-height: 100vh;
    -webkit-font-smoothing: antialiased;
}
a { text-decoration: none; color: inherit; }
img { max-width: 100%; display: block; }

/* ── NAVBAR ──────────────────────────────────────────── */
.navbar {
    position: sticky;
    top: 0;
    z-index: 900;
    height: var(--nav-h);
    background: rgba(255,255,255,.88);
    backdrop-filter: blur(14px);
    border-bottom: 1px solid var(--line);
    display: flex;
    align-items: center;
    padding: 0 28px;
    gap: 20px;
}

.brand {
    font-family: var(--font-head);
    font-weight: 800;
    font-size: 22px;
    color: var(--ink);
    letter-spacing: -.5px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.brand-dot {
    width: 8px; height: 8px;
    background: var(--accent);
    border-radius: 50%;
    display: inline-block;
}

/* category strip */
.nav-cats {
    display: flex;
    align-items: center;
    gap: 4px;
    overflow-x: auto;
    scrollbar-width: none;
    flex: 1;
}
.nav-cats::-webkit-scrollbar { display: none; }

.nav-cats a {
    padding: 5px 13px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 500;
    white-space: nowrap;
    color: var(--mid);
    transition: var(--trans);
}
.nav-cats a:hover,
.nav-cats a.active {
    background: var(--accent);
    color: #fff;
}

/* auth */
.nav-auth {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
.btn-nav {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 500;
    border: 1.5px solid var(--line);
    color: var(--ink);
    background: var(--white);
    transition: var(--trans);
    cursor: pointer;
}
.btn-nav:hover { border-color: var(--accent); color: var(--accent); }
.btn-nav.primary {
    background: var(--ink);
    color: #fff;
    border-color: var(--ink);
}
.btn-nav.primary:hover { background: var(--accent); border-color: var(--accent); }
.btn-nav i { font-size: 12px; }

/* avatar pill */
.avatar-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px 5px 6px;
    border-radius: 999px;
    background: var(--surface);
    border: 1.5px solid var(--line);
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    cursor: pointer;
    transition: var(--trans);
}
.avatar-pill:hover {
    border-color: var(--accent);
    background: var(--white);
}
.avatar-circle {
    width: 26px; height: 26px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ── PROFILE HEADER (NEW) ───────────────────────────── */
.profile-header {
    max-width: 900px;
    margin: 32px auto 0;
    padding: 0 24px;
}
.profile-card {
    background: var(--white);
    border-radius: var(--radius);
    border: 1px solid var(--line);
    padding: 32px;
    display: flex;
    gap: 32px;
    align-items: center;
    flex-wrap: wrap;
    box-shadow: var(--shadow-sm);
}
.profile-avatar-large {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.profile-avatar-large i {
    font-size: 48px;
    color: white;
}
.profile-avatar-large img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}
.profile-info {
    flex: 1;
}
.profile-info h1 {
    font-family: var(--font-head);
    font-size: 32px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.profile-badge {
    background: var(--accent);
    color: white;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}
.profile-badge.admin {
    background: var(--warm);
}
.profile-meta {
    display: flex;
    gap: 20px;
    color: var(--mid);
    font-size: 14px;
    margin: 12px 0;
}
.profile-meta i {
    margin-right: 5px;
}
.profile-bio {
    color: var(--ink);
    line-height: 1.6;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid var(--line);
}
.edit-profile-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 16px;
    padding: 8px 20px;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 999px;
    font-size: 13px;
    font-weight: 500;
    transition: var(--trans);
}
.edit-profile-btn:hover {
    border-color: var(--accent);
    color: var(--accent);
}

/* ── FLASH ───────────────────────────────────────────── */
.flash-wrap { max-width: 900px; margin: 16px auto 0; padding: 0 24px; }
.flash-success, .flash-error {
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}
.flash-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.flash-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

/* ── HERO STRIP ──────────────────────────────────────── */
.hero-strip {
    max-width: 900px;
    margin: 32px auto 0;
    padding: 0 24px;
}
.hero-strip h1 {
    font-family: var(--font-head);
    font-size: clamp(32px, 5vw, 52px);
    line-height: 1.12;
    letter-spacing: -.5px;
    color: var(--ink);
}
.hero-strip h1 em {
    font-style: italic;
    color: var(--accent);
}
.hero-strip p {
    margin-top: 12px;
    font-size: 16px;
    color: var(--mid);
    max-width: 520px;
    line-height: 1.6;
}

/* active category heading */
.category-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}
.category-heading span {
    font-size: 13px;
    font-weight: 600;
    color: var(--white);
    background: var(--accent);
    padding: 4px 12px;
    border-radius: 999px;
}

/* ── FEED LAYOUT ─────────────────────────────────────── */
.feed-wrap {
    max-width: 900px;
    margin: 36px auto 60px;
    padding: 0 24px;
    display: flex;
    flex-direction: column;
    gap: 28px;
}

/* ── POST CARD WITH AUTHOR ───────────────────────────── */
.post-card {
    background: var(--white);
    border-radius: var(--radius);
    border: 1px solid var(--line);
    display: grid;
    grid-template-columns: 280px 1fr;
    overflow: hidden;
    transition: var(--trans);
    box-shadow: var(--shadow-sm);
    position: relative;
}
.post-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

/* alternate: every other card flips the image right */
.post-card:nth-child(even) {
    grid-template-columns: 1fr 280px;
}
.post-card:nth-child(even) .post-img { order: 2; }
.post-card:nth-child(even) .post-body { order: 1; }

.post-img {
    position: relative;
    overflow: hidden;
    background: var(--line);
    min-height: 220px;
}
.post-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}
.post-card:hover .post-img img { transform: scale(1.04); }

/* no-image fallback */
.post-img-placeholder {
    width: 100%;
    height: 100%;
    min-height: 220px;
    background: linear-gradient(135deg, #e0e7ff, #ede9fe);
    display: flex;
    align-items: center;
    justify-content: center;
}
.post-img-placeholder i {
    font-size: 42px;
    color: var(--accent);
    opacity: .35;
}

.post-body {
    padding: 28px 30px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
}

.post-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    font-size: 12px;
    color: var(--muted);
}
.post-meta .cat-badge {
    background: #ede9fe;
    color: var(--accent2);
    padding: 3px 10px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 11px;
}
.post-meta i { font-size: 11px; margin-right: 3px; }

/* ── AUTHOR INFO IN POST (NEW) ───────────────────────── */
.post-author {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 8px 0 4px;
    padding: 8px 0 4px;
    border-top: 1px solid var(--line);
}
.author-avatar-small {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.author-avatar-small img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.author-avatar-small i {
    font-size: 12px;
    color: white;
}
.author-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    transition: color .2s;
}
.author-name:hover {
    color: var(--accent);
}
.author-role {
    font-size: 10px;
    color: var(--muted);
    margin-left: 6px;
}

.post-title {
    font-family: var(--font-head);
    font-size: 21px;
    line-height: 1.25;
    color: var(--ink);
    font-weight: 700;
    transition: color .2s;
}
.post-title:hover { color: var(--accent); }

.post-excerpt {
    font-size: 14px;
    color: var(--mid);
    line-height: 1.65;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.read-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 13px;
    font-weight: 600;
    color: var(--accent);
    margin-top: 4px;
    transition: gap .2s;
}
.read-link:hover { gap: 12px; }
.read-link i { font-size: 11px; }

/* ── EMPTY STATE ─────────────────────────────────────── */
.empty-state {
    text-align: center;
    padding: 80px 24px;
    color: var(--muted);
}
.empty-state i { font-size: 48px; margin-bottom: 16px; display: block; opacity: .4; }
.empty-state p { font-size: 16px; }
.empty-state .create-post-link {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 24px;
    background: var(--accent);
    color: white;
    border-radius: 999px;
    font-weight: 500;
    transition: var(--trans);
}
.empty-state .create-post-link:hover {
    background: var(--accent2);
    transform: translateY(-2px);
}

/* ── FOOTER ──────────────────────────────────────────── */
.site-footer {
    border-top: 1px solid var(--line);
    padding: 24px;
    text-align: center;
    font-size: 13px;
    color: var(--muted);
}
.site-footer a { color: var(--accent); }

/* ── RESPONSIVE ──────────────────────────────────────── */
@media (max-width: 680px) {
    .navbar { padding: 0 16px; gap: 12px; }
    .brand { font-size: 18px; }
    .nav-cats { display: none; }

    .profile-card {
        flex-direction: column;
        text-align: center;
        padding: 24px;
    }
    .profile-meta {
        justify-content: center;
    }
    .profile-info h1 {
        justify-content: center;
    }

    .post-card,
    .post-card:nth-child(even) {
        grid-template-columns: 1fr;
    }
    .post-card:nth-child(even) .post-img,
    .post-card:nth-child(even) .post-body { order: unset; }
    .post-img { min-height: 180px; }

    .hero-strip { margin-top: 20px; }
    .hero-strip h1 { font-size: 28px; }
}
</style>
</head>
<body>

<!-- ══ FLASH MESSAGES ══════════════════════════════════ -->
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

<!-- ══ PROFILE HEADER (if viewing user posts) ══════════ -->
<?php if ($currentUserProfile): ?>
<div class="profile-header">
    <div class="profile-card">
        <div class="profile-avatar-large">
            <?php if (!empty($currentUserProfile['avatar'])): ?>
                <img src="<?= uploads_url($currentUserProfile['avatar']) ?>" alt="<?= e($currentUserProfile['username']) ?>">
            <?php else: ?>
                <i class="fas fa-user-circle"></i>
            <?php endif; ?>
        </div>
        <div class="profile-info">
            <h1>
                <?= e($currentUserProfile['username']) ?>
                <?php if ($currentUserProfile['role'] === 'admin'): ?>
                    <span class="profile-badge admin"><i class="fas fa-crown"></i> Admin</span>
                <?php elseif ($currentUserProfile['role'] === 'editor'): ?>
                    <span class="profile-badge"><i class="fas fa-edit"></i> Editor</span>
                <?php endif; ?>
            </h1>
            <div class="profile-meta">
                <span><i class="fas fa-calendar-alt"></i> Joined <?= date('F Y', strtotime($currentUserProfile['created_at'] ?? 'now')) ?></span>
                <span><i class="fas fa-pen-fancy"></i> <?= $currentUserProfile['post_count'] ?? 0 ?> posts</span>
            </div>
            <?php if (!empty($currentUserProfile['bio'])): ?>
                <div class="profile-bio">
                    <i class="fas fa-quote-left" style="color: var(--accent); opacity: 0.6; margin-right: 8px;"></i>
                    <?= e($currentUserProfile['bio']) ?>
                </div>
            <?php endif; ?>
            <?php if ($isLoggedIn && $user['id'] == ($currentUserProfile['id'] ?? null)): ?>
                <a href="<?= base_url('profile/edit') ?>" class="edit-profile-btn">
                    <i class="fas fa-user-edit"></i> Edit Profile
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ══ HERO ════════════════════════════════════════════ -->
<div class="hero-strip">
    <?php if (!empty($currentCategory)): ?>
        <div class="category-heading">
            <span><i class="fas fa-folder" style="margin-right:6px"></i><?= e($currentCategory) ?></span>
        </div>
        <h1>Articles in <em><?= e($currentCategory) ?></em></h1>
    <?php elseif ($currentUserProfile): ?>
        <h1>Stories by <em><?= e($currentUserProfile['username']) ?></em></h1>
        <p>Explore all articles written by <?= e($currentUserProfile['username']) ?></p>
    <?php else: ?>
        <h1>Stories worth <em>reading</em></h1>
        <p>Explore the latest articles, guides, and updates from our community of writers.</p>
    <?php endif; ?>
</div>

<!-- ══ FEED ════════════════════════════════════════════ -->
<div class="feed-wrap">

    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $post): ?>
            <?php
                $postUrl  = base_url('post/' . $post['slug']);
                $readTime = reading_time($post['content']);
                $dateStr  = date('M j, Y', strtotime($post['created_at']));
                $authorName = $post['author_name'] ?? ($post['username'] ?? 'Anonymous');
                $authorRole = $post['author_role'] ?? 'member';
                $authorId = $post['user_id'] ?? ($post['author_id'] ?? null);
                $authorAvatar = $post['author_avatar'] ?? null;
            ?>
            <article class="post-card">

                <!-- Image -->
                <div class="post-img">
                    <?php if (!empty($post['image'])): ?>
                        <img src="<?= uploads_url($post['image']) ?>"
                             alt="<?= e($post['title']) ?>"
                             loading="lazy">
                    <?php else: ?>
                        <div class="post-img-placeholder">
                            <i class="fas fa-image"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Body -->
                <div class="post-body">

                    <div class="post-meta">
                        <span class="cat-badge"><?= e($post['category_name']) ?></span>
                        <span><i class="far fa-calendar"></i><?= $dateStr ?></span>
                        <span><i class="far fa-clock"></i><?= $readTime ?> min read</span>
                    </div>

                    <a href="<?= $postUrl ?>" class="post-title">
                        <?= e($post['title']) ?>
                    </a>

                    <p class="post-excerpt">
                        <?= e(excerpt($post['content'], 180)) ?>
                    </p>

                    <!-- ══ AUTHOR INFO (NEW) ═════════════════════ -->
                    <div class="post-author">
                        <a href="<?= base_url('user/' . $authorId) ?>" class="author-avatar-small">
                            <?php if (!empty($authorAvatar)): ?>
                                <img src="<?= uploads_url($authorAvatar) ?>" alt="<?= e($authorName) ?>">
                            <?php else: ?>
                                <i class="fas fa-user"></i>
                            <?php endif; ?>
                        </a>
                        <a href="<?= base_url('user/' . $authorId) ?>" class="author-name">
                            <?= e($authorName) ?>
                            <?php if ($authorRole === 'admin'): ?>
                                <span class="author-role">(Admin)</span>
                            <?php elseif ($authorRole === 'editor'): ?>
                                <span class="author-role">(Editor)</span>
                            <?php endif; ?>
                        </a>
                    </div>

                    <a href="<?= $postUrl ?>" class="read-link">
                        Read article <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </article>
        <?php endforeach; ?>

    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <p>
                <?php if ($currentUserProfile): ?>
                    No posts yet from <?= e($currentUserProfile['username']) ?>.
                <?php elseif ($currentCategory): ?>
                    No posts found in this category.
                <?php else: ?>
                    No posts found.
                <?php endif; ?>
            </p>
            <?php if ($isLoggedIn && (!$currentUserProfile || $user['id'] == ($currentUserProfile['id'] ?? null))): ?>
                <a href="<?= base_url('post/create') ?>" class="create-post-link">
                    <i class="fas fa-plus"></i> Create Your First Post
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<!-- ══ FOOTER ══════════════════════════════════════════ -->
<footer class="site-footer">
    &copy; <?= date('Y') ?> CMS &mdash; Built with <i class="fas fa-heart" style="color: #e11d48;"></i> by Chanrorn.
</footer>

<script>
// Optional: Add confirmation before logout
document.querySelectorAll('.logout-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
        if (!confirm('Are you sure you want to logout?')) {
            e.preventDefault();
        }
    });
});
</script>

</body>
</html>