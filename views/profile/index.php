<?php

// ============================================
// INCLUDE HELPER FUNCTIONS
// ============================================

// ============================================
// DATABASE CONNECTION
// ============================================
use Core\Database;

$pdo = Database::connection();

// Helper function for escaping (fallback if not in helpers)
if (!function_exists('e')) {
    function e($str) {
        return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// ============================================
// GET CURRENT USER DATA
// ============================================
$user = auth_user();
$userId = isset($_GET['id']) ? (int)$_GET['id'] : ($user['id'] ?? 1);

// If not logged in, redirect to login
if (!$user) {
    flash('error', 'Please login to view profile.');
    redirect('login');
}

// Get full user data from database if needed
try {
    $stmt = $pdo->prepare("SELECT id, username, email, role, created_at, updated_at FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $profileUser = $stmt->fetch();
    
    if (!$profileUser) {
        $profileUser = $user;
    }
} catch(PDOException $e) {
    $profileUser = $user;
}

// ============================================
// HANDLE PROFILE UPDATE
// ============================================
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'updateProfile') {
    // Verify CSRF token
    if (!isset($_POST['_token']) || $_POST['_token'] !== csrf_token()) {
        flash('error', 'Invalid security token.');
        redirect('profile');
    }
    
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    $errors = [];
    
    // Validate username
    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $errors[] = "Username must be 3-50 characters (letters, numbers, underscore only)";
    }
    
    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Validate password if provided
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters";
        } elseif ($password !== $confirm_password) {
            $errors[] = "Passwords do not match";
        }
    }
    
    if (empty($errors)) {
        try {
            if (!empty($password)) {
                // Update with new password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
                $stmt->execute([$username, $email, $hashedPassword, $profileUser['id']]);
            } else {
                // Update without changing password
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                $stmt->execute([$username, $email, $profileUser['id']]);
            }
            
            // Update session data
            $_SESSION['user']['username'] = $username;
            $_SESSION['user']['email'] = $email;
            
            // Refresh profile user data
            $profileUser['username'] = $username;
            $profileUser['email'] = $email;
            
            $message = "Profile updated successfully!";
            $messageType = "success";
            flash('success', $message);
        } catch(PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $message = strpos($e->getMessage(), 'username') ? "Username already exists!" : "Email already exists!";
            } else {
                $message = "Error: " . $e->getMessage();
            }
            $messageType = "error";
        }
    } else {
        $message = implode(", ", $errors);
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($profileUser['username']) ?> | Profile - CMS</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/navbar.css') ?>">
<link rel="stylesheet" href="<?= asset('css/profile.css') ?>">

<style>
/* Additional profile-specific styles */
.profile-container {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 0 2rem;
}

.profile-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    overflow: hidden;
}

.profile-cover {
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    height: 120px;
    position: relative;
}

.profile-header {
    text-align: center;
    padding: 0 2rem 2rem;
    position: relative;
}

.avatar-wrapper {
    margin-top: -50px;
    margin-bottom: 1rem;
}

.avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    border: 4px solid white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    font-size: 2.5rem;
    font-weight: 700;
    color: white;
    text-transform: uppercase;
}

.name {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    font-family: 'Playfair Display', serif;
}

.username {
    color: #6c757d;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    background: #f8f9fa;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
}

.role-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-left: 0.5rem;
    text-transform: uppercase;
}

.role-admin {
    background: #ede9fe;
    color: #6d28d9;
}

.role-user {
    background: #dbeafe;
    color: #1d4ed8;
}

.profile-body {
    padding: 1.5rem 2rem 2rem;
    border-top: 1px solid #e9ecef;
}

.info-grid {
    display: grid;
    gap: 1.25rem;
}

.info-row {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}

.info-icon {
    width: 40px;
    height: 40px;
    background: #f8f9fa;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #4f46e5;
    font-size: 1rem;
    flex-shrink: 0;
}

.info-content {
    flex: 1;
}

.info-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    color: #6c757d;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 0.95rem;
    font-weight: 500;
}

.action-buttons {
    display: flex;
    gap: 0.75rem;
    justify-content: center;
    margin-top: 1.5rem;
    flex-wrap: wrap;
}

.btn {
    padding: 0.5rem 1.25rem;
    border-radius: 40px;
    font-weight: 500;
    font-size: 0.8rem;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-family: inherit;
}

.btn-primary {
    background: #4f46e5;
    color: white;
}

.btn-primary:hover {
    background: #4338ca;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #e9ecef;
    color: #1a1f36;
}

.btn-secondary:hover {
    background: #dee2e6;
}

/* Edit Form */
.form-group {
    margin-bottom: 1.25rem;
}

.form-group label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #6c757d;
    text-transform: uppercase;
}

.form-group input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    font-family: inherit;
    font-size: 0.875rem;
    transition: all 0.2s;
}

.form-group input:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.btn-group {
    display: flex;
    gap: 0.75rem;
    justify-content: flex-end;
    margin-top: 1.5rem;
}

/* Alert */
.alert {
    padding: 0.875rem 1rem;
    border-radius: 12px;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border-left: 3px solid #10b981;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border-left: 3px solid #ef4444;
}

/* Responsive */
@media (max-width: 768px) {
    .profile-container {
        padding: 0 1rem;
        margin: 1rem auto;
    }
    
    .profile-body {
        padding: 1.25rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    
    .info-row {
        gap: 0.75rem;
    }
    
    .info-icon {
        width: 36px;
        height: 36px;
    }
}
</style>
</head>

<body>

<!-- Include Navbar -->

<!-- Flash Messages -->
<?php $success = flash('success'); $error = flash('error'); ?>

<?php if ($success || $error || $message): ?>
<div class="flash-wrap">
    <?php if ($success): ?>
        <div class="flash-success">
            <i class="fas fa-circle-check"></i> <?= e($success) ?>
        </div>
    <?php elseif ($message && $messageType === 'success'): ?>
        <div class="flash-success">
            <i class="fas fa-circle-check"></i> <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="flash-error">
            <i class="fas fa-triangle-exclamation"></i> <?= e($error) ?>
        </div>
    <?php elseif ($message && $messageType === 'error'): ?>
        <div class="flash-error">
            <i class="fas fa-triangle-exclamation"></i> <?= e($message) ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Profile Content -->
<div class="profile-container">
    <div id="viewMode" class="profile-card">
        <div class="profile-cover"></div>
        <div class="profile-header">
            <div class="avatar-wrapper">
                <div class="avatar">
                    <?= e(strtoupper(substr($profileUser['username'], 0, 1))) ?>
                </div>
            </div>
            <h1 class="name">
                <?= e($profileUser['username']) ?>
                <span class="role-badge <?= $profileUser['role'] === 'admin' ? 'role-admin' : 'role-user' ?>">
                    <?= e($profileUser['role']) ?>
                </span>
            </h1>
            <div class="username">
                <i class="fas fa-at"></i> <?= e($profileUser['username']) ?>
            </div>
        </div>
        
        <div class="profile-body">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?= e($profileUser['email']) ?></div>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">User ID</div>
                        <div class="info-value">#<?= e($profileUser['id']) ?></div>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Member Since</div>
                        <div class="info-value"><?= date('F j, Y', strtotime($profileUser['created_at'])) ?></div>
                    </div>
                </div>
                
                <?php if ($profileUser['updated_at'] && $profileUser['updated_at'] != $profileUser['created_at']): ?>
                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Last Updated</div>
                        <div class="info-value"><?= date('F j, Y g:i A', strtotime($profileUser['updated_at'])) ?></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="toggleEditMode(true)">
                    <i class="fas fa-edit"></i> Edit Profile
                </button>
                <?php if (is_admin()): ?>
                <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary">
                    <i class="fas fa-users-cog"></i> Manage Users
                </a>
                <?php endif; ?>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Edit Mode Form -->
    <div id="editMode" class="profile-card" style="display: none;">
        <div class="profile-cover"></div>
        <div class="profile-header">
            <div class="avatar-wrapper">
                <div class="avatar">
                    <?= e(strtoupper(substr($profileUser['username'], 0, 1))) ?>
                </div>
            </div>
            <h1 class="name">Edit Profile</h1>
            <div class="username">Update your account information</div>
        </div>
        
        <div class="profile-body">
            <form method="POST" action="">
                <input type="hidden" name="action" value="updateProfile">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($profileUser['id']) ?>">
                
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" id="editUsername" 
                           value="<?= e($profileUser['username']) ?>" 
                           required pattern="[A-Za-z0-9_]{3,50}"
                           title="3-50 characters: letters, numbers, underscore">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" id="editEmail" 
                           value="<?= e($profileUser['email']) ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> New Password</label>
                        <input type="password" name="password" id="editPassword" 
                               placeholder="Leave blank to keep current">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-check-circle"></i> Confirm Password</label>
                        <input type="password" name="confirm_password" id="editConfirmPassword" 
                               placeholder="Confirm new password">
                    </div>
                </div>
                
                <div class="btn-group">
                    <button type="button" class="btn btn-secondary" onclick="toggleEditMode(false)">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="site-footer">
    &copy; <?= date('Y') ?> CMS — Built with Chanrorn.
</footer>

<script>
// Toggle between view and edit mode
function toggleEditMode(showEdit) {
    const viewMode = document.getElementById('viewMode');
    const editMode = document.getElementById('editMode');
    
    if (showEdit) {
        if (viewMode) viewMode.style.display = 'none';
        if (editMode) editMode.style.display = 'block';
        // Scroll to top of edit form
        editMode.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
        if (viewMode) viewMode.style.display = 'block';
        if (editMode) editMode.style.display = 'none';
        // Reset form fields
        document.getElementById('editPassword').value = '';
        document.getElementById('editConfirmPassword').value = '';
    }
}

// Animation on load
document.addEventListener('DOMContentLoaded', function() {
    const card = document.querySelector('.profile-card');
    if (card && card.id === 'viewMode') {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.4s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    }
    
    // Check if there was a form submission error and show edit mode
    <?php if ($message && $messageType === 'error'): ?>
    toggleEditMode(true);
    <?php endif; ?>
});

// Password match validation (optional, for better UX)
const passwordInput = document.getElementById('editPassword');
const confirmInput = document.getElementById('editConfirmPassword');

if (passwordInput && confirmInput) {
    function validatePasswordMatch() {
        if (passwordInput.value !== confirmInput.value && confirmInput.value !== '') {
            confirmInput.setCustomValidity('Passwords do not match');
        } else {
            confirmInput.setCustomValidity('');
        }
    }
    
    passwordInput.addEventListener('change', validatePasswordMatch);
    confirmInput.addEventListener('keyup', validatePasswordMatch);
}
</script>

</body>
</html>