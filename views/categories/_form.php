<?php
$category = $category ?? null;
$postCount = (int) ($postCount ?? 0);
$replacementCategories = $replacementCategories ?? [];
$redirectTo = $redirectTo ?? null;
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-9">

            <?php require dirname(__DIR__) . '/partials/flash.php'; ?>

            <div class="card shadow-sm border-0">
                <div class="row g-0">

                    <!-- LEFT INFO PANEL -->
                    <div class="col-lg-5 bg-dark text-white p-4 d-flex flex-column justify-content-between">
                        <div>
                            <small class="text-uppercase text-white-50">Category Editor</small>
                            <h2 class="fw-bold mt-2"><?= e($heading) ?></h2>

                            <p class="text-white-50 small">
                                Keep category names consistent so users can easily navigate content.
                            </p>
                        </div>

                        <?php if (isset($postCount)): ?>
                            <div class="mt-4 p-3 bg-secondary bg-opacity-25 rounded">
                                <small class="text-uppercase text-white-50">Usage</small>
                                <div class="fs-3 fw-bold"><?= e((string) $postCount) ?></div>
                                <small class="text-white-50">
                                    post<?= (int) $postCount === 1 ? '' : 's' ?> assigned
                                </small>

                                <?php if ($postCount > 0 && !empty($replacementCategories)): ?>
                                    <p class="small mt-2 mb-0 text-warning">
                                        Must reassign posts before deleting.
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- RIGHT FORM PANEL -->
                    <div class="col-lg-7 p-4 bg-white">
                        <form method="POST" action="<?= e($action) ?>">
                            <?= csrf_field() ?>
                            <?php if (!empty($redirectTo)): ?>
                                <input type="hidden" name="redirect_to" value="<?= e($redirectTo) ?>">
                            <?php endif; ?>

                            <!-- CATEGORY NAME -->
                            <div class="mb-3">
                                <label for="category-name-field" class="form-label fw-semibold">
                                    Category Name
                                </label>
                                <input
                                    id="category-name-field"
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="<?= e((string) old('name', $category['name'] ?? '')) ?>"
                                    placeholder="e.g. Technology"
                                    required
                                >
                                <small class="text-muted"><?= e($nameHelp) ?></small>
                            </div>

                            <!-- SLUG -->
                            <div class="mb-4">
                                <label for="category-slug-field" class="form-label fw-semibold">
                                    Slug (optional)
                                </label>
                                <input
                                    id="category-slug-field"
                                    type="text"
                                    name="slug"
                                    class="form-control"
                                    value="<?= e((string) old('slug', $category['slug'] ?? '')) ?>"
                                    placeholder="e.g. technology"
                                >
                                <small class="text-muted"><?= e($slugHelp) ?></small>
                            </div>

                            <!-- ACTION BUTTONS -->
                            <div class="d-flex justify-content-between">
                                <a href="<?= e(base_url('categories')) ?>" class="btn btn-light">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary px-4">
                                    <?= e($buttonText) ?>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="<?= e(asset('js/categories.js')) ?>"></script>
