<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\Category;
use Models\Post;

class CategoryController extends Controller
{
    private Category $categories;
    private Post $posts;

    public function __construct()
    {
        $this->categories = new Category();
        $this->posts = new Post();
    }

    public function index(): void
    {
        $editingCategory = null;
        $editId = max(0, (int) ($_GET['edit'] ?? 0));

        if ($editId > 0) {
            $editingCategory = $this->categories->find($editId);
            if (! $editingCategory) {
                flash('error', 'Category not found.');
                redirect('categories');
            }
        }

        $this->view('categories/index', [
            'title' => 'Manage Categories',
            'categories' => $this->categories->allWithPostCounts(),
            'editingCategory' => $editingCategory,
            'editingPostCount' => $editingCategory ? $this->posts->countByCategory((int) $editingCategory['id']) : 0,
        ]);
        clear_old();
    }

    public function create(): void
    {
        $this->view('categories/create', [
            'title' => 'Create Category',
            'category' => null,
        ]);
        clear_old();
    }

    public function store(): void
    {
        verify_csrf();

        $redirectPath = trim((string) ($_POST['redirect_to'] ?? 'categories/create'), '/');
        $data = $this->validateCategoryInput(null, $redirectPath === '' ? 'categories/create' : $redirectPath);
        if (isset($data['redirect'])) {
            redirect($data['redirect']);
        }

        $this->categories->create([
            'name' => $data['name'],
            'slug' => $data['slug'],
        ]);

        clear_old();
        flash('success', 'Category created successfully.');
        redirect('categories');
    }

    public function edit(string $id): void
    {
        $category = $this->categories->find((int) $id);
        if (! $category) {
            flash('error', 'Category not found.');
            redirect('categories');
        }

        $this->view('categories/edit', [
            'title' => 'Edit Category',
            'category' => $category,
            'postCount' => $this->posts->countByCategory((int) $id),
            'replacementCategories' => $this->categories->otherCategories((int) $id),
        ]);
        clear_old();
    }

    public function update(string $id): void
    {
        verify_csrf();

        $category = $this->categories->find((int) $id);
        if (! $category) {
            flash('error', 'Category not found.');
            redirect('categories');
        }

        $redirectPath = trim((string) ($_POST['redirect_to'] ?? ('categories?edit=' . (int) $id)), '/');
        $data = $this->validateCategoryInput((int) $id, $redirectPath === '' ? ('categories?edit=' . (int) $id) : $redirectPath);
        if (isset($data['redirect'])) {
            redirect($data['redirect']);
        }

        $this->categories->update((int) $id, [
            'name' => $data['name'],
            'slug' => $data['slug'],
        ]);

        clear_old();
        flash('success', 'Category updated successfully.');
        redirect('categories');
    }

    public function delete(string $id): void
    {
        verify_csrf();

        $category = $this->categories->find((int) $id);
        if (! $category) {
            flash('error', 'Category not found.');
            redirect('categories');
        }

        $postCount = $this->posts->countByCategory((int) $id);
        if ($postCount > 0) {
            $replacementId = (int) ($_POST['replacement_category_id'] ?? 0);
            $replacementCategory = $replacementId > 0 ? $this->categories->find($replacementId) : null;

            if (! $replacementCategory || (int) $replacementCategory['id'] === (int) $id) {
                flash('error', 'Choose a replacement category before deleting this one.');
                redirect('categories');
            }

            $this->posts->reassignCategory((int) $id, $replacementId);
        }

        $this->categories->delete((int) $id);
        flash(
            'success',
            $postCount > 0
                ? 'Category deleted and posts reassigned successfully.'
                : 'Category deleted successfully.'
        );
        redirect('categories');
    }

    private function validateCategoryInput(?int $ignoreId = null, ?string $redirectPath = null): array
    {
        $name = trim($_POST['name'] ?? '');
        $slugInput = trim($_POST['slug'] ?? '');
        $redirectPath = $redirectPath ?? ($ignoreId === null ? 'categories/create' : 'categories/' . $ignoreId . '/edit');

        set_old([
            'name' => $name,
            'slug' => $slugInput,
        ]);

        if ($name === '') {
            flash('error', 'Category name is required.');
            return ['redirect' => $redirectPath];
        }

        if ($this->categories->nameExists($name, $ignoreId)) {
            flash('error', 'Category name already exists.');
            return ['redirect' => $redirectPath];
        }

        $slug = $slugInput !== '' ? slugify($slugInput) : slugify($name);
        if ($this->categories->slugExists($slug, $ignoreId)) {
            flash('error', 'Category slug already exists.');
            return ['redirect' => $redirectPath];
        }

        return [
            'name' => $name,
            'slug' => $slug,
        ];
    }
}
