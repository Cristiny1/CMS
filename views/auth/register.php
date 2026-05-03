<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account | CMS</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<!-- Bootstrap 5 for layout utilities (grid, min-vh-100, etc.) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/register.css') ?>">
<link rel="stylesheet" href="<?= asset('css/navbar.css') ?>">
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-lg-6 col-md-8 col-12">
            <div class="glass-card">
                <div class="p-4 p-md-5">

                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="bi bi-person-badge-fill" style="font-size:2.5rem; color:#667eea;"></i>
                        </div>
                        <h1 class="h3 mb-2 fw-bold" style="color:#1a202c;">Create Account</h1>
                        <p class="text-muted">Join our community and get started</p>
                    </div>

                    <div id="alertContainer"></div>

                    <form method="POST" action="<?= e(base_url('register')) ?>" id="registerForm" novalidate>
                        <?= csrf_field() ?>

                        <!-- Username -->
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold mb-2" style="color:#2d3748;">
                                <i class="bi bi-person-fill me-1"></i> Username
                            </label>
                            <div class="input-group-custom d-flex align-items-stretch">
                                <span class="input-group-text"><i class="bi bi-person-fill text-muted"></i></span>
                                <input type="text" name="username" id="username"
                                       class="form-control-custom flex-grow-1"
                                       value="<?= e((string) old('username')) ?>"
                                       placeholder="johndoe"
                                       autocomplete="username" autofocus required>
                            </div>
                            <div class="form-text-custom"><i class="bi bi-info-circle-fill me-1"></i>3-20 characters: letters, numbers, underscores only</div>
                            <div class="invalid-feedback d-none" id="usernameError"></div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold mb-2" style="color:#2d3748;">
                                <i class="bi bi-envelope-fill me-1"></i> Email Address
                            </label>
                            <div class="input-group-custom d-flex align-items-stretch">
                                <span class="input-group-text"><i class="bi bi-envelope-fill text-muted"></i></span>
                                <input type="email" name="email" id="email"
                                       class="form-control-custom flex-grow-1"
                                       value="<?= e((string) old('email')) ?>"
                                       placeholder="hello@example.com"
                                       autocomplete="email" required>
                            </div>
                            <div class="invalid-feedback d-none" id="emailError"></div>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold mb-2" style="color:#2d3748;">
                                <i class="bi bi-lock-fill me-1"></i> Password
                            </label>
                            <div class="input-group-custom d-flex align-items-stretch">
                                <span class="input-group-text"><i class="bi bi-lock-fill text-muted"></i></span>
                                <input type="password" name="password" id="password"
                                       class="form-control-custom flex-grow-1"
                                       placeholder="Create a strong password"
                                       autocomplete="new-password" required>
                                <button type="button" class="toggle-password" data-target="password" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text-custom"><i class="bi bi-shield-check me-1"></i>Minimum 6 characters</div>
                            <div class="invalid-feedback d-none" id="passwordError"></div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold mb-2" style="color:#2d3748;">
                                <i class="bi bi-shield-lock-fill me-1"></i> Confirm Password
                            </label>
                            <div class="input-group-custom d-flex align-items-stretch">
                                <span class="input-group-text"><i class="bi bi-shield-lock-fill text-muted"></i></span>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       class="form-control-custom flex-grow-1"
                                       placeholder="Confirm your password"
                                       autocomplete="off" required>
                                <button type="button" class="toggle-password" data-target="password_confirmation" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback d-none" id="confirmError"></div>
                        </div>

                        <button type="submit" class="btn-primary-custom" id="registerBtn">
                            <i class="bi bi-person-plus-fill"></i>
                            <span>Create Account</span>
                        </button>

                        <div class="text-center mt-4">
                            <small class="text-muted">
                                Already have an account?
                                <a href="<?= e(base_url('login')) ?>" class="text-decoration-none fw-semibold" style="color:#667eea;">Sign in</a>
                            </small>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($message = flash('error')): ?>
    <div data-flash="error" style="display:none;"><?= e($message) ?></div>
<?php endif; ?>
<?php if ($message = flash('success')): ?>
    <div data-flash="success" style="display:none;"><?= e($message) ?></div>
<?php endif; ?>

<script src="<?= asset('js/register.js') ?>"></script>
</body>
</html>