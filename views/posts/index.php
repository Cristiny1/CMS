<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap');

    :root {
        --ink:       #1a1a1a;
        --ink-soft:  #5a5a5a;
        --ink-muted: #9a9a9a;
        --paper:     #faf9f7;
        --surface:   #ffffff;
        --rule:      #e8e4df;
        --accent:    #c0392b;
        --accent-dim:#f5e9e8;
        --radius:    6px;
        --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: var(--paper);
    }

    /* ── Page header enhancements ── */
    .posts-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.5rem;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid var(--rule);
        flex-wrap: wrap;
    }
    
    .posts-header__left {
        flex: 1;
    }
    
    .posts-header__eyebrow {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .6875rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: .5rem;
    }
    
    .posts-header__eyebrow i {
        font-size: 0.75rem;
    }
    
    .posts-header__title {
        font-family: 'Lora', Georgia, serif;
        font-size: 2rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.2;
        margin-bottom: .5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .posts-header__title i {
        font-size: 1.75rem;
        color: var(--accent);
        opacity: 0.8;
    }
    
    .posts-header__desc {
        font-family: 'DM Sans', sans-serif;
        font-size: .875rem;
        color: var(--ink-muted);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .posts-header__desc i {
        font-size: 0.75rem;
    }

    /* ── Stats Cards ── */
    .posts-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--rule);
        border-radius: var(--radius);
        padding: 1rem;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--ink-muted);
    }
    
    .stat-card__icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--accent-dim) 0%, rgba(192,57,43,0.1) 100%);
        border-radius: 10px;
        color: var(--accent);
    }
    
    .stat-card__icon i {
        font-size: 1.25rem;
    }
    
    .stat-card__content {
        flex: 1;
    }
    
    .stat-card__label {
        font-family: 'DM Sans', sans-serif;
        font-size: .6875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--ink-muted);
        margin-bottom: 0.25rem;
    }
    
    .stat-card__value {
        font-family: 'Lora', Georgia, serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1;
    }

    /* ── Buttons ── */
    .posts-btn {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .8125rem;
        font-weight: 600;
        padding: .625rem 1.25rem;
        border-radius: var(--radius);
        border: 1.5px solid transparent;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
        white-space: nowrap;
    }
    
    .posts-btn i {
        font-size: 0.875rem;
    }
    
    .posts-btn--primary {
        background: var(--ink);
        color: #fff;
        border-color: var(--ink);
    }
    
    .posts-btn--primary:hover {
        background: #333;
        border-color: #333;
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }
    
    .posts-btn--sm {
        padding: .4rem .875rem;
        font-size: .75rem;
    }
    
    .posts-btn--sm i {
        font-size: 0.6875rem;
    }
    
    .posts-btn--outline {
        background: transparent;
        color: var(--ink-soft);
        border-color: var(--rule);
    }
    
    .posts-btn--outline:hover {
        border-color: var(--ink-soft);
        color: var(--ink);
        background: var(--paper);
    }
    
    .posts-btn--danger {
        background: transparent;
        color: var(--accent);
        border-color: var(--accent-dim);
    }
    
    .posts-btn--danger:hover {
        background: var(--accent-dim);
        border-color: var(--accent);
        color: var(--accent);
    }
    
    .posts-btn--success {
        background: transparent;
        color: #27ae60;
        border-color: #d5f4e6;
    }
    
    .posts-btn--success:hover {
        background: #d5f4e6;
        border-color: #27ae60;
    }

    /* ── Search bar enhancements ── */
    .posts-search {
        display: flex;
        gap: .75rem;
        margin-bottom: 1.75rem;
    }
    
    .posts-search__input-wrap {
        position: relative;
        flex: 1;
    }
    
    .posts-search__icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ink-muted);
        font-size: 0.875rem;
        pointer-events: none;
    }
    
    .posts-search__input {
        width: 100%;
        padding: .75rem 1rem .75rem 2.5rem;
        border: 1.5px solid var(--rule);
        border-radius: var(--radius);
        font-family: 'DM Sans', sans-serif;
        font-size: .875rem;
        color: var(--ink);
        background: var(--surface);
        transition: all .2s;
    }
    
    .posts-search__input::placeholder { 
        color: var(--ink-muted); 
    }
    
    .posts-search__input:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(192,57,43,.08);
    }
    
    .posts-search__clear {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ink-muted);
        cursor: pointer;
        font-size: 0.75rem;
        transition: color 0.2s;
    }
    
    .posts-search__clear:hover {
        color: var(--accent);
    }

    /* ── Panel ── */
    .posts-panel {
        background: var(--surface);
        border: 1px solid var(--rule);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    /* ── Table enhancements ── */
    .posts-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'DM Sans', sans-serif;
    }
    
    .posts-table thead tr {
        border-bottom: 1.5px solid var(--rule);
        background: var(--paper);
    }
    
    .posts-table th {
        padding: 1rem 1.25rem;
        font-size: .6875rem;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        color: var(--ink-muted);
        text-align: left;
    }
    
    .posts-table th i {
        margin-right: 0.375rem;
        font-size: 0.6875rem;
    }
    
    .posts-table th:last-child { 
        text-align: right; 
    }

    .posts-table tbody tr {
        border-bottom: 1px solid var(--rule);
        transition: all .15s;
    }
    
    .posts-table tbody tr:last-child { 
        border-bottom: none; 
    }
    
    .posts-table tbody tr:hover { 
        background: var(--paper);
    }

    .posts-table td {
        padding: 1rem 1.25rem;
        font-size: .875rem;
        color: var(--ink-soft);
        vertical-align: middle;
    }

    .posts-table__title {
        font-weight: 600;
        color: var(--ink);
        font-size: .875rem;
        line-height: 1.4;
        margin-bottom: .25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .posts-table__title i {
        font-size: 0.75rem;
        color: var(--accent);
        opacity: 0.7;
    }
    
    .posts-table__slug {
        font-size: .7rem;
        color: var(--ink-muted);
        font-family: 'Courier New', monospace;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .posts-table__slug i {
        font-size: 0.6rem;
    }

    .posts-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        font-size: .6875rem;
        font-weight: 600;
        padding: .25rem .75rem;
        border-radius: 20px;
        background: var(--paper);
        border: 1px solid var(--rule);
        color: var(--ink-soft);
        white-space: nowrap;
    }
    
    .posts-badge i {
        font-size: 0.625rem;
    }

    .posts-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: .5rem;
    }
    
    .posts-actions form { 
        margin: 0; 
    }

    /* ── Empty state enhancements ── */
    .posts-empty {
        padding: 4rem 1.5rem;
        text-align: center;
        font-family: 'DM Sans', sans-serif;
    }
    
    .posts-empty__icon {
        color: var(--rule);
        margin-bottom: 1.5rem;
    }
    
    .posts-empty__icon i {
        font-size: 3rem;
        opacity: 0.5;
    }
    
    .posts-empty__title {
        font-family: 'Lora', Georgia, serif;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: .5rem;
    }
    
    .posts-empty__desc {
        font-size: .875rem;
        color: var(--ink-muted);
    }
    
    .posts-empty__desc a {
        color: var(--accent);
        text-decoration: none;
        font-weight: 600;
    }
    
    .posts-empty__desc a:hover {
        text-decoration: underline;
    }

    /* ── Pagination wrapper ── */
    .posts-pagination {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--rule);
        background: var(--paper);
    }

    /* ── Toolbar filters ── */
    .posts-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .posts-filters {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .filter-btn {
        padding: 0.375rem 1rem;
        font-size: 0.75rem;
        font-weight: 500;
        border: 1px solid var(--rule);
        background: var(--surface);
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }
    
    .filter-btn i {
        font-size: 0.6875rem;
    }
    
    .filter-btn:hover {
        border-color: var(--ink-muted);
        background: var(--paper);
    }
    
    .filter-btn.active {
        background: var(--ink);
        color: white;
        border-color: var(--ink);
    }
    
    .filter-btn.active i {
        color: white;
    }

    /* ── Responsive enhancements ── */
    @media (max-width: 768px) {
        .posts-stats {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .posts-table thead { 
            display: none; 
        }
        
        .posts-table tbody tr { 
            display: block; 
            padding: 0.75rem 0;
            margin-bottom: 0.5rem;
            border: 1px solid var(--rule);
            border-radius: var(--radius);
        }
        
        .posts-table td {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0.5rem 1rem;
            border: none;
        }
        
        .posts-table td::before {
            content: attr(data-label);
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--ink-muted);
            flex-shrink: 0;
            margin-right: 1rem;
            min-width: 80px;
        }
        
        .posts-actions { 
            justify-content: flex-start;
            flex-wrap: wrap;
        }
        
        .posts-toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        
        .posts-filters {
            justify-content: center;
        }
        
        .posts-header__title {
            font-size: 1.5rem;
        }
    }
    
    @media (max-width: 480px) {
        .posts-stats {
            grid-template-columns: 1fr;
        }
        
        .posts-search {
            flex-direction: column;
        }
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/navbar.css') ?>">
<link rel="stylesheet" href="<?= asset('css/posts.css') ?>">


<div class="container">
    <!-- ── Enhanced Header with Icons ── -->
    <div class="posts-header">
        <div class="posts-header__left">
            <div class="posts-header__eyebrow">
                <i class="fas fa-newspaper"></i>
                <span>Content Management</span>
            </div>
            <div class="posts-header__title">
                <i class="fas fa-newspaper"></i>
                <span>Posts</span>
            </div>
            <div class="posts-header__desc">
                <i class="fas fa-chart-line"></i>
                <span><?= is_admin() ? 'Manage every post in the CMS with ease.' : 'Write, edit, and manage your own content.' ?></span>
            </div>
        </div>
        <a class="posts-btn posts-btn--primary" href="<?= e(base_url('posts/create')) ?>">
            <i class="fas fa-plus-circle"></i>
            <span>Create New Post</span>
        </a>
    </div>

    <!-- ── Statistics Cards ── -->
    <?php
    // Prefer server-provided totals (full dataset); fall back to current page counts
    $totalPosts     = $totalPostsCount     ?? count($posts ?? []);
    $publishedPosts = $publishedPostsCount ?? count(array_filter($posts ?? [], fn($p) => ($p['status'] ?? 'published') === 'published'));
    $draftPosts     = $draftPostsCount     ?? count(array_filter($posts ?? [], fn($p) => ($p['status'] ?? '') === 'draft'));
    ?>
    <div class="posts-stats">
        <div class="stat-card">
            <div class="stat-card__icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-card__content">
                <div class="stat-card__label">Total Posts</div>
                <div class="stat-card__value"><?= $totalPosts ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card__icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-card__content">
                <div class="stat-card__label">Published</div>
                <div class="stat-card__value"><?= $publishedPosts ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card__icon">
                <i class="fas fa-pen-fancy"></i>
            </div>
            <div class="stat-card__content">
                <div class="stat-card__label">Drafts</div>
                <div class="stat-card__value"><?= $draftPosts ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card__icon">
                <i class="fas fa-eye"></i>
            </div>
            <div class="stat-card__content">
                <div class="stat-card__label">Total Views</div>
                <div class="stat-card__value"><?= number_format($totalViews ?? 0) ?></div>
            </div>
        </div>
    </div>

    <!-- ── Enhanced Search with Clear Button ── -->
    <form class="posts-search" method="GET" action="<?= e(base_url('posts')) ?>" id="search-form">
        <div class="posts-search__input-wrap">
            <i class="fas fa-search posts-search__icon"></i>
            <input type="text"
                   name="q"
                   id="search-input"
                   class="posts-search__input"
                   value="<?= e($search ?? '') ?>"
                   placeholder="Search by title, content, or author…"
                   autocomplete="off">
            <?php if (!empty($search)): ?>
                <i class="fas fa-times-circle posts-search__clear" onclick="clearSearch()"></i>
            <?php endif; ?>
        </div>
        <button class="posts-btn posts-btn--outline" type="submit">
            <i class="fas fa-search"></i>
            <span>Search</span>
        </button>
        <?php if (!empty($search)): ?>
            <a href="<?= e(base_url('posts')) ?>" class="posts-btn posts-btn--outline">
                <i class="fas fa-redo-alt"></i>
                <span>Reset</span>
            </a>
        <?php endif; ?>
    </form>

    <!-- ── Filter Toolbar ── -->
    <div class="posts-toolbar">
        <div class="posts-filters">
            <button class="filter-btn <?= (!isset($_GET['filter']) || $_GET['filter'] === 'all') ? 'active' : '' ?>" data-filter="all">
                <i class="fas fa-layer-group"></i>
                <span>All Posts</span>
            </button>
            <button class="filter-btn <?= ($_GET['filter'] ?? '') === 'published' ? 'active' : '' ?>" data-filter="published">
                <i class="fas fa-check-circle"></i>
                <span>Published</span>
            </button>
            <button class="filter-btn <?= ($_GET['filter'] ?? '') === 'draft' ? 'active' : '' ?>" data-filter="draft">
                <i class="fas fa-pen-fancy"></i>
                <span>Drafts</span>
            </button>
            <?php if (is_admin()): ?>
                <button class="filter-btn <?= ($_GET['filter'] ?? '') === 'pending' ? 'active' : '' ?>" data-filter="pending">
                    <i class="fas fa-clock"></i>
                    <span>Pending Review</span>
                </button>
            <?php endif; ?>
        </div>
        <div class="posts-sort">
            <select class="filter-btn" id="sort-by" style="background: var(--surface);">
                <option value="newest">📅 Newest First</option>
                <option value="oldest">📅 Oldest First</option>
                <option value="title">📝 Title A-Z</option>
                <option value="views">👁️ Most Viewed</option>
            </select>
        </div>
    </div>

    <!-- ── Panel ── -->
    <div class="posts-panel">

        <?php if (!empty($posts)): ?>
            <div style="overflow-x:auto;">
                <table class="posts-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-heading"></i> Title</th>
                            <th><i class="fas fa-folder"></i> Category</th>
                            <th><i class="fas fa-user"></i> Author</th>
                            <th><i class="fas fa-calendar"></i> Created</th>
                            <th><i class="fas fa-chart-simple"></i> Stats</th>
                            <th class="text-end"><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): 
                            $status = $post['status'] ?? 'published';
                            $statusIcon = $status === 'published' ? 'fa-check-circle' : ($status === 'draft' ? 'fa-pen-fancy' : 'fa-clock');
                            $statusColor = $status === 'published' ? '#27ae60' : ($status === 'draft' ? '#f39c12' : '#e74c3c');
                        ?>
                            <tr data-status="<?= $status ?>">
                                <td data-label="Title">
                                    <div class="posts-table__title">
                                        <i class="fas fa-sticky-note"></i>
                                        <span><?= e($post['title']) ?></span>
                                    </div>
                                    <div style="display:flex; align-items:center; gap:0.5rem; margin-top:0.25rem;">
                                        <div class="posts-table__slug">
                                            <i class="fas fa-link"></i>
                                            <span>/<?= e($post['slug']) ?></span>
                                        </div>
                                        <span style="display:inline-flex;align-items:center;gap:0.25rem;font-size:.6rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:<?= $statusColor ?>;background:<?= $statusColor ?>18;padding:.15rem .5rem;border-radius:20px;">
                                            <i class="fas <?= $statusIcon ?>"></i>
                                            <?= ucfirst($status) ?>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Category">
                                    <span class="posts-badge">
                                        <i class="fas fa-tag"></i>
                                        <?= e($post['category_name']) ?>
                                    </span>
                                </td>
                                <td data-label="Author">
                                    <i class="fas fa-user-circle"></i>
                                    <?= e($post['author_name']) ?>
                                </td>
                                <td data-label="Created" style="white-space:nowrap;">
                                    <i class="far fa-calendar-alt"></i>
                                    <?= e(format_datetime($post['created_at'])) ?>
                                </td>
                                <td data-label="Stats">
                                    <div style="display: flex; gap: 0.5rem;">
                                        <span title="Views">
                                            <i class="fas fa-eye"></i> <?= number_format($post['views'] ?? 0) ?>
                                        </span>
                                        <span title="Likes">
                                            <i class="fas fa-heart" style="color: var(--accent);"></i> <?= number_format($post['likes_count'] ?? 0) ?>
                                        </span>
                                        <span title="Comments">
                                            <i class="fas fa-comment"></i> <?= number_format($post['comments_count'] ?? 0) ?>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Actions">
                                    <div class="posts-actions">
                                        <a class="posts-btn posts-btn--sm posts-btn--outline" 
                                           href="<?= e(base_url('post/' . $post['slug'])) ?>"
                                           title="View Post">
                                            <i class="fas fa-eye"></i>
                                            <span>View</span>
                                        </a>
                                        <a class="posts-btn posts-btn--sm posts-btn--outline" 
                                           href="<?= e(base_url('posts/' . $post['id'] . '/edit')) ?>"
                                           title="Edit Post">
                                            <i class="fas fa-pen"></i>
                                            <span>Edit</span>
                                        </a>
                                        <form method="POST" action="<?= e(base_url('posts/' . $post['id'] . '/delete')) ?>" 
                                              onsubmit="return confirmDelete('<?= e(addslashes($post['title'])) ?>')">
                                            <?= csrf_field() ?>
                                            <button class="posts-btn posts-btn--sm posts-btn--danger" 
                                                    type="submit"
                                                    title="Delete Post">
                                                <i class="fas fa-trash-alt"></i>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (isset($pagination) && $pagination): ?>
                <div class="posts-pagination">
                    <?php require dirname(__DIR__) . '/partials/pagination.php'; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="posts-empty">
                <div class="posts-empty__icon">
                    <i class="fas fa-folder-open"></i>
                </div>
                <p class="posts-empty__title">No posts found</p>
                <p class="posts-empty__desc">
                    <?= !empty($search) ? 'No posts match your search criteria. ' : '' ?>
                    <a href="<?= e(base_url('posts/create')) ?>">
                        <i class="fas fa-plus-circle"></i> Create your first post
                    </a>
                </p>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
// Clear search but preserve filter/sort params
function clearSearch() {
    const url = new URL(window.location.href);
    url.searchParams.delete('q');
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

// Enhanced delete confirmation
function confirmDelete(postTitle) {
    return confirm(`Are you sure you want to delete "${postTitle}"?\n\nThis action cannot be undone.`);
}

// Filter functionality
document.querySelectorAll('.filter-btn[data-filter]').forEach(btn => {
    btn.addEventListener('click', function() {
        const filter = this.dataset.filter;
        const url = new URL(window.location.href);
        if (filter === 'all') {
            url.searchParams.delete('filter');
        } else {
            url.searchParams.set('filter', filter);
        }
        url.searchParams.delete('page'); // Reset pagination
        window.location.href = url.toString();
    });
});

// Sort functionality
const sortSelect = document.getElementById('sort-by');
if (sortSelect) {
    sortSelect.addEventListener('change', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', this.value);
        url.searchParams.delete('page');
        window.location.href = url.toString();
    });
    
    // Set current sort value from URL
    const urlParams = new URLSearchParams(window.location.search);
    const currentSort = urlParams.get('sort');
    if (currentSort && sortSelect.querySelector(`option[value="${currentSort}"]`)) {
        sortSelect.value = currentSort;
    }
}

// Auto-hide flash messages after 5 seconds
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        alert.style.transition = 'opacity 0.3s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 300);
    });
}, 5000);

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
    // Ctrl/Cmd + K to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('search-input')?.focus();
    }
    // Ctrl/Cmd + N to create new post
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        window.location.href = '<?= e(base_url('posts/create')) ?>';
    }
});
</script>