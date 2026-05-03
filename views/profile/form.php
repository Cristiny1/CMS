<!-- profile/form.php -->
<style>
    .clean-profile {
    max-width: 650px;
    margin: auto;
    font-family: system-ui;
}

.profile-header {
    text-align: center;
    margin-bottom: 25px;
}

.avatar-box img,
.avatar-fallback {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    background: #111;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin: auto;
}

.avatar-actions button {
    margin: 5px;
    padding: 6px 12px;
    border: none;
    cursor: pointer;
}

.avatar-actions .danger {
    background: #e74c3c;
    color: #fff;
}

.section {
    margin-bottom: 20px;
}

.section h3 {
    margin-bottom: 10px;
    font-size: 14px;
    text-transform: uppercase;
    opacity: 0.7;
}

.section input,
.section textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
}

.actions {
    display: flex;
    justify-content: space-between;
}

.actions button {
    background: #111;
    color: white;
    padding: 10px 15px;
    border: none;
    cursor: pointer;
}

.actions a {
    padding: 10px 15px;
    text-decoration: none;
    color: #555;
}
</style>
<form method="POST"
      action="<?= e(base_url('profile/update')) ?>"
      class="profile-form clean-profile"
      enctype="multipart/form-data">

    <?= csrf_field() ?>

    <!-- ================= PROFILE HEADER ================= -->
    <div class="profile-header">

        <?php $avatar = $user['avatar'] ?? ''; ?>

        <div class="avatar-box">
            <?php if ($avatar && has_post_image($avatar)): ?>
                <img src="<?= e(uploads_url($avatar)) ?>" id="avatar-preview">
            <?php else: ?>
                <div class="avatar-fallback" id="avatar-preview">
                    <?= strtoupper(substr($user['name'] ?? 'U', 0, 2)) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="avatar-actions">
            <button type="button" onclick="document.getElementById('avatar-input').click()">
                Upload
            </button>

            <button type="button" onclick="removeAvatar()" class="danger">
                Remove
            </button>

            <input type="file" id="avatar-input" name="avatar" hidden>
            <input type="hidden" id="remove-avatar" name="remove_avatar" value="0">
        </div>

    </div>

    <!-- ================= BASIC INFO ================= -->
    <div class="section">
        <h3>Basic Information</h3>

        <input type="text"
               name="name"
               value="<?= e(old('name', $user['name'] ?? '')) ?>"
               placeholder="Full name"
               required>

        <input type="text"
               name="username"
               value="<?= e(old('username', $user['username'] ?? '')) ?>"
               placeholder="Username"
               pattern="[a-zA-Z0-9_]{3,20}"
               required>

        <input type="email"
               name="email"
               value="<?= e(old('email', $user['email'] ?? '')) ?>"
               placeholder="Email"
               required>
    </div>

    <!-- ================= BIO ================= -->
    <div class="section">
        <h3>Bio</h3>

        <textarea name="bio"
                  id="bio"
                  placeholder="Tell something about yourself..."><?= e(old('bio', $user['bio'] ?? '')) ?></textarea>

        <small><span id="bio-count">0</span>/500</small>
    </div>

    <!-- ================= DETAILS ================= -->
    <div class="section">
        <h3>Details</h3>

        <input type="text"
               name="location"
               value="<?= e(old('location', $user['location'] ?? '')) ?>"
               placeholder="Location">

        <input type="url"
               name="website"
               value="<?= e(old('website', $user['website'] ?? '')) ?>"
               placeholder="Website">
    </div>

    <!-- ================= PASSWORD ================= -->
    <div class="section">
        <h3>Security</h3>

        <input type="password"
               id="password"
               name="password"
               placeholder="New password">

        <input type="password"
               id="confirm"
               name="password_confirmation"
               placeholder="Confirm password">
    </div>

    <!-- ================= ACTIONS ================= -->
    <div class="actions">
        <button type="submit">Save Profile</button>
        <a href="<?= e(base_url('profile')) ?>">Cancel</a>
    </div>

</form>