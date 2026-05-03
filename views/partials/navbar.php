<?php
$categories    = $categories    ?? [];
$currentCategory = $currentCategory ?? null;
$isLoggedIn    = $isLoggedIn    ?? isset($_SESSION['user']);
$user          = $user          ?? ($_SESSION['user'] ?? null);
$isAdmin       = $isAdmin       ?? ($isLoggedIn && isset($user['role']) && $user['role'] === 'admin');
$initials      = $isLoggedIn ? strtoupper(substr($user['name'] ?? $user['username'] ?? 'U', 0, 1)) : '';
?>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/navbar.css') ?>">

<!-- NAVBAR -->
<nav class="navbar">
    <!-- Brand -->
    <a class="brand" href="<?= base_url('/') ?>">
        <span class="brand-dot"></span> CMS
    </a>

    <!-- Category links -->
    <div class="nav-cats">
        <a href="<?= base_url('/') ?>" class="<?= empty($currentCategory) ? 'active' : '' ?>">
            All
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= base_url('category/' . $cat['slug']) ?>"
               class="<?= ($currentCategory === $cat['slug']) ? 'active' : '' ?>">
                <?= e($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Auth area -->
    <div class="nav-auth">
        <?php if ($isLoggedIn): ?>
            <a href="<?= base_url('profile') ?>" class="avatar-pill">
                <span class="avatar-circle"><?= e($initials) ?></span>
                <?= e($user['name'] ?? $user['username'] ?? 'Account') ?>
            </a>

            <?php if ($isLoggedIn): ?>
                <a href="<?= base_url('dashboard') ?>" class="btn-nav">
                    <i class="fas fa-gauge-high"></i> Dashboard
                </a>
            <?php endif; ?>

            <!-- Fixed: Logout as POST form instead of GET link -->
            <form method="POST" action="<?= base_url('logout') ?>" class="logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn-nav primary">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>

        <?php else: ?>
            <a href="<?= base_url('login') ?>" class="btn-nav">
                <i class="fas fa-sign-in-alt"></i> Sign in
            </a>
            <a href="<?= base_url('register') ?>" class="btn-nav primary">
                Get started
            </a>
        <?php endif; ?>
    </div>
</nav>

<style>
/* Additional styles for logout button to match other nav items */
.logout-form {
    display: inline-block;
    margin: 0;
    padding: 0;
}

.logout-form .btn-nav {
    background: none;
    border: none;
    cursor: pointer;
    font-family: inherit;
    font-size: inherit;
}

.logout-form .btn-nav:hover {
    background-color: rgba(255, 255, 255, 0.1);
    transform: translateY(-1px);
}

.logout-form .btn-nav.primary {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.logout-form .btn-nav.primary:hover {
    background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
}
</style>

<script>
// Add any dropdown functionality if needed
document.addEventListener('DOMContentLoaded', function() {
    // Handle active states for mobile if needed
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-cats a, .nav-auth a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
});
</script>