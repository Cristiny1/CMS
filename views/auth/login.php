<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
<title>Sign In | CMS</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/login.css') ?>">
<link rel="stylesheet" href="<?= asset('css/navbar.css') ?>">
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <div class="login-header">
            <div class="login-mark" aria-hidden="true">
                <i class="fas fa-user-shield"></i>
            </div>
            <h2>Welcome Back</h2>
            <p>Sign in to access your account</p>
        </div>

        <div class="login-body">
            <div id="alertContainer"></div>

            <form method="POST" action="<?= e(base_url('login')) ?>" id="loginForm" novalidate>
                <?= csrf_field() ?>

                <div class="input-group-custom">
                    <label class="field-label" for="email">Email Address</label>
                    <div class="field-shell">
                        <span class="field-icon" aria-hidden="true">
                            <i class="fas fa-envelope"></i>
                        </span>
                    <input type="email"
                           class="input-field"
                           id="email"
                           name="email"
                           placeholder="name@example.com"
                           value="<?= e((string) old('email')) ?>"
                           autocomplete="email"
                           autofocus>
                    </div>
                    <div class="feedback-text" id="emailFeedback" style="display:none;"></div>
                </div>

                <div class="input-group-custom password-wrapper">
                    <label class="field-label" for="password">Password</label>
                    <div class="field-shell">
                        <span class="field-icon" aria-hidden="true">
                            <i class="fas fa-lock"></i>
                        </span>
                    <input type="password"
                           class="input-field"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           autocomplete="current-password">
                    <button type="button" class="password-toggle" id="togglePassword" aria-label="Show password">
                        <i class="far fa-eye"></i>
                    </button>
                    </div>
                    <div class="feedback-text" id="passwordFeedback" style="display:none;"></div>
                </div>

                <div class="form-row">
                    <label class="checkbox-group">
                        <input type="checkbox" name="remember_me" value="1">
                        <span>Remember me</span>
                    </label>
                    <a href="<?= e(base_url('forgot-password')) ?>" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-login" id="submitBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Sign In</span>
                </button>
            </form>

            <div class="divider"></div>

            <div class="login-footer">
                <span>Don't have an account?</span>
                <a href="<?= e(base_url('register')) ?>" class="register-link">Create account</a>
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

<script src="<?= asset('js/login.js') ?>"></script>
</body>
</html>
