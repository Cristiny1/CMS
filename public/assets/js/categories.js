
(function () {
    'use strict';

    // Auto-generate slug from name
    const nameInput =
        document.getElementById('category-name') ||
        document.getElementById('category-name-field') ||
        document.getElementById('name');
    const slugInput =
        document.getElementById('category-slug') ||
        document.getElementById('category-slug-field') ||
        document.getElementById('slug');

    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function () {
            if (slugInput.dataset.manual === 'true') {
                return;
            }

            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        });

        slugInput.addEventListener('input', function () {
            this.dataset.manual = this.value.trim() !== '' ? 'true' : 'false';
        });
    }

    // Delete confirmation
    window.confirmDelete = function (form) {
        const replacement = form?.querySelector('[name="replacement_category_id"]');

        if (replacement && !replacement.value) {
            alert('Please choose a replacement category for the existing posts first.');
            replacement.focus();
            return false;
        }

        return confirm('Are you sure you want to delete this category?');
    };
})();
