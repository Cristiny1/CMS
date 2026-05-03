<?php
/*
 * views/categories/index.php
 *
 * Variables from CategoryController:
 *   $categories      – array with post_count per category
 *   $editingCategory – array|null  (when ?edit=id is in the URL)
 */

// Get session and user data for navbar
session_start();
$isLoggedIn = isset($_SESSION['user']);
$user = $_SESSION['user'] ?? null;
$isAdmin = $isLoggedIn && ($user['role'] === 'admin');

$totalCategories     = count($categories ?? []);
$categoriesWithPosts = count(array_filter($categories ?? [], fn($c) => (int)($c['post_count'] ?? 0) > 0));
$totalPosts          = array_sum(array_map(fn($c) => (int)($c['post_count'] ?? 0), $categories ?? []));

$isEditing  = !empty($editingCategory);
$edit       = $editingCategory ?? null;
$formAction = $isEditing
    ? base_url('categories/' . $edit['id'] . '/update')
    : base_url('categories/store');

$swatches = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899'];

// Pass editing data to JS safely
$editJson = $edit ? json_encode([
    'id'   => $edit['id'],
    'name' => $edit['name'],
    'slug' => $edit['slug'],
], JSON_HEX_TAG | JSON_HEX_AMP) : 'null';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?= csrf_token() ?>">
<title>Categories · CMS Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ── TOKENS (HOMEPAGE STYLE) ─────────────────────────── */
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
    --shadow-lg: 0 12px 32px rgba(0,0,0,.12);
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

/* ── NAVBAR (HOMEPAGE STYLE) ─────────────────────────── */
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

.nav-links {
    display: flex;
    align-items: center;
    gap: 4px;
    overflow-x: auto;
    scrollbar-width: none;
    flex: 1;
}
.nav-links::-webkit-scrollbar { display: none; }

.nav-links a {
    padding: 5px 13px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 500;
    white-space: nowrap;
    color: var(--mid);
    transition: var(--trans);
}
.nav-links a:hover,
.nav-links a.active {
    background: var(--accent);
    color: #fff;
}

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

/* ── PAGE CONTAINER ──────────────────────────────────── */
.page-wrap {
    max-width: 1200px;
    margin: 0 auto;
    padding: clamp(28px,5vw,48px) clamp(16px,4vw,40px) 60px;
}

/* ── PAGE HEADER ─────────────────────────────────────── */
.page-header {
    margin-bottom: 32px;
}
.page-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--accent);
    background: var(--accent-dim);
    padding: 4px 10px;
    border-radius: 999px;
    margin-bottom: 16px;
}
.page-title {
    font-family: var(--font-head);
    font-size: clamp(32px, 5vw, 52px);
    font-weight: 800;
    line-height: 1.12;
    margin-bottom: 12px;
}
.page-sub {
    font-size: 16px;
    color: var(--mid);
    max-width: 600px;
    line-height: 1.6;
}

/* ── STATS CARDS ─────────────────────────────────────── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 36px;
}
.stat-card {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: var(--trans);
    cursor: pointer;
}
.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
    border-color: var(--accent);
}
.stat-icon {
    width: 52px;
    height: 52px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
}
.stat-info {
    flex: 1;
}
.stat-value {
    font-size: 28px;
    font-weight: 800;
    color: var(--ink);
    line-height: 1;
}
.stat-label {
    font-size: 12px;
    color: var(--mid);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 4px;
}

/* ── ACTION BAR ──────────────────────────────────────── */
.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}
.search-box {
    flex: 1;
    max-width: 320px;
    position: relative;
}
.search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--mid);
    font-size: 14px;
}
.search-box input {
    width: 100%;
    padding: 10px 14px 10px 40px;
    border: 1.5px solid var(--line);
    border-radius: 40px;
    font-family: var(--font-body);
    font-size: 14px;
    transition: var(--trans);
    background: var(--white);
}
.search-box input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}
.btn-create {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    background: var(--ink);
    color: white;
    border: none;
    border-radius: 40px;
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--trans);
}
.btn-create:hover {
    background: var(--accent);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

/* ── CATEGORIES PANEL ────────────────────────────────── */
.categories-panel {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}
.panel-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--line);
    background: var(--surface);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}
.panel-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 16px;
    font-weight: 700;
    color: var(--ink);
}
.panel-title i {
    color: var(--accent);
}
.panel-badge {
    padding: 4px 12px;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
    color: var(--mid);
}

/* Category List */
.category-list {
    max-height: 600px;
    overflow-y: auto;
}
.category-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 24px;
    border-bottom: 1px solid var(--line);
    transition: var(--trans);
}
.category-item:hover {
    background: var(--surface);
}
.category-swatch {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    flex-shrink: 0;
}
.category-info {
    flex: 1;
}
.category-name {
    font-size: 15px;
    font-weight: 600;
    color: var(--ink);
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.category-slug {
    font-family: monospace;
    font-size: 11px;
    color: var(--mid);
    background: var(--surface);
    padding: 2px 8px;
    border-radius: 6px;
}
.category-stats {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 6px;
}
.stat-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    color: var(--mid);
}
.category-post-count {
    background: var(--surface);
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    color: var(--ink);
    flex-shrink: 0;
}
.category-actions {
    display: flex;
    gap: 8px;
    flex-shrink: 0;
}
.icon-btn {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    border: 1px solid var(--line);
    background: var(--white);
    color: var(--mid);
    cursor: pointer;
    transition: var(--trans);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.icon-btn:hover {
    border-color: var(--accent);
    color: var(--accent);
    transform: translateY(-2px);
}
.icon-btn.danger:hover {
    border-color: #ef4444;
    color: #ef4444;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 24px;
    color: var(--mid);
}
.empty-state i {
    font-size: 48px;
    opacity: 0.4;
    margin-bottom: 16px;
    display: block;
}
.empty-state p {
    font-size: 15px;
    margin-bottom: 20px;
}

/* No Results */
.no-results {
    text-align: center;
    padding: 40px 24px;
    color: var(--mid);
    display: none;
}
.no-results i {
    font-size: 36px;
    opacity: 0.3;
    margin-bottom: 12px;
    display: block;
}

/* ── MODAL (HOMEPAGE STYLE) ──────────────────────────── */
.modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(4px);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: var(--trans);
}
.modal-backdrop.open {
    opacity: 1;
    visibility: visible;
}
.modal {
    background: var(--white);
    border-radius: var(--radius);
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    transform: scale(0.95);
    transition: var(--trans);
    box-shadow: var(--shadow-lg);
}
.modal-backdrop.open .modal {
    transform: scale(1);
}
.modal-header {
    padding: 24px 24px 16px;
    border-bottom: 1px solid var(--line);
    display: flex;
    align-items: center;
    gap: 12px;
}
.modal-icon {
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
}
.modal-icon.edit {
    background: linear-gradient(135deg, #f59e0b, #ea580c);
}
.modal-title-section {
    flex: 1;
}
.modal-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--ink);
}
.modal-subtitle {
    font-size: 12px;
    color: var(--mid);
    margin-top: 2px;
}
.modal-close {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid var(--line);
    background: transparent;
    cursor: pointer;
    transition: var(--trans);
}
.modal-close:hover {
    border-color: var(--accent);
    color: var(--accent);
}
.modal-body {
    padding: 24px;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--ink);
}
.form-group label i {
    margin-right: 6px;
    color: var(--accent);
}
.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid var(--line);
    border-radius: 10px;
    font-family: var(--font-body);
    font-size: 14px;
    transition: var(--trans);
}
.form-control:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}
.slug-preview {
    margin-top: 8px;
    padding: 8px 12px;
    background: var(--surface);
    border-radius: 8px;
    font-family: monospace;
    font-size: 12px;
    color: var(--mid);
}
.modal-footer {
    padding: 16px 24px 24px;
    border-top: 1px solid var(--line);
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}
.btn-modal-cancel {
    padding: 8px 20px;
    border: 1.5px solid var(--line);
    background: transparent;
    border-radius: 40px;
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: var(--trans);
}
.btn-modal-cancel:hover {
    border-color: var(--accent);
    color: var(--accent);
}
.btn-modal-submit {
    padding: 8px 24px;
    background: var(--ink);
    color: white;
    border: none;
    border-radius: 40px;
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--trans);
}
.btn-modal-submit:hover {
    background: var(--accent);
    transform: translateY(-2px);
}

/* Delete Modal */
.delete-modal .modal-icon {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}
.delete-warning {
    text-align: center;
    margin-bottom: 20px;
}
.delete-warning i {
    font-size: 48px;
    color: #ef4444;
    margin-bottom: 12px;
}
.delete-warning h3 {
    font-size: 18px;
    margin-bottom: 8px;
}
.delete-warning p {
    color: var(--mid);
    font-size: 14px;
}

/* Flash Messages */
.flash-wrap {
    margin-bottom: 24px;
}
.flash-success, .flash-error {
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}
.flash-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.flash-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

/* Footer */
.site-footer {
    border-top: 1px solid var(--line);
    padding: 24px;
    text-align: center;
    font-size: 13px;
    color: var(--muted);
    margin-top: 60px;
}
.site-footer a { color: var(--accent); }

/* Responsive */
@media (max-width: 768px) {
    .navbar { padding: 0 16px; gap: 12px; }
    .brand { font-size: 18px; }
    .nav-links { display: none; }
    
    .stats-grid { grid-template-columns: 1fr; gap: 12px; }
    .category-item { flex-wrap: wrap; }
    .category-actions { width: 100%; justify-content: flex-end; }
    .search-box { max-width: 100%; }
}
</style>
</head>
<body>

<!-- ══ NAVBAR (HOMEPAGE STYLE) ══════════════════════════ -->
<nav class="navbar">
    <a href="<?= e(base_url('/')) ?>" class="brand">
        The Journal<span class="brand-dot"></span>
    </a>
    
    <div class="nav-links">
        <a href="<?= e(base_url('/')) ?>">Home</a>
        <a href="<?= e(base_url('dashboard')) ?>">Dashboard</a>
        <a href="<?= e(base_url('posts')) ?>">Posts</a>
        <a href="<?= e(base_url('categories')) ?>" class="active">Categories</a>
    </div>
    
    <div class="nav-auth">
        <?php if ($isLoggedIn): ?>
            <div class="avatar-pill">
                <div class="avatar-circle">
                    <?= strtoupper(mb_substr($user['username'] ?? 'U', 0, 1)) ?>
                </div>
                <span><?= e($user['username'] ?? 'User') ?></span>
            </div>
            <?php if ($isAdmin): ?>
                <a href="<?= e(base_url('admin')) ?>" class="btn-nav">
                    <i class="fas fa-gavel"></i> Admin
                </a>
            <?php endif; ?>
            <a href="<?= e(base_url('logout')) ?>" class="btn-nav">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        <?php else: ?>
            <a href="<?= e(base_url('login')) ?>" class="btn-nav">
                <i class="fas fa-key"></i> Login
            </a>
            <a href="<?= e(base_url('register')) ?>" class="btn-nav primary">
                <i class="fas fa-user-plus"></i> Sign Up
            </a>
        <?php endif; ?>
    </div>
</nav>

<!-- ══ MAIN CONTENT ════════════════════════════════════ -->
<div class="page-wrap">

    <!-- Flash Messages -->
    <?php $ok = flash('success'); $err = flash('error'); ?>
    <?php if ($ok || $err): ?>
        <div class="flash-wrap">
            <?php if ($ok): ?>
                <div class="flash-success"><i class="fas fa-circle-check"></i> <?= e($ok) ?></div>
            <?php endif; ?>
            <?php if ($err): ?>
                <div class="flash-error"><i class="fas fa-triangle-exclamation"></i> <?= e($err) ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-eyebrow">
            <i class="fas fa-tags"></i> Content Organization
        </div>
        <h1 class="page-title">Manage Categories</h1>
        <p class="page-sub">Organize your content into clear, browsable sections that help readers discover your best work.</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-folder-tree"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $totalCategories ?></div>
                <div class="stat-label">Total Categories</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $categoriesWithPosts ?></div>
                <div class="stat-label">Active Categories</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $totalPosts ?></div>
                <div class="stat-label">Posts Assigned</div>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="action-bar">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="cat-search" placeholder="Filter categories..." autocomplete="off">
        </div>
        <button class="btn-create" id="open-create">
            <i class="fas fa-plus"></i> New Category
        </button>
    </div>

    <!-- Categories Panel -->
    <div class="categories-panel">
        <div class="panel-header">
            <div class="panel-title">
                <i class="fas fa-tags"></i> All Categories
            </div>
            <span class="panel-badge"><?= $totalCategories ?> total</span>
        </div>

        <div class="category-list" id="category-list">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $i => $cat): ?>
                    <?php
                        $swatch    = $swatches[$i % count($swatches)];
                        $deleteUrl = base_url('categories/' . $cat['id'] . '/delete');
                        $viewUrl   = base_url('category/' . $cat['slug']);
                        $postCount = (int)($cat['post_count'] ?? 0);
                    ?>
                    <div class="category-item"
                         data-name="<?= e(strtolower($cat['name'])) ?>"
                         data-id="<?= (int)$cat['id'] ?>">
                        
                        <div class="category-swatch" style="background:<?= $swatch ?>;"></div>
                        
                        <div class="category-info">
                            <div class="category-name">
                                <?= e($cat['name']) ?>
                                <code class="category-slug">/<?= e($cat['slug']) ?></code>
                            </div>
                            <div class="category-stats">
                                <span class="stat-badge">
                                    <i class="fas fa-calendar-alt"></i> Created <?= date('M j, Y', strtotime($cat['created_at'] ?? 'now')) ?>
                                </span>
                            </div>
                        </div>
                        
                        <span class="category-post-count">
                            <i class="fas fa-file-alt"></i> <?= $postCount ?> <?= $postCount === 1 ? 'post' : 'posts' ?>
                        </span>
                        
                        <div class="category-actions">
                            <a href="<?= e($viewUrl) ?>" target="_blank" class="icon-btn" title="View on site">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="icon-btn open-edit" title="Edit category"
                                    data-id="<?= (int)$cat['id'] ?>"
                                    data-name="<?= e($cat['name']) ?>"
                                    data-slug="<?= e($cat['slug']) ?>"
                                    data-action="<?= e(base_url('categories/' . $cat['id'] . '/update')) ?>">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button class="icon-btn danger open-delete" title="Delete category"
                                    data-name="<?= e($cat['name']) ?>"
                                    data-action="<?= e($deleteUrl) ?>">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="no-results" id="no-results">
                    <i class="fas fa-search"></i>
                    <p>No categories match your search</p>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p>No categories yet</p>
                    <button class="btn-create" id="open-create-empty">
                        <i class="fas fa-plus"></i> Create your first category
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ══ CREATE/EDIT MODAL ════════════════════════════════ -->
<div class="modal-backdrop" id="form-backdrop">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-icon" id="modal-icon">
                <i class="fas fa-plus"></i>
            </div>
            <div class="modal-title-section">
                <div class="modal-title" id="modal-title">New Category</div>
                <div class="modal-subtitle" id="modal-subtitle">Create a new category to organize posts</div>
            </div>
            <button class="modal-close" id="modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form method="POST" id="cat-form">
            <input type="hidden" name="_method" id="form-method" value="">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="_cat_id" id="form-cat-id" value="">
            
            <div class="modal-body">
                <div class="form-group">
                    <label for="modal-name">
                        <i class="fas fa-tag"></i> Category Name *
                    </label>
                    <input type="text" id="modal-name" name="name" class="form-control" 
                           placeholder="e.g., Technology, Lifestyle, News" required autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label for="modal-slug">
                        <i class="fas fa-link"></i> Slug
                    </label>
                    <input type="text" id="modal-slug" name="slug" class="form-control" 
                           placeholder="auto-generated from name" autocomplete="off">
                    <div class="slug-preview">
                        <i class="fas fa-globe"></i> /category/<span id="modal-slug-display">your-slug</span>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" id="modal-cancel">Cancel</button>
                <button type="submit" class="btn-modal-submit" id="modal-submit">
                    <i class="fas fa-save"></i> <span id="submit-label">Create Category</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══ DELETE CONFIRM MODAL ════════════════════════════════ -->
<div class="modal-backdrop" id="delete-backdrop">
    <div class="modal delete-modal">
        <div class="modal-header">
            <div class="modal-icon">
                <i class="fas fa-trash-alt"></i>
            </div>
            <div class="modal-title-section">
                <div class="modal-title">Delete Category</div>
                <div class="modal-subtitle">This action cannot be undone</div>
            </div>
            <button class="modal-close" id="delete-modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body">
            <div class="delete-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Are you sure?</h3>
                <p>You are about to delete category <strong id="delete-cat-name"></strong>.<br>All posts in this category will need to be reassigned.</p>
            </div>
        </div>
        
        <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" id="delete-cancel">Cancel</button>
            <form method="POST" id="delete-form" style="display: inline;">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn-modal-submit" style="background: #ef4444;">
                    <i class="fas fa-trash-alt"></i> Yes, Delete
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ══ FOOTER ══════════════════════════════════════════ -->
<footer class="site-footer">
    &copy; <?= date('Y') ?> The Journal &mdash; Built with <i class="fas fa-heart" style="color: #e11d48;"></i> by Chanrorn.
</footer>

<script>
// Pass PHP data to JavaScript
const PHP_EDIT = <?= $editJson ?>;
const STORE_URL = <?= json_encode(base_url('categories/store'), JSON_HEX_TAG) ?>;

(function() {
    'use strict';

    // Helper: Generate slug from string
    function toSlug(str) {
        return str.toLowerCase().trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    // Modal management
    function openModal(backdropId) {
        document.getElementById(backdropId).classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(backdropId) {
        document.getElementById(backdropId).classList.remove('open');
        document.body.style.overflow = '';
    }

    // DOM Elements
    const formBackdrop = document.getElementById('form-backdrop');
    const form = document.getElementById('cat-form');
    const nameInput = document.getElementById('modal-name');
    const slugInput = document.getElementById('modal-slug');
    const slugDisplay = document.getElementById('modal-slug-display');
    const methodInput = document.getElementById('form-method');
    const catIdInput = document.getElementById('form-cat-id');
    const modalIcon = document.getElementById('modal-icon');
    const modalTitle = document.getElementById('modal-title');
    const modalSubtitle = document.getElementById('modal-subtitle');
    const submitLabel = document.getElementById('submit-label');

    let userEditedSlug = false;

    // Reset form to create mode
    function resetToCreateMode() {
        form.action = STORE_URL;
        methodInput.value = '';
        catIdInput.value = '';
        nameInput.value = '';
        slugInput.value = '';
        slugDisplay.textContent = 'your-slug';
        userEditedSlug = false;
        
        modalIcon.classList.remove('edit');
        modalIcon.innerHTML = '<i class="fas fa-plus"></i>';
        modalTitle.textContent = 'New Category';
        modalSubtitle.textContent = 'Create a new category to organize posts';
        submitLabel.textContent = 'Create Category';
    }

    // Load edit mode
    function loadEditMode(data) {
        form.action = data.action;
        methodInput.value = 'PUT';
        catIdInput.value = data.id;
        nameInput.value = data.name;
        slugInput.value = data.slug;
        slugDisplay.textContent = data.slug || 'your-slug';
        userEditedSlug = true;
        
        modalIcon.classList.add('edit');
        modalIcon.innerHTML = '<i class="fas fa-pen"></i>';
        modalTitle.textContent = 'Edit Category';
        modalSubtitle.textContent = 'Update category details';
        submitLabel.textContent = 'Save Changes';
    }

    // Open create modal
    function openCreateModal() {
        resetToCreateMode();
        openModal('form-backdrop');
        setTimeout(() => nameInput.focus(), 100);
    }

    document.getElementById('open-create').addEventListener('click', openCreateModal);
    const emptyCreateBtn = document.getElementById('open-create-empty');
    if (emptyCreateBtn) emptyCreateBtn.addEventListener('click', openCreateModal);

    // Edit buttons
    document.querySelectorAll('.open-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            loadEditMode({
                id: btn.dataset.id,
                name: btn.dataset.name,
                slug: btn.dataset.slug,
                action: btn.dataset.action,
            });
            openModal('form-backdrop');
            setTimeout(() => nameInput.focus(), 100);
        });
    });

    // Close form modal
    document.getElementById('modal-close').addEventListener('click', () => closeModal('form-backdrop'));
    document.getElementById('modal-cancel').addEventListener('click', () => closeModal('form-backdrop'));
    formBackdrop.addEventListener('click', (e) => {
        if (e.target === formBackdrop) closeModal('form-backdrop');
    });

    // Submit form
    document.getElementById('modal-submit').addEventListener('click', () => {
        if (!nameInput.value.trim()) {
            nameInput.focus();
            return;
        }
        if (!slugInput.value.trim()) {
            slugInput.focus();
            return;
        }
        form.submit();
    });

    // Auto-generate slug
    nameInput.addEventListener('input', () => {
        if (!userEditedSlug) {
            const slug = toSlug(nameInput.value);
            slugInput.value = slug;
            slugDisplay.textContent = slug || 'your-slug';
        }
    });

    slugInput.addEventListener('input', () => {
        userEditedSlug = true;
        slugDisplay.textContent = slugInput.value || 'your-slug';
    });

    // Delete modal
    const deleteBackdrop = document.getElementById('delete-backdrop');
    const deleteForm = document.getElementById('delete-form');
    const deleteCatNameSpan = document.getElementById('delete-cat-name');

    document.querySelectorAll('.open-delete').forEach(btn => {
        btn.addEventListener('click', () => {
            deleteForm.action = btn.dataset.action;
            deleteCatNameSpan.textContent = btn.dataset.name;
            openModal('delete-backdrop');
        });
    });

    document.getElementById('delete-modal-close').addEventListener('click', () => closeModal('delete-backdrop'));
    document.getElementById('delete-cancel').addEventListener('click', () => closeModal('delete-backdrop'));
    deleteBackdrop.addEventListener('click', (e) => {
        if (e.target === deleteBackdrop) closeModal('delete-backdrop');
    });

    // Live search
    const searchInput = document.getElementById('cat-search');
    const categoryItems = document.querySelectorAll('.category-item');
    const noResultsDiv = document.getElementById('no-results');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            let visibleCount = 0;
            
            categoryItems.forEach(item => {
                const name = item.dataset.name || '';
                const matches = name.includes(query);
                item.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });
            
            if (noResultsDiv) {
                noResultsDiv.style.display = visibleCount === 0 && categoryItems.length > 0 ? 'block' : 'none';
            }
        });
    }

    // Open edit modal if editing from URL
    if (PHP_EDIT) {
        loadEditMode({
            id: PHP_EDIT.id,
            name: PHP_EDIT.name,
            slug: PHP_EDIT.slug,
            action: '<?= base_url('categories/') ?>' + PHP_EDIT.id + '/update',
        });
        openModal('form-backdrop');
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal('form-backdrop');
            closeModal('delete-backdrop');
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            openCreateModal();
        }
    });
})();
</script>

</body>
</html>