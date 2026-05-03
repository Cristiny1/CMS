<?php if (! empty($pagination) && count($pagination) > 1): ?>
    <nav aria-label="Pagination">
        <ul class="pagination">
            <?php foreach ($pagination as $link): ?>
                <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= e($link['url']) ?>"><?= e((string) $link['page']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>
