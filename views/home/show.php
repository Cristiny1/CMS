<?php
//=============================================================================
// POST SHOW PAGE - WITH HOMEPAGE NAVBAR
//=============================================================================

$isLoggedIn = isset($_SESSION['user']);
$user = $_SESSION['user'] ?? null;
$isAdmin = $isLoggedIn && ($user['role'] === 'admin');

$hasLiked     = $hasLiked     ?? false;
$commentCount = $commentCount ?? 0;
$comments     = $comments     ?? [];

$authorInitial = strtoupper(mb_substr($post['author_name'] ?? '', 0, 1, 'UTF-8'));
$catUrl        = base_url('category/' . rawurlencode($post['category_slug'] ?? ''));
$postUrl       = base_url('post/' . rawurlencode($post['slug'] ?? ''));
$likeUrl       = base_url('post/' . (int)($post['id'] ?? 0) . '/like');
$shareUrl      = base_url('post/' . (int)($post['id'] ?? 0) . '/share');
$csrfToken     = csrf_token();

// Get image URL using the featured-image field stored on the post record
$imageUrl = !empty($post['image']) ? post_image_url($post['image']) : '';
$hasImage = !empty($post['image']) && has_post_image($post['image']);

// Get categories for navbar
$categories = $categories ?? [];

//=============================================================================
// IMPROVED CONTENT RENDERER WITH BETTER ERROR HANDLING
//=============================================================================
function render_post_content($content)
{
    if (empty($content)) {
        return '<div class="empty-content"><i class="fas fa-pen-fade"></i><p>No content available for this post.</p></div>';
    }
    
    // First, decode any HTML entities that might be double-encoded
    $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
    // Handle Markdown images: ![alt](path)
    $content = preg_replace_callback(
        '/!\[([^\]]*)\]\(([^)]+)\)/',
        function ($matches) {
            $alt = htmlspecialchars($matches[1], ENT_QUOTES, 'UTF-8');
            $src = $matches[2];
            
            if (!preg_match('#^https?://#', $src)) {
                $src = post_image_url($src);
            }
            
            return '<figure class="content-figure"><img src="' . $src . '" alt="' . $alt . '" class="content-image" loading="lazy" onerror="this.src=\'' . asset('images/placeholder.jpg') . '\'"><figcaption>' . $alt . '</figcaption></figure>';
        },
        $content
    );
    
    // Handle HTML img tags - fix relative paths
    $content = preg_replace_callback(
        '/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i',
        function ($matches) {
            $originalTag = $matches[0];
            $src = $matches[1];
            
            // Skip if already absolute URL or data URI
            if (preg_match('#^(https?://|data:)#i', $src)) {
                return $originalTag;
            }
            
            // Fix relative path to absolute
            $absoluteSrc = post_image_url($src);
            $newTag = str_replace('src="' . $src . '"', 'src="' . $absoluteSrc . '"', $originalTag);
            $newTag = str_replace("src='" . $src . "'", "src='" . $absoluteSrc . "'", $newTag);
            
            // Add error handling if not present
            if (strpos($newTag, 'onerror=') === false) {
                $newTag = str_replace('<img', '<img onerror="this.src=\'' . asset('images/placeholder.jpg') . '\'"', $newTag);
            }
            
            // Add loading="lazy" if not present
            if (strpos($newTag, 'loading=') === false) {
                $newTag = str_replace('<img', '<img loading="lazy"', $newTag);
            }
            
            return $newTag;
        },
        $content
    );
    
    // Handle code blocks with syntax highlighting (optional)
    $content = preg_replace_callback(
        '/<pre><code>(.*?)<\/code><\/pre>/s',
        function ($matches) {
            $code = htmlspecialchars(trim($matches[1]), ENT_QUOTES, 'UTF-8');
            return '<pre><code class="language-php">' . $code . '</code></pre>';
        },
        $content
    );
    
    // Convert line breaks to <br> for plain text, but don't double-convert
    if (strpos($content, '<p>') === false && strpos($content, '<br') === false) {
        $content = nl2br($content);
    }
    
    // Add table styling
    $content = str_replace('</table>', '<div class="table-wrapper"><table class="content-table">', $content);
    $content = str_replace('</table>', '</table></div>', $content);
    
    return $content;
}

//=============================================================================
// IMPROVED COMMENT RENDERER WITH BETTER NESTING AND STYLES
//=============================================================================
$renderComment = function (array $comment, int $level = 0) use (&$renderComment): string {
    if ($level > 5 || empty($comment['id'])) return '';
    
    ob_start();
    $canDelete     = is_logged_in() && (is_admin() || (int)(auth_user()['id'] ?? 0) === (int)($comment['user_id'] ?? 0));
    $canEdit       = $canDelete || (is_logged_in() && (int)(auth_user()['id'] ?? 0) === (int)($comment['user_id'] ?? 0));
    $replyFormId   = 'rf-' . (int)$comment['id'];
    $editFormId    = 'ef-' . (int)$comment['id'];
    $commentId     = 'c-'  . (int)$comment['id'];
    $avatarInitial = strtoupper(mb_substr($comment['username'] ?? 'A', 0, 1, 'UTF-8'));
    $hasChildren   = !empty($comment['children']) && is_array($comment['children']);
    $isEdited      = !empty($comment['edited_at']) && $comment['edited_at'] != $comment['created_at'];
    $timeAgo       = time_ago($comment['created_at'] ?? '');
    ?>
    <div class="cm-thread<?= $level > 0 ? ' cm-child' : '' ?>" id="<?= e($commentId) ?>" data-level="<?= $level ?>">
        <div class="cm-card">
            <div class="cm-av">
                <?php if (!empty($comment['avatar'])): ?>
                    <img src="<?= e(uploads_url($comment['avatar'])) ?>" alt="<?= e($comment['username'] ?? 'User') ?>" class="cm-av-img">
                <?php else: ?>
                    <?= e($avatarInitial) ?>
                <?php endif; ?>
            </div>
            <div class="cm-main">
                <div class="cm-bubble">
                    <div class="cm-head">
                        <span class="cm-name">
                            <?= e($comment['username'] ?? 'Deleted User') ?>
                            <?php if (!empty($comment['is_author'])): ?>
                                <span class="cm-author-badge"><i class="fas fa-pen"></i> Author</span>
                            <?php endif; ?>
                        </span>
                        <span class="cm-time" title="<?= e(format_datetime($comment['created_at'] ?? '')) ?>">
                            <i class="far fa-clock"></i> <?= e($timeAgo) ?>
                            <?php if ($isEdited): ?>
                                <span class="cm-edited">(edited)</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="cm-text" id="comment-text-<?= (int)$comment['id'] ?>">
                        <?= nl2br(e($comment['body'] ?? '')) ?>
                    </div>
                    <?php if ($canEdit): ?>
                        <div class="cm-edit-form" id="<?= e($editFormId) ?>" style="display: none;">
                            <textarea class="cm-edit-textarea" rows="3"><?= e($comment['body'] ?? '') ?></textarea>
                            <div class="cm-edit-actions">
                                <button class="cm-save-edit" data-comment-id="<?= (int)$comment['id'] ?>">Save</button>
                                <button class="cm-cancel-edit" data-edit-id="<?= e($editFormId) ?>">Cancel</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="cm-tools">
                    <?php if (is_logged_in()): ?>
                        <button class="cm-tool" type="button" data-reply-toggle="<?= e($replyFormId) ?>">
                            <i class="fas fa-reply"></i> Reply
                        </button>
                    <?php endif; ?>
                    <?php if ($canEdit): ?>
                        <button class="cm-tool" type="button" data-edit-toggle="<?= e($editFormId) ?>" data-comment-id="<?= (int)$comment['id'] ?>" data-text-id="comment-text-<?= (int)$comment['id'] ?>">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    <?php endif; ?>
                    <?php if ($canDelete): ?>
                        <form method="POST" action="<?= e(base_url('comments/' . (int)$comment['id'] . '/delete')) ?>"
                              class="cm-delete-form" data-confirm="Delete this comment permanently?">
                            <?= csrf_field() ?>
                            <button class="cm-tool cm-tool--danger" type="submit">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
                <?php if (is_logged_in()): ?>
                    <form method="POST" action="<?= e(base_url('comments/store')) ?>"
                          class="reply-form" id="<?= e($replyFormId) ?>" hidden>
                        <?= csrf_field() ?>
                        <input type="hidden" name="post_id"   value="<?= (int)($comment['post_id'] ?? 0) ?>">
                        <input type="hidden" name="parent_id" value="<?= (int)$comment['id'] ?>">
                        <textarea name="body" class="reply-input" rows="2"
                                  placeholder="Write a reply…" maxlength="5000" required></textarea>
                        <div class="reply-actions">
                            <button class="reply-submit" type="submit">Post Reply</button>
                            <button class="reply-cancel" type="button"
                                    data-reply-cancel="<?= e($replyFormId) ?>">Cancel</button>
                        </div>
                    </form>
                <?php endif; ?>
                <?php if ($hasChildren): ?>
                    <div class="cm-children">
                        <?php foreach ($comment['children'] as $child): ?>
                            <?= $renderComment($child, $level + 1) ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
    return (string)ob_get_clean();
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= e(substr(strip_tags($post['content'] ?? ''), 0, 160)) ?>">
<meta name="author" content="<?= e($post['author_name'] ?? '') ?>">
<meta name="csrf-token" content="<?= e($csrfToken) ?>">
<meta property="og:title" content="<?= e($post['title'] ?? 'Untitled') ?>">
<meta property="og:description" content="<?= e(substr(strip_tags($post['content'] ?? ''), 0, 160)) ?>">
<?php if ($hasImage && $imageUrl): ?>
<meta property="og:image" content="<?= e($imageUrl) ?>">
<?php endif; ?>
<meta property="og:url" content="<?= e($postUrl) ?>">
<meta name="twitter:card" content="summary_large_image">
<title><?= e($post['title'] ?? 'Untitled') ?> · The Journal</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ── TOKENS ─────────────────────────────────────────── */
:root {
    --ink:      #0d0d12;
    --ink-2:    #334155;
    --ink-3:    #64748b;
    --mid:      #64748b;
    --muted:    #94a3b8;
    --rule:     #e2e8f0;
    --line:     #e8edf3;
    --surface:  #f8fafd;
    --paper:    #ffffff;
    --white:    #ffffff;
    --cream:    #f8fafc;
    --accent:   #4f46e5;
    --accent-2: #7c3aed;
    --accent-bg:#eef2ff;
    --warm:     #f59e0b;
    --danger:   #dc2626;
    --radius:   14px;
    --font-body: 'DM Sans', sans-serif;
    --font-head: 'Playfair Display', Georgia, serif;
    --serif:    'Playfair Display', Georgia, serif;
    --prose:    'DM Sans', serif;
    --col-w:    860px;
    --nav-h:    62px;
    --shadow-sm: 0 2px 8px rgba(0,0,0,.04);
    --shadow-md: 0 6px 24px rgba(0,0,0,.08);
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

/* ── NAVBAR (SAME AS HOMEPAGE) ───────────────────────── */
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

/* Progress bar */
.progress-bar {
    position: fixed; top: 0; left: 0;
    height: 3px; background: linear-gradient(90deg, var(--accent), var(--accent-2));
    z-index: 1000; width: 0%; transition: width .1s linear;
}

/* Article Header */
.article-header {
    max-width: var(--col-w);
    margin: 0 auto;
    padding: clamp(40px,6vw,72px) clamp(16px,4vw,0px) 0;
    display: flex; flex-direction: column; gap: 20px;
}
.article-cat {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 10.5px; font-weight: 600; letter-spacing: 2px;
    text-transform: uppercase; color: var(--accent);
    align-self: flex-start;
}
.article-cat:hover { opacity: .7; }
.article-title {
    font-family: var(--font-head); 
    font-size: clamp(28px,5vw,52px);
    font-weight: 700; line-height: 1.12; letter-spacing: -.3px;
    color: var(--ink);
}
.article-byline {
    display: flex; align-items: center; gap: 12px;
    padding: 16px 0; border-top: 1px solid var(--rule);
    border-bottom: 1px solid var(--rule);
}
.art-av {
    width: 44px; height: 44px; border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: #fff; font-size: 16px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
}
.art-author { 
    font-size: 15px; 
    font-weight: 600; 
    color: var(--ink); 
    transition: color .2s;
}
.art-author:hover { color: var(--accent); }
.art-meta { 
    font-size: 12.5px; 
    color: var(--ink-3); 
    display: flex; 
    align-items: center; 
    gap: 8px; 
    flex-wrap: wrap; 
}
.art-meta-dot { 
    width: 3px; 
    height: 3px; 
    border-radius: 50%; 
    background: var(--rule); 
}

/* Hero Image */
.hero-image-wrap {
    max-width: 900px; margin: 36px auto 0;
    padding: 0 clamp(16px,4vw,0px);
}
.hero-image {
    width: 100%; border-radius: 16px;
    aspect-ratio: 16/9; object-fit: cover;
    box-shadow: var(--shadow-lg);
}
.hero-image-placeholder {
    width: 100%; aspect-ratio: 16/9; border-radius: 16px;
    background: linear-gradient(135deg, var(--cream), var(--rule));
    display: flex; align-items: center; justify-content: center;
    gap: 8px; color: var(--ink-3);
}

/* Article Body */
.article-body {
    max-width: var(--col-w); margin: 0 auto;
    padding: clamp(28px,4vw,48px) clamp(16px,4vw,0px) 0;
}
.prose {
    font-family: var(--prose); font-size: 18px;
    line-height: 1.85; color: var(--ink-2);
}
.prose p { margin-bottom: 1.5rem; }
.prose p:last-child { margin-bottom: 0; }
.prose img {
    max-width: 100%; height: auto; border-radius: 12px;
    margin: 2rem auto; display: block;
    box-shadow: var(--shadow-md);
}
.prose .content-figure {
    margin: 2rem 0;
    text-align: center;
}
.prose .content-figure figcaption {
    font-size: 13px;
    color: var(--ink-3);
    margin-top: 8px;
}
.prose h1, .prose h2, .prose h3 {
    font-family: var(--font-head); 
    color: var(--ink);
    margin: 2rem 0 1rem;
    font-weight: 700;
}
.prose h1 { font-size: 2rem; }
.prose h2 { font-size: 1.75rem; }
.prose h3 { font-size: 1.5rem; }
.prose blockquote {
    border-left: 3px solid var(--accent);
    padding-left: 1.5rem; font-style: italic;
    margin: 1.5rem 0; color: var(--ink-3);
    background: var(--cream);
    padding: 1rem 1.5rem;
    border-radius: 8px;
}
.prose code {
    background: var(--cream); padding: 0.2rem 0.4rem;
    border-radius: 6px; font-size: 0.9em;
    font-family: 'Courier New', monospace;
}
.prose pre {
    background: #1e293b;
    color: #e2e8f0;
    padding: 1rem;
    border-radius: 8px;
    overflow-x: auto;
    margin: 1.5rem 0;
}
.prose pre code {
    background: transparent;
    color: inherit;
    padding: 0;
}
.table-wrapper {
    overflow-x: auto;
    margin: 1.5rem 0;
}
.prose table {
    width: 100%;
    border-collapse: collapse;
}
.prose th, .prose td {
    border: 1px solid var(--rule);
    padding: 8px 12px;
    text-align: left;
}
.prose th {
    background: var(--cream);
    font-weight: 600;
}

/* Action Bar */
.action-bar {
    max-width: var(--col-w); margin: 36px auto 0;
    padding: 0 clamp(16px,4vw,0px);
    display: flex; gap: 12px; flex-wrap: wrap;
    padding-top: 28px; border-top: 1px solid var(--rule);
}
.act-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 9px 20px; border-radius: 40px;
    font-family: var(--font-body); font-size: 13px; font-weight: 600;
    border: 1.5px solid var(--rule); background: transparent;
    color: var(--ink-2); cursor: pointer; transition: var(--trans);
}
.act-btn:hover { 
    border-color: var(--ink); 
    color: var(--ink); 
    transform: translateY(-2px); 
}
.act-btn.liked { 
    border-color: var(--accent); 
    color: var(--accent); 
    background: var(--accent-bg); 
}
.act-count {
    background: var(--cream); border-radius: 999px;
    padding: 2px 8px; font-size: 11px; font-weight: 600;
}

/* Comments Section */
.comments-section {
    max-width: var(--col-w); margin: 48px auto 80px;
    padding: 0 clamp(16px,4vw,0px);
}
.comments-hd {
    display: flex; align-items: center; justify-content: space-between;
    padding-bottom: 20px; border-bottom: 1px solid var(--rule); margin-bottom: 24px;
}
.comments-hd h2 { font-family: var(--font-head); font-size: 24px; font-weight: 700; }
.cm-count-badge {
    font-size: 11.5px; font-weight: 600; padding: 4px 12px;
    background: var(--cream); border-radius: 999px;
    border: 1px solid var(--rule);
}
.comment-form { margin-bottom: 36px; }
.comment-form textarea {
    width: 100%; padding: 14px 16px;
    border: 1.5px solid var(--rule); border-radius: 12px;
    background: var(--paper); font-family: var(--font-body);
    font-size: 14px; resize: vertical; min-height: 100px;
    outline: none; transition: border-color .2s;
}
.comment-form textarea:focus { border-color: var(--accent); }
.comment-form-foot {
    margin-top: 12px;
    display: flex;
    justify-content: flex-end;
}
.post-comment-btn {
    padding: 9px 24px; background: var(--ink); color: var(--paper);
    border: none; border-radius: 40px; font-family: var(--font-body);
    font-size: 13px; font-weight: 600; cursor: pointer;
    transition: var(--trans);
}
.post-comment-btn:hover { background: var(--accent); transform: translateY(-2px); }
.login-prompt {
    text-align: center; padding: 32px 20px;
    background: var(--cream); border-radius: 16px;
    border: 1px solid var(--rule); margin-bottom: 28px;
}
.login-prompt a { color: var(--accent); font-weight: 600; text-decoration: underline; }

/* Comment Threads */
.cm-thread { margin-bottom: 24px; animation: fadeIn 0.3s ease; }
.cm-child { margin-left: 48px; margin-top: 16px; }
.cm-card { display: flex; gap: 12px; }
.cm-av {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(135deg, var(--cream), var(--rule));
    display: flex; align-items: center; justify-content: center;
    border: 1px solid var(--rule);
    font-weight: 600;
    flex-shrink: 0;
}
.cm-av-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}
.cm-main { flex: 1; }
.cm-bubble {
    background: var(--cream); border-radius: 0 16px 16px 16px;
    padding: 14px 18px; border: 1px solid var(--rule);
}
.cm-head { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; flex-wrap: wrap; }
.cm-name { font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.cm-author-badge {
    font-size: 10px;
    background: var(--accent);
    color: white;
    padding: 2px 8px;
    border-radius: 999px;
    font-weight: 500;
}
.cm-time { font-size: 11px; color: var(--ink-3); margin-left: auto; }
.cm-edited { font-size: 10px; color: var(--ink-3); font-style: italic; }
.cm-text { font-size: 14px; color: var(--ink-2); line-height: 1.65; }
.cm-tools { display: flex; gap: 16px; margin-top: 10px; }
.cm-tool {
    background: none; border: none; font-size: 12px;
    color: var(--ink-3); cursor: pointer; display: flex;
    align-items: center; gap: 5px; transition: color .2s;
    padding: 4px 8px;
    border-radius: 6px;
}
.cm-tool:hover { background: var(--cream); color: var(--ink); }
.cm-tool--danger:hover { color: var(--danger); }
.cm-children { margin-left: 24px; margin-top: 16px; padding-left: 20px; border-left: 2px solid var(--rule); }
.reply-form { margin-top: 16px; }
.reply-input {
    width: 100%; padding: 10px 14px;
    border: 1.5px solid var(--rule); border-radius: 10px;
    background: var(--paper); font-size: 13px;
    outline: none;
    font-family: var(--font-body);
}
.reply-input:focus { border-color: var(--accent); }
.reply-actions {
    margin-top: 10px;
    display: flex;
    gap: 10px;
}
.reply-submit {
    padding: 7px 18px; background: var(--ink); color: var(--paper);
    border: none; border-radius: 40px; font-size: 12px; font-weight: 600;
    cursor: pointer;
}
.reply-cancel {
    padding: 7px 16px; background: transparent; color: var(--ink-3);
    border: 1px solid var(--rule); border-radius: 40px; font-size: 12px;
    cursor: pointer;
}
.cm-edit-form {
    margin-top: 12px;
}
.cm-edit-textarea {
    width: 100%;
    padding: 10px;
    border: 1.5px solid var(--rule);
    border-radius: 8px;
    font-family: var(--font-body);
    font-size: 13px;
    resize: vertical;
}
.cm-edit-actions {
    margin-top: 8px;
    display: flex;
    gap: 8px;
}
.cm-save-edit {
    padding: 6px 14px;
    background: var(--accent);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
}
.cm-cancel-edit {
    padding: 6px 14px;
    background: var(--cream);
    border: 1px solid var(--rule);
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
}
.cm-empty { text-align: center; padding: 60px 24px; color: var(--ink-3); }
.cm-empty i { font-size: 48px; opacity: .25; display: block; margin-bottom: 16px; }

/* Toast */
.toast-notification {
    position: fixed; bottom: 24px; right: 24px;
    background: var(--ink); color: white;
    padding: 12px 24px; border-radius: 48px;
    font-size: 14px; font-weight: 500;
    z-index: 1000; animation: slideIn 0.3s ease;
    box-shadow: var(--shadow-lg);
    display: flex;
    align-items: center;
    gap: 10px;
}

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

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes slideIn {
    from { opacity: 0; transform: translateX(100px); }
    to { opacity: 1; transform: translateX(0); }
}

/* Responsive */
@media (max-width: 720px) {
    .navbar { padding: 0 16px; gap: 12px; }
    .brand { font-size: 18px; }
    .nav-cats { display: none; }
    
    .prose { font-size: 16px; }
    .cm-child { margin-left: 20px; }
    .act-btn { flex: 1; justify-content: center; }
}
</style>
</head>
<body>

<div class="progress-bar" id="progress"></div>

<!-- ══ FLASH MESSAGES ══════════════════════════════════ -->
<?php
$success = flash('success');
$error   = flash('error');
?>
<?php if ($success || $error): ?>
<div class="flash-wrap" style="max-width: 900px; margin: 16px auto 0; padding: 0 24px;">
    <?php if ($success): ?>
        <div class="flash-success" style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 12px 18px; border-radius: 10px; margin-bottom: 8px;">
            <i class="fas fa-circle-check"></i> <?= e($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="flash-error" style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 12px 18px; border-radius: 10px; margin-bottom: 8px;">
            <i class="fas fa-triangle-exclamation"></i> <?= e($error) ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ARTICLE HEADER -->
<header class="article-header">
    <a href="<?= e($catUrl) ?>" class="article-cat">
        <i class="fas fa-folder-open"></i> <?= e($post['category_name'] ?? 'Uncategorized') ?>
    </a>
    <h1 class="article-title"><?= e($post['title'] ?? 'Untitled') ?></h1>
    <div class="article-byline">
        <div class="art-av"><?= e($authorInitial) ?></div>
        <div>
            <a href="<?= e(base_url('user/' . ($post['user_id'] ?? 0))) ?>" class="art-author">
                <?= e($post['author_name'] ?? 'Unknown') ?>
            </a>
            <div class="art-meta">
                <span><i class="far fa-calendar-alt"></i> <?= e(format_datetime($post['created_at'] ?? '')) ?></span>
                <span class="art-meta-dot"></span>
                <span><i class="far fa-clock"></i> <?= (int)reading_time($post['content'] ?? '') ?> min read</span>
                <?php if (!empty($post['likes_count'])): ?>
                    <span class="art-meta-dot"></span>
                    <span><i class="fas fa-heart" style="color:var(--accent);"></i> <?= (int)$post['likes_count'] ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<!-- HERO IMAGE -->
<div class="hero-image-wrap">
    <?php if ($hasImage && $imageUrl): ?>
        <img class="hero-image"
             src="<?= e($imageUrl) ?>"
             alt="<?= e($post['title'] ?? '') ?>"
             loading="eager"
             onerror="this.onerror=null; this.src='<?= e(asset('images/placeholder.jpg')) ?>';">
    <?php else: ?>
        <div class="hero-image-placeholder">
            <i class="fas fa-image fa-2x"></i>
            <span>No featured image</span>
        </div>
    <?php endif; ?>
</div>

<!-- ARTICLE BODY -->
<div class="article-body">
    <div class="prose" id="article-content">
        <?= render_post_content($post['content'] ?? '') ?>
    </div>
</div>

<!-- ACTION BAR -->
<div class="action-bar">
    <button class="act-btn<?= ($hasLiked ?? false) ? ' liked' : '' ?>"
            id="like-button"
            data-action="<?= e($likeUrl) ?>">
        <i class="fas fa-heart"></i>
        <span class="action-text"><?= ($hasLiked ?? false) ? 'Liked' : 'Like' ?></span>
        <span class="act-count" id="like-count"><?= (int)($post['likes_count'] ?? 0) ?></span>
    </button>
    <button class="act-btn" id="focus-comment">
        <i class="fas fa-comment-dots"></i> Comment
    </button>
    <button class="act-btn" id="share-button" data-action="<?= e($shareUrl) ?>" data-post-url="<?= e($postUrl) ?>">
        <i class="fas fa-share-alt"></i> Share
    </button>
    <button class="act-btn" id="copy-link-button" data-url="<?= e($postUrl) ?>">
        <i class="fas fa-link"></i> Copy Link
    </button>
</div>

<!-- COMMENTS SECTION -->
<section class="comments-section" id="comments-section">
    <div class="comments-hd">
        <h2><i class="fas fa-comments"></i> Discussion</h2>
        <span class="cm-count-badge" id="comment-count-badge"><?= (int)($commentCount ?? 0) ?> comments</span>
    </div>

    <?php if (is_logged_in()): ?>
        <form method="POST" action="<?= e(base_url('comments/store')) ?>" class="comment-form" id="main-comment-form">
            <?= csrf_field() ?>
            <input type="hidden" name="post_id" value="<?= (int)($post['id'] ?? 0) ?>">
            <input type="hidden" name="parent_id" value="0">
            <textarea id="comment-body" name="body" placeholder="What are your thoughts?…" maxlength="5000" required></textarea>
            <div class="comment-form-foot">
                <button class="post-comment-btn" type="submit">
                    <i class="fas fa-paper-plane"></i> Post Comment
                </button>
            </div>
        </form>
    <?php else: ?>
        <div class="login-prompt">
            <i class="fas fa-lock fa-2x" style="display: block; margin-bottom: 12px; opacity: 0.5;"></i>
            <a href="<?= e(base_url('login')) ?>">Sign in</a> to join the conversation
        </div>
    <?php endif; ?>

    <div id="comments-container">
        <?php if (!empty($comments)): ?>
            <?php foreach ($comments as $comment): ?>
                <?= $renderComment($comment) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="cm-empty">
                <i class="fas fa-comments"></i>
                <p>No comments yet. Start the conversation!</p>
                <small style="margin-top: 8px; display: block;">Be the first to share your thoughts</small>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ══ FOOTER ══════════════════════════════════════════ -->
<footer class="site-footer">
    &copy; <?= date('Y') ?> The Journal &mdash; Built with <i class="fas fa-heart" style="color: #e11d48;"></i> by Chanrorn.
</footer>

<script>
window.CMS_CSRF_TOKEN = <?= json_encode($csrfToken) ?>;

document.addEventListener('DOMContentLoaded', () => {
    // Reading progress bar
    const prog = document.getElementById('progress');
    if (prog) {
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = (scrollTop / docHeight) * 100;
            prog.style.width = Math.min(100, Math.max(0, progress)) + '%';
        }, { passive: true });
    }

    // Delete confirmation
    document.querySelectorAll('.cm-delete-form').forEach(form => {
        form.addEventListener('submit', e => {
            if (!confirm(form.dataset.confirm || 'Delete this comment permanently?')) {
                e.preventDefault();
            }
        });
    });

    // Reply toggles
    document.querySelectorAll('[data-reply-toggle]').forEach(btn => {
        btn.addEventListener('click', () => {
            const form = document.getElementById(btn.dataset.replyToggle);
            if (!form) return;
            document.querySelectorAll('.reply-form').forEach(f => f.hidden = true);
            form.hidden = false;
            form.querySelector('textarea')?.focus();
        });
    });

    // Reply cancel
    document.querySelectorAll('[data-reply-cancel]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById(btn.dataset.replyCancel).hidden = true;
        });
    });

    // Edit toggles
    document.querySelectorAll('[data-edit-toggle]').forEach(btn => {
        btn.addEventListener('click', () => {
            const editForm = document.getElementById(btn.dataset.editToggle);
            const textDiv = document.getElementById(btn.dataset.textId);
            if (!editForm || !textDiv) return;
            
            // Hide all edit forms first
            document.querySelectorAll('.cm-edit-form').forEach(f => f.style.display = 'none');
            
            // Show this edit form and hide the text div
            editForm.style.display = 'block';
            textDiv.style.display = 'none';
        });
    });
    
    // Cancel edit
    document.querySelectorAll('.cm-cancel-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            const editForm = btn.closest('.cm-edit-form');
            if (editForm) {
                editForm.style.display = 'none';
                const textDivId = editForm.id.replace('ef-', 'comment-text-');
                const textDiv = document.getElementById(textDivId);
                if (textDiv) textDiv.style.display = 'block';
            }
        });
    });
    
    // Save edit via AJAX
    document.querySelectorAll('.cm-save-edit').forEach(btn => {
        btn.addEventListener('click', async () => {
            const commentId = btn.dataset.commentId;
            const editForm = btn.closest('.cm-edit-form');
            const textarea = editForm.querySelector('.cm-edit-textarea');
            const newBody = textarea.value.trim();
            
            if (!newBody) {
                showToast('Comment cannot be empty', 'error');
                return;
            }
            
            try {
                const response = await fetch(`<?= e(base_url('comments/')) ?>${commentId}/update`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `_token=${encodeURIComponent(window.CMS_CSRF_TOKEN)}&body=${encodeURIComponent(newBody)}`
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    const textDiv = document.getElementById(`comment-text-${commentId}`);
                    if (textDiv) {
                        textDiv.innerHTML = newBody.replace(/\n/g, '<br>');
                        textDiv.style.display = 'block';
                    }
                    editForm.style.display = 'none';
                    showToast('Comment updated successfully');
                } else {
                    showToast(data.message || 'Failed to update comment', 'error');
                }
            } catch (error) {
                console.error('Edit error:', error);
                showToast('An error occurred', 'error');
            }
        });
    });

    // Focus comment form
    document.getElementById('focus-comment')?.addEventListener('click', () => {
        const ta = document.getElementById('comment-body');
        if (ta) {
            ta.scrollIntoView({ behavior: 'smooth', block: 'center' });
            ta.focus();
        }
    });

    // Like button
    const likeBtn = document.getElementById('like-button');
    if (likeBtn) {
        likeBtn.addEventListener('click', async () => {
            if (likeBtn.dataset.busy) return;
            likeBtn.dataset.busy = '1';
            try {
                const res = await fetch(likeBtn.dataset.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: '_token=' + encodeURIComponent(window.CMS_CSRF_TOKEN)
                });
                if (!res.ok) {
                    const data = await res.json();
                    if (data.login_url) window.location.href = data.login_url;
                    return;
                }
                const data = await res.json();
                likeBtn.classList.toggle('liked', !!data.liked);
                const textSpan = likeBtn.querySelector('.action-text');
                if (textSpan) textSpan.textContent = data.liked ? 'Liked' : 'Like';
                const countSpan = document.getElementById('like-count');
                if (countSpan) countSpan.textContent = data.likes_count ?? 0;
            } catch (error) {
                console.error('Like error:', error);
            } finally {
                delete likeBtn.dataset.busy;
            }
        });
    }

    // Share button
    const shareBtn = document.getElementById('share-button');
    if (shareBtn) {
        shareBtn.addEventListener('click', async () => {
            const url = shareBtn.dataset.postUrl;
            let shared = false;
            
            if (navigator.share) {
                try {
                    await navigator.share({ title: document.title, url });
                    shared = true;
                } catch (e) {}
            }
            
            if (!shared && navigator.clipboard) {
                try {
                    await navigator.clipboard.writeText(url);
                    showToast('Link copied to clipboard!');
                    shared = true;
                } catch (e) {}
            }
            
            if (!shared) {
                prompt('Copy this link:', url);
                shared = true;
            }
            
            if (!shared) return;
            
            shareBtn.dataset.busy = '1';
            try {
                await fetch(shareBtn.dataset.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: '_token=' + encodeURIComponent(window.CMS_CSRF_TOKEN)
                });
            } catch (error) {
                console.error('Share error:', error);
            } finally {
                delete shareBtn.dataset.busy;
            }
        });
    }
    
    // Copy link button
    const copyLinkBtn = document.getElementById('copy-link-button');
    if (copyLinkBtn) {
        copyLinkBtn.addEventListener('click', async () => {
            const url = copyLinkBtn.dataset.url;
            if (navigator.clipboard) {
                try {
                    await navigator.clipboard.writeText(url);
                    showToast('Link copied to clipboard!');
                } catch (e) {
                    prompt('Copy this link:', url);
                }
            } else {
                prompt('Copy this link:', url);
            }
        });
    }
    
    // Smooth scroll to comments after posting
    const commentForm = document.getElementById('main-comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', (e) => {
            const submitBtn = commentForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Posting...';
                submitBtn.disabled = true;
            }
        });
    }

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        toast.innerHTML = `<i class="fas ${icon}"></i> ${message}`;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
});
</script>
</body>
</html>