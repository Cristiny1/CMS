<?php
$categories = $categories ?? [];
$editingCategory = $editingCategory ?? null;
$editingPostCount = (int) ($editingPostCount ?? 0);

$formAction = $editingCategory
    ? base_url('categories/' . $editingCategory['id'] . '/update')
    : base_url('categories/store');
$formTitle = $editingCategory ? 'Edit Category' : 'Create Category';
$submitLabel = $editingCategory ? 'Update Category' : 'Create Category';
$redirectTarget = $editingCategory
    ? 'categories?edit=' . (int) $editingCategory['id']
    : 'categories';
?>

<link rel="stylesheet" href="<?= e(asset('css/categories.css')) ?>">

<div class="container py-4 py-lg-5">
    <div class="hero">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h1 class="h3 mb-2">Manage Categories</h1>
                <p class="mb-0 opacity-75">Create, edit, and delete categories used across your posts.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= e(base_url('categories/create')) ?>" class="btn btn-light">Open Full Form</a>
                <a href="<?= e(base_url('dashboard')) ?>" class="btn btn-outline-light">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <?php require dirname(__DIR__) . '/partials/flash.php'; ?>

    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <div class="card card-clean">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="h5 mb-1"><?= e($formTitle) ?></h2>
                            <p class="text-muted small mb-0">Keep names clear and slugs unique for public URLs.</p>
                        </div>
                        <?php if ($editingCategory): ?>
                            <span class="badge badge-soft">
                                <?= e((string) $editingPostCount) ?> post<?= $editingPostCount === 1 ? '' : 's' ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <form method="POST" action="<?= e($formAction) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="redirect_to" value="<?= e($redirectTarget) ?>">

                        <div class="mb-3">
                            <label for="category-name" class="form-label fw-semibold">Category Name</label>
                            <input
                                id="category-name"
                                type="text"
                                name="name"
                                class="form-control"
                                value="<?= e((string) old('name', $editingCategory['name'] ?? '')) ?>"
                                placeholder="e.g. Technology"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label for="category-slug" class="form-label fw-semibold">Slug</label>
                            <input
                                id="category-slug"
                                type="text"
                                name="slug"
                                class="form-control"
                                value="<?= e((string) old('slug', $editingCategory['slug'] ?? '')) ?>"
                                placeholder="Leave blank to auto-generate"
                            >
                            <div class="form-text">Example: `technology` becomes `/category/technology`.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
                            <?php if ($editingCategory): ?>
                                <a href="<?= e(base_url('categories')) ?>" class="btn btn-light">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-clean">
                <div class="card-body p-0">
                    <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                        <div>
                            <h2 class="h5 mb-1">All Categories</h2>
                            <p class="text-muted small mb-0"><?= count($categories) ?> total</p>
                        </div>
                    </div>

                    <?php if (empty($categories)): ?>
                        <div class="p-4 text-center text-muted">
                            No categories yet. Create your first one from the form.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th>Posts</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                        <?php
                                        $categoryId = (int) $category['id'];
                                        $postCount = (int) ($category['post_count'] ?? 0);
                                        $replacementOptions = array_values(array_filter(
                                            $categories,
                                            static fn (array $item): bool => (int) $item['id'] !== $categoryId
                                        ));
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold"><?= e($category['name']) ?></div>
                                                <div class="text-muted small">
                                                    Created <?= e(format_datetime($category['created_at'] ?? null, 'M j, Y')) ?>
                                                </div>
                                            </td>
                                            <td><code><?= e($category['slug']) ?></code></td>
                                            <td><span class="badge badge-soft"><?= e((string) $postCount) ?></span></td>
                                            <td class="text-end">
                                                <div class="d-flex flex-column align-items-end gap-2">
                                                    <div class="d-flex gap-2 justify-content-end">
                                                        <a href="<?= e(base_url('categories?edit=' . $categoryId)) ?>" class="btn btn-sm btn-outline-primary">Quick Edit</a>
                                                        <a href="<?= e(base_url('categories/' . $categoryId . '/edit')) ?>" class="btn btn-sm btn-light">Full Edit</a>
                                                    </div>

                                                    <form
                                                        method="POST"
                                                        action="<?= e(base_url('categories/' . $categoryId . '/delete')) ?>"
                                                        class="d-flex flex-column align-items-end gap-2 w-100"
                                                        onsubmit="return confirmDelete(this);"
                                                    >
                                                        <?= csrf_field() ?>
                                                        <?php if ($postCount > 0): ?>
                                                            <select
                                                                name="replacement_category_id"
                                                                class="form-select form-select-sm"
                                                                style="max-width: 260px;"
                                                                required
                                                            >
                                                                <option value="">Reassign posts before delete</option>
                                                                <?php foreach ($replacementOptions as $option): ?>
                                                                    <option value="<?= e((string) $option['id']) ?>">
                                                                        <?= e($option['name']) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        <?php endif; ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= e(asset('js/categories.js')) ?>"></script>
