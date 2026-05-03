<?php
    $existingImage    = !empty($post['image']) ? uploads_url($post['image']) : '';
    $hasExistingImage = $existingImage !== '';
?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=DM+Sans:wght@400;500;600;700&display=swap');

    :root {
        --ink:       #0f172a;
        --ink-soft:  #475569;
        --ink-muted: #94a3b8;
        --paper:     #f8fafc;
        --surface:   #ffffff;
        --rule:      #e2e8f0;
        --accent:    #6366f1;
        --accent-strong: #4f46e5;
        --accent-dim:#eef2ff;
        --success:   #10b981;
        --warning:   #f59e0b;
        --info:      #06b6d4;
        --radius:    12px;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -1px rgb(0 0 0 / 0.06);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -2px rgb(0 0 0 / 0.05);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .pe-wrap {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 2rem;
        align-items: start;
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
        color: var(--ink);
    }

    /* ── Sidebar Enhancements ── */
    .pe-sidebar {
        position: sticky;
        top: 2rem;
    }

    .pe-sidebar__badge {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .6875rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 1rem;
    }
    
    .pe-sidebar__badge i {
        font-size: 0.75rem;
    }

    .pe-sidebar__title {
        font-family: 'Lora', Georgia, serif;
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1.3;
        color: var(--ink);
        margin-bottom: .75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .pe-sidebar__title i {
        color: var(--accent);
        font-size: 1.5rem;
        opacity: 0.8;
    }

    .pe-sidebar__desc {
        font-family: 'DM Sans', sans-serif;
        font-size: .875rem;
        color: var(--ink-muted);
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .pe-sidebar__preview {
        border-radius: var(--radius);
        overflow: hidden;
        border: 1px solid var(--rule);
        background: var(--rule);
        aspect-ratio: 16/10;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .pe-sidebar__preview:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }
    
    .pe-sidebar__preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .3s ease;
    }
    
    .pe-sidebar__preview:hover img {
        transform: scale(1.05);
    }
    
    .pe-sidebar__preview-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: .75rem;
        color: var(--ink-muted);
        font-family: 'DM Sans', sans-serif;
        font-size: .75rem;
        padding: 2rem;
        text-align: center;
    }
    
    .pe-sidebar__preview-empty i {
        font-size: 2rem;
        opacity: 0.5;
    }

    .pe-sidebar__tips {
        margin-top: 2rem;
        border-top: 1px solid var(--rule);
        padding-top: 1.5rem;
    }
    
    .pe-sidebar__tips-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .6875rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--ink-muted);
        margin-bottom: 1rem;
    }
    
    .pe-sidebar__tips-title i {
        font-size: 0.75rem;
    }
    
    .pe-sidebar__tip {
        display: flex;
        gap: .75rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .75rem;
        color: var(--ink-soft);
        line-height: 1.5;
        margin-bottom: .875rem;
        transition: transform 0.2s;
    }
    
    .pe-sidebar__tip:hover {
        transform: translateX(4px);
    }
    
    .pe-sidebar__tip i {
        color: var(--accent);
        font-size: 0.75rem;
        margin-top: 0.125rem;
    }

    /* ── Form Panel Enhancements ── */
    .pe-panel {
        background: var(--surface);
        border: 1px solid var(--rule);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: var(--shadow-lg);
        transition: box-shadow 0.3s;
    }
    
    .pe-panel:hover {
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
    }

    /* ── Field groups enhancements ── */
    .pe-field {
        margin-bottom: 1.5rem;
    }

    .pe-label {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .8125rem;
        font-weight: 600;
        color: var(--ink);
        letter-spacing: .02em;
        margin-bottom: .5rem;
    }
    
    .pe-label i {
        color: var(--accent);
        font-size: 0.875rem;
    }
    
    .pe-label .req {
        color: var(--accent);
        margin-left: .125rem;
    }

    .pe-hint {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .6875rem;
        color: var(--ink-muted);
        margin-top: .375rem;
    }
    
    .pe-hint i {
        font-size: 0.625rem;
    }

    .pe-input,
    .pe-select,
    .pe-textarea {
        width: 100%;
        padding: .75rem 1rem;
        border: 1.5px solid var(--rule);
        border-radius: var(--radius);
        font-family: 'DM Sans', sans-serif;
        font-size: .9rem;
        color: var(--ink);
        background: var(--surface);
        transition: all 0.2s;
    }
    
    .pe-input::placeholder,
    .pe-textarea::placeholder {
        color: var(--ink-muted);
        font-style: italic;
    }
    
    .pe-input:focus,
    .pe-select:focus,
    .pe-textarea:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        transform: translateY(-1px);
    }
    
    .pe-input--error {
        border-color: var(--accent);
        background: var(--accent-dim);
    }

    .pe-select {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%239a9a9a' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        padding-right: 2.5rem;
        cursor: pointer;
    }

    .pe-textarea {
        resize: vertical;
        line-height: 1.6;
        font-size: .875rem;
    }

    /* Title gets larger treatment */
    .pe-input--title {
        font-family: 'Lora', Georgia, serif;
        font-size: 1.125rem;
        font-weight: 500;
        padding: .875rem 1rem;
    }

    /* ── Row improvements ── */
    .pe-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 1.5rem;
        align-items: start;
        margin-bottom: 1rem;
    }
    
    .pe-row--halves {
        grid-template-columns: 1fr 1fr;
    }

    /* ── Divider with icon ── */
    .pe-divider {
        border: none;
        border-top: 1px solid var(--rule);
        margin: 1.75rem 0;
        position: relative;
    }
    
    .pe-divider::before {
        content: '✦';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: var(--surface);
        padding: 0 1rem;
        color: var(--ink-muted);
        font-size: 0.75rem;
    }

    /* ── Upload zone enhancements ── */
    .pe-upload {
        border: 2px dashed var(--rule);
        border-radius: var(--radius);
        padding: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: .75rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
        background: var(--paper);
    }
    
    .pe-upload:hover {
        border-color: var(--accent);
        background: var(--accent-dim);
        transform: translateY(-2px);
    }
    
    .pe-upload input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    
    .pe-upload__icon {
        font-size: 2rem;
        color: var(--ink-muted);
        transition: all 0.2s;
    }
    
    .pe-upload:hover .pe-upload__icon {
        color: var(--accent);
        transform: scale(1.1);
    }
    
    .pe-upload__main {
        font-family: 'DM Sans', sans-serif;
        font-size: .875rem;
        font-weight: 600;
        color: var(--ink-soft);
    }
    
    .pe-upload__sub {
        font-family: 'DM Sans', sans-serif;
        font-size: .75rem;
        color: var(--ink-muted);
    }

    .pe-image-preview {
        display: none;
        margin-top: 1rem;
        border-radius: var(--radius);
        overflow: hidden;
        border: 1px solid var(--rule);
        position: relative;
        animation: slideUp 0.3s ease-out;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .pe-image-preview img {
        display: block;
        width: 100%;
        max-height: 250px;
        object-fit: cover;
    }
    
    .pe-image-preview__remove {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: rgba(26,26,26,0.85);
        border: none;
        color: #fff;
        border-radius: 6px;
        padding: 0.4rem 0.8rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .6875rem;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        transition: all 0.2s;
        backdrop-filter: blur(4px);
    }
    
    .pe-image-preview__remove:hover {
        background: var(--accent);
        transform: scale(1.05);
    }
    
    .pe-image-preview__remove i {
        font-size: 0.75rem;
    }

    /* Character counter */
    .pe-counter {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        margin-top: 0.5rem;
        font-size: 0.6875rem;
        color: var(--ink-muted);
    }
    
    .pe-counter span {
        font-weight: 600;
    }
    
    .pe-counter.warning {
        color: var(--warning);
    }
    
    .pe-counter.danger {
        color: var(--accent);
    }

    /* ── Actions enhancements ── */
    .pe-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--rule);
        margin-top: 1rem;
    }

    .pe-btn {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-family: 'DM Sans', sans-serif;
        font-size: .875rem;
        font-weight: 600;
        border-radius: var(--radius);
        padding: .7rem 1.5rem;
        border: 1.5px solid transparent;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
        white-space: nowrap;
    }
    
    .pe-btn i {
        font-size: 0.875rem;
    }
    
    .pe-btn--primary {
        background: linear-gradient(135deg, var(--accent), var(--accent-strong));
        color: #fff;
        border-color: var(--accent);
    }
    
    .pe-btn--primary:hover {
        background: linear-gradient(135deg, var(--accent-strong), #4338ca);
        border-color: var(--accent-strong);
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }
    
    .pe-btn--primary:disabled {
        opacity: .55;
        cursor: not-allowed;
        transform: none;
    }
    
    .pe-btn--ghost {
        background: transparent;
        color: var(--ink-soft);
        border-color: var(--rule);
    }
    
    .pe-btn--ghost:hover {
        border-color: var(--accent);
        color: var(--accent-strong);
        background: var(--accent-dim);
        transform: translateY(-1px);
    }
    
    .pe-btn--danger {
        background: transparent;
        color: #e11d48;
        border-color: var(--accent-dim);
    }
    
    .pe-btn--danger:hover {
        background: #fff1f2;
        border-color: #e11d48;
    }

    /* Spinner */
    @keyframes pe-spin { 
        to { transform: rotate(360deg); } 
    }
    
    .pe-spinner {
        width: 14px;
        height: 14px;
        border: 2px solid rgba(255,255,255,.3);
        border-top-color: #fff;
        border-radius: 50%;
        animation: pe-spin .6s linear infinite;
        flex-shrink: 0;
    }

    /* Auto-save indicator */
    .pe-autosave {
        position: fixed;
        bottom: 1rem;
        right: 1rem;
        background: var(--success);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        display: none;
        align-items: center;
        gap: 0.5rem;
        z-index: 1000;
        animation: slideUp 0.3s ease-out;
        box-shadow: var(--shadow-md);
    }
    
    .pe-autosave i {
        font-size: 0.875rem;
    }

    /* ── Responsive ── */
    @media (max-width: 1024px) {
        .pe-wrap {
            padding: 1.5rem;
            gap: 1.5rem;
        }
    }
    
    @media (max-width: 900px) {
        .pe-wrap {
            grid-template-columns: 1fr;
        }
        .pe-sidebar {
            position: static;
        }
    }
    
    @media (max-width: 640px) {
        .pe-wrap {
            padding: 1rem;
        }
        .pe-panel { 
            padding: 1.25rem; 
        }
        .pe-row { 
            grid-template-columns: 1fr; 
        }
        .pe-actions { 
            flex-direction: column; 
            align-items: stretch; 
        }
        .pe-btn { 
            justify-content: center; 
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="pe-wrap">

    <!-- ── Enhanced Sidebar with Icons ── -->
    <aside class="pe-sidebar">
        <div class="pe-sidebar__badge">
            <i class="fas fa-edit"></i>
            <span>Content Editor</span>
        </div>
        <h2 class="pe-sidebar__title">
            <i class="fas fa-feather-alt"></i>
            <?= e($buttonText) ?>
        </h2>
        <p class="pe-sidebar__desc">
            <i class="fas fa-quote-left" style="margin-right: 0.25rem; opacity: 0.5;"></i>
            Write clearly, keep the slug stable, and assign the post to the right category for easier discovery.
        </p>

        <div class="pe-sidebar__preview" id="sidebarPreview">
            <?php
                $hasImg     = !empty($post['image']);
                $sidebarSrc = $hasImg ? e(uploads_url($post['image'])) : '';
            ?>
                <div class="pe-sidebar__preview-empty" id="sidebarEmpty"
                     style="<?= $hasImg ? 'display:none;' : '' ?>">
                    <i class="fas fa-image"></i>
                    <span>Featured image preview will appear here</span>
                </div>
                <img src="<?= $sidebarSrc ?>"
                     alt="<?= $hasImg ? e($post['title'] ?? 'Featured image') : '' ?>"
                     id="sidebarImg"
                     style="<?= $hasImg ? '' : 'display:none;' ?>">
        </div>

        <div class="pe-sidebar__tips">
            <div class="pe-sidebar__tips-title">
                <i class="fas fa-lightbulb"></i>
                <span>Quick Tips</span>
            </div>
            <div class="pe-sidebar__tip">
                <i class="fas fa-search"></i>
                <span>Titles under 60 characters show fully in search results.</span>
            </div>
            <div class="pe-sidebar__tip">
                <i class="fas fa-magic"></i>
                <span>Leave slug blank — it's auto-generated from the title.</span>
            </div>
            <div class="pe-sidebar__tip">
                <i class="fas fa-image"></i>
                <span>Use JPG or WebP images at 1200×630 px for best display.</span>
            </div>
            <div class="pe-sidebar__tip">
                <i class="fas fa-chart-line"></i>
                <span>Posts with images get 94% more views.</span>
            </div>
        </div>
        
        <!-- SEO Preview Card -->
        <div class="pe-sidebar__tips" style="margin-top: 1rem;">
            <div class="pe-sidebar__tips-title">
                <i class="fas fa-chart-simple"></i>
                <span>SEO Preview</span>
            </div>
            <div style="background: var(--paper); padding: 1rem; border-radius: var(--radius);">
                <div id="seo-preview-title" style="font-family: 'Lora', serif; font-weight: 600; color: var(--ink); font-size: 0.875rem; margin-bottom: 0.25rem;">
                    <?= e($post['title'] ?? 'Post Title') ?>
                </div>
                <div id="seo-preview-url" style="font-size: 0.75rem; color: var(--success); margin-bottom: 0.25rem;">
                    <?= e(base_url('post/') . ($post['slug'] ?? 'post-slug')) ?>
                </div>
                <div id="seo-preview-desc" style="font-size: 0.6875rem; color: var(--ink-muted); line-height: 1.4;">
                    <?= e(mb_substr(strip_tags($post['content'] ?? ''), 0, 120)) ?>...
                </div>
            </div>
        </div>
    </aside>

    <!-- ── Enhanced Form Panel with Icons ── -->
    <div class="pe-panel">
        <form method="POST"
              action="<?= e($action) ?>"
              enctype="multipart/form-data"
              id="postForm"
              novalidate>

            <?= csrf_field() ?>

            <!-- Title with counter -->
            <div class="pe-field">
                <label class="pe-label" for="post-title">
                    <i class="fas fa-heading"></i>
                    Title <span class="req">*</span>
                </label>
                <input id="post-title"
                       type="text"
                       name="title"
                       class="pe-input pe-input--title"
                       value="<?= e((string) old('title', $post['title'] ?? '')) ?>"
                       placeholder="Give your post a compelling title…"
                       maxlength="120"
                       required
                       autofocus>
                <div class="pe-hint">
                    <i class="fas fa-info-circle"></i>
                    <span>Compelling titles get more clicks. 60-70 characters is ideal.</span>
                </div>
                <div class="pe-counter" id="title-counter">
                    <i class="fas fa-text-width"></i>
                    <span id="title-count">0</span>/120 characters
                </div>
            </div>

            <!-- Slug + Category row -->
            <div class="pe-row">
                <div class="pe-field">
                    <label class="pe-label" for="post-slug">
                        <i class="fas fa-link"></i>
                        Slug (URL)
                    </label>
                    <input id="post-slug"
                           type="text"
                           name="slug"
                           class="pe-input"
                           value="<?= e((string) old('slug', $post['slug'] ?? '')) ?>"
                           placeholder="auto-generated from title">
                    <div class="pe-hint">
                        <i class="fas fa-sync-alt"></i>
                        <span>Leave blank to auto-generate from title</span>
                    </div>
                </div>

                <div class="pe-field">
                    <label class="pe-label" for="post-category">
                        <i class="fas fa-folder"></i>
                        Category <span class="req">*</span>
                    </label>
                    <select id="post-category" name="category_id" class="pe-select" required>
                        <option value="">— Select a category —</option>
                        <?php
                            $selectedCategory = (string) old('category_id', $post['category_id'] ?? '');
                            foreach ($categories as $category):
                        ?>
                            <option value="<?= e((string) $category['id']) ?>"
                                    <?= $selectedCategory === (string) $category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="pe-divider"></div>

            <!-- Content with counter -->
            <div class="pe-field">
                <label class="pe-label" for="post-content">
                    <i class="fas fa-align-left"></i>
                    Content <span class="req">*</span>
                </label>
                <textarea id="post-content"
                          name="content"
                          class="pe-textarea"
                          rows="13"
                          placeholder="Write your post content here… (Markdown supported)"
                          required><?= e((string) old('content', $post['content'] ?? '')) ?></textarea>
                <div class="pe-counter" id="content-counter">
                    <i class="fas fa-file-alt"></i>
                    <span id="content-words">0</span> words · 
                    <span id="content-chars">0</span> characters
                </div>
            </div>

            <!-- Featured Image with drag & drop support -->
            <div class="pe-field">
                <label class="pe-label">
                    <i class="fas fa-camera"></i>
                    Featured Image
                </label>
                <div class="pe-upload" id="uploadZone">
                    <input type="file"
                           name="image"
                           id="post-image"
                           accept="image/jpeg,image/png,image/gif,image/webp">
                    <i class="fas fa-cloud-upload-alt pe-upload__icon"></i>
                    <span class="pe-upload__main">Click or drag to upload</span>
                    <span class="pe-upload__sub">JPG, PNG, GIF, WEBP — max 5 MB</span>
                </div>
                <?php
                    $existingImage    = !empty($post['image']) ? uploads_url($post['image']) : '';
                    $hasExistingImage = $existingImage !== '';
                ?>
                <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
                <div class="pe-image-preview" id="imagePreview"
                     style="<?= $hasExistingImage ? 'display:block;' : '' ?>">
                    <img id="previewImg"
                         src="<?= $hasExistingImage ? e($existingImage) : '' ?>"
                         alt="<?= $hasExistingImage ? e($post['title'] ?? 'Featured image') : '' ?>">
                    <button type="button" class="pe-image-preview__remove" id="removeImage">
                        <i class="fas fa-trash-alt"></i>
                        Remove
                    </button>
                </div>
            </div>

            <!-- Actions -->
            <div class="pe-actions">
                <button type="submit" class="pe-btn pe-btn--primary" id="submitBtn">
                    <i class="fas <?= $isEditing ?? false ? 'fa-save' : 'fa-paper-plane' ?>"></i>
                    <?= e($buttonText) ?>
                </button>
                <button type="button" class="pe-btn pe-btn--ghost" id="saveDraftBtn">
                    <i class="fas fa-download"></i>
                    Save Draft
                </button>
                <a href="<?= e(base_url('posts')) ?>" class="pe-btn pe-btn--ghost">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

<!-- Auto-save indicator -->
<div class="pe-autosave" id="autosaveIndicator">
    <i class="fas fa-save"></i>
    <span>Draft saved</span>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // DOM Elements
    const titleInput  = document.getElementById('post-title');
    const slugInput   = document.getElementById('post-slug');
    const contentArea = document.getElementById('post-content');
    const imageInput  = document.getElementById('post-image');
    const preview     = document.getElementById('imagePreview');
    const previewImg  = document.getElementById('previewImg');
    const sidebarImg  = document.getElementById('sidebarImg');
    const sidebarEmpty= document.getElementById('sidebarEmpty');
    const removeBtn   = document.getElementById('removeImage');
    const form        = document.getElementById('postForm');
    const submitBtn   = document.getElementById('submitBtn');
    const saveDraftBtn = document.getElementById('saveDraftBtn');
    const autosaveIndicator = document.getElementById('autosaveIndicator');
    
    let manualSlug = slugInput && slugInput.value.trim() !== '';
    let autoSaveTimeout;

    // Slugify function
    function slugify(v) {
        return v.toLowerCase().trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    // Title counter
    function updateTitleCounter() {
        const count = titleInput.value.length;
        const counter = document.getElementById('title-count');
        const counterDiv = document.getElementById('title-counter');
        if (counter) {
            counter.textContent = count;
            if (count > 100) {
                counterDiv.classList.add('warning');
                if (count > 120) counterDiv.classList.add('danger');
            } else {
                counterDiv.classList.remove('warning', 'danger');
            }
        }
        
        // Update SEO preview
        const seoTitle = document.getElementById('seo-preview-title');
        if (seoTitle) seoTitle.textContent = titleInput.value || 'Post Title';
    }
    
    // Content counter (words and characters)
    function updateContentCounter() {
        const text = contentArea.value;
        const chars = text.length;
        const words = text.trim() ? text.trim().split(/\s+/).length : 0;
        
        document.getElementById('content-words').textContent = words;
        document.getElementById('content-chars').textContent = chars;
        
        // Update SEO description preview
        const seoDesc = document.getElementById('seo-preview-desc');
        if (seoDesc) {
            const plainText = text.replace(/<[^>]*>/g, '').substring(0, 120);
            seoDesc.textContent = plainText + (text.length > 120 ? '...' : '');
        }
    }

    // Auto-generate slug from title
    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function () {
            updateTitleCounter();
            if (!manualSlug) {
                const newSlug = slugify(titleInput.value);
                slugInput.value = newSlug;
                updateSlugPreview(newSlug);
            }
        });
        
        slugInput.addEventListener('input', function () {
            manualSlug = slugInput.value.trim() !== '';
            updateSlugPreview(slugInput.value);
        });
    }
    
    // Update slug preview in SEO section
    function updateSlugPreview(slug) {
        const seoUrl = document.getElementById('seo-preview-url');
        if (seoUrl && slug) {
            seoUrl.textContent = '<?= rtrim(base_url('post/'), '/') ?>/' + slug;
        }
    }

    // Image preview
    function showImagePreview(src) {
        if (previewImg) {
            previewImg.src = src;
            preview.style.display = 'block';
        }
        if (sidebarImg && sidebarEmpty) {
            sidebarImg.src = src;
            sidebarImg.style.display = 'block';
            sidebarEmpty.style.display = 'none';
        }
    }

    function clearImagePreview() {
        if (previewImg) {
            previewImg.src = '';
            preview.style.display = 'none';
        }
        if (sidebarImg && sidebarEmpty) {
            sidebarImg.style.display = 'none';
            sidebarEmpty.style.display = 'flex';
        }
    }

    if (imageInput) {
        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) { 
                clearImagePreview(); 
                return; 
            }
            
            // File size validation (5MB max)
            if (file.size > 5 * 1024 * 1024) {
                alert('File is too large! Maximum size is 5MB.');
                imageInput.value = '';
                return;
            }
            
            // New file chosen — cancel any pending "remove existing" flag
            document.getElementById('removeImageFlag').value = '0';
            
            const reader = new FileReader();
            reader.onload = ev => showImagePreview(ev.target.result);
            reader.readAsDataURL(file);
        });
        
        // Drag & drop support
        const uploadZone = document.getElementById('uploadZone');
        if (uploadZone) {
            uploadZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadZone.style.borderColor = 'var(--accent)';
                uploadZone.style.background = 'var(--accent-dim)';
            });
            
            uploadZone.addEventListener('dragleave', () => {
                uploadZone.style.borderColor = 'var(--rule)';
                uploadZone.style.background = 'var(--paper)';
            });
            
            uploadZone.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadZone.style.borderColor = 'var(--rule)';
                uploadZone.style.background = 'var(--paper)';
                const file = e.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    imageInput.files = e.dataTransfer.files;
                    const reader = new FileReader();
                    reader.onload = ev => showImagePreview(ev.target.result);
                    reader.readAsDataURL(file);
                }
            });
        }
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            imageInput.value = '';
            document.getElementById('removeImageFlag').value = '1';
            clearImagePreview();
        });
    }

    // Content counter updates
    if (contentArea) {
        contentArea.addEventListener('input', updateContentCounter);
        updateContentCounter();
    }
    
    // Title counter init
    if (titleInput) {
        updateTitleCounter();
    }
    
    // Auto-save draft every 30 seconds
    function autoSaveDraft() {
        const formData = new FormData(form);
        formData.append('auto_save', '1');
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(response => {
            if (response.ok) {
                autosaveIndicator.style.display = 'flex';
                setTimeout(() => {
                    autosaveIndicator.style.display = 'none';
                }, 2000);
            }
        }).catch(err => console.log('Auto-save failed:', err));
    }
    
    // Start auto-save timer
    setInterval(() => {
        if (form && titleInput && titleInput.value.trim()) {
            autoSaveDraft();
        }
    }, 30000);
    
    // Manual draft save
    if (saveDraftBtn) {
        saveDraftBtn.addEventListener('click', () => {
            autoSaveDraft();
        });
    }

    // Form validation and submission guard
    let submitting = false;
    if (form) {
        form.addEventListener('submit', function (e) {
            const title    = titleInput?.value.trim();
            const category = document.getElementById('post-category')?.value;
            const content  = contentArea?.value.trim();

            if (!title) {
                e.preventDefault();
                titleInput?.focus();
                titleInput?.classList.add('pe-input--error');
                alert('Please enter a title for your post.');
                return;
            }
            if (!category) {
                e.preventDefault();
                document.getElementById('post-category')?.focus();
                alert('Please select a category.');
                return;
            }
            if (!content) {
                e.preventDefault();
                contentArea?.focus();
                alert('Please enter some content for your post.');
                return;
            }
            if (submitting) { 
                e.preventDefault(); 
                return; 
            }

            submitting = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="pe-spinner"></span> Saving...';
            
            // Re-enable after 10 seconds if stuck
            setTimeout(() => {
                if (submitting) {
                    submitting = false;
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            }, 10000);
        });
    }

    // Reset state on page navigation
    window.addEventListener('pageshow', function () {
        if (submitBtn) {
            submitting = false;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas <?= $isEditing ?? false ? 'fa-save' : 'fa-paper-plane' ?>"></i> <?= e($buttonText) ?>';
        }
    });
    
    // Live character counter for title
    if (titleInput) {
        titleInput.addEventListener('input', function() {
            if (this.value.length > 120) {
                this.value = this.value.substring(0, 120);
            }
        });
    }
});
</script>
