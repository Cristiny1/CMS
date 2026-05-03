<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;

class ProfileController extends Controller
{
    public function index(): void
    {
        // Check if user is logged in
        if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            $_SESSION['flash_error'] = 'Please login to access your profile.';
            header('Location: ' . base_url('login'));
            exit;
        }
        
        $user = $_SESSION['user'];
        
        $this->view('profile/index', [
            'title' => 'Your Profile',
            'user' => $user,
        ]);
    }
    
    public function update(): void
    {
        // Check if user is logged in
        if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            $_SESSION['flash_error'] = 'Please login to update your profile.';
            header('Location: ' . base_url('login'));
            exit;
        }
        
        // Verify CSRF token
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
            $_SESSION['flash_error'] = 'Invalid security token.';
            header('Location: ' . base_url('profile'));
            exit;
        }
        
        $user = $_SESSION['user'];
        $userId = $user['id'];
        
        // Get form data
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validation
        $errors = [];
        
        if (empty($name) || strlen($name) < 2) {
            $errors[] = 'Name must be at least 2 characters.';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        
        // Check if email is already taken by another user
        $pdo = db_connection();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already in use by another account.';
        }
        
        if (!empty($password) && strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        
        if (!empty($errors)) {
            $_SESSION['old'] = ['name' => $name, 'email' => $email];
            $_SESSION['flash_error'] = implode('<br>', $errors);
            header('Location: ' . base_url('profile'));
            exit;
        }
        
        // Update user
        $updateData = [];
        $params = [];
        
        // Add name to update
        $updateData[] = "name = ?";
        $params[] = $name;
        
        // Add email to update
        $updateData[] = "email = ?";
        $params[] = $email;
        
        // Add password if provided
        if (!empty($password)) {
            $updateData[] = "password = ?";
            $params[] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $params[] = $userId;
        $sql = 'UPDATE users SET ' . implode(', ', $updateData) . ' WHERE id = ?';
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute($params);
        
        if ($result) {
            // Update session data
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            
            unset($_SESSION['old']);
            $_SESSION['flash_success'] = 'Profile updated successfully!';
        } else {
            $_SESSION['flash_error'] = 'Failed to update profile. Please try again.';
        }
        
        header('Location: ' . base_url('profile'));
        exit;
    }
}