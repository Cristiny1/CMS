<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\User;

class AuthController extends Controller
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function showRegister(): void
    {
        if ($this->isAuthenticated()) {
            redirect('dashboard');
        }
        $this->view('auth/register', ['title' => 'Register']);
        clear_old();
    }

    public function register(): void
    {
        verify_csrf();

        $data = $this->validateRegistration($_POST);
        
        if (!empty($data['errors'])) {
            flash('error', $data['errors'][0]);
            redirect('register');
        }

        $userId = $this->users->create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => 'user',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        if (!$userId) {
            flash('error', 'Registration failed. Please try again.');
            redirect('register');
        }

        flash('success', 'Account created successfully! Please log in.');
        clear_old();
        redirect('login');
    }

    public function showLogin(): void
    {
        if ($this->isAuthenticated()) {
            redirect('dashboard');
        }
        $this->view('auth/login', ['title' => 'Login']);
        clear_old();
    }

    public function login(): void
    {
        verify_csrf();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        set_old([
            'email' => $email,
        ]);

        if ($email === '' || $password === '') {
            flash('error', 'Email and password are required.');
            redirect('login');
        }

        $user = $this->users->findByEmail($email);
        
        if (!$user || !password_verify($password, $user['password'])) {
            $this->trackFailedAttempt($email);
            flash('error', 'Invalid email or password.');
            redirect('login');
        }

        $this->clearFailedAttempts($email);
        $this->authenticateUser($user);
        
        flash('success', 'Welcome back, ' . htmlspecialchars($user['username']) . '!');
        clear_old();
        redirect('dashboard');
    }

    public function logout(): void
    {
        verify_csrf();
        
        $username = $_SESSION['user']['username'] ?? 'User';
        unset($_SESSION['user']);
        session_regenerate_id(true);
        
        flash('success', 'Goodbye, ' . htmlspecialchars($username) . '. You\'ve been logged out.');
        redirect('login');
    }

    // AJAX endpoint for checking email/username availability
    public function checkAvailability(): void
    {
        header('Content-Type: application/json');
        
        $type = $_GET['type'] ?? '';
        $value = trim($_GET['value'] ?? '');
        
        if ($type === 'email') {
            $exists = $this->users->findByEmail($value);
        } elseif ($type === 'username') {
            $exists = $this->users->findByUsername($value);
        } else {
            echo json_encode(['available' => false]);
            return;
        }
        
        echo json_encode(['available' => !$exists]);
    }

    private function validateRegistration(array $data): array
    {
        $errors = [];
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $passwordConfirmation = $data['password_confirmation'] ?? '';

        set_old([
            'username' => $username,
            'email' => $email,
        ]);

        if (empty($username)) {
            $errors[] = 'Username is required.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            $errors[] = 'Username must be 3-20 characters (letters, numbers, underscore).';
        } elseif ($this->users->findByUsername($username)) {
            $errors[] = 'Username already taken.';
        }

        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        } elseif ($this->users->findByEmail($email)) {
            $errors[] = 'Email already registered.';
        }

        if (empty($password)) {
            $errors[] = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        } elseif ($password !== $passwordConfirmation) {
            $errors[] = 'Passwords do not match.';
        }

        return [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'errors' => $errors
        ];
    }

    private function isAuthenticated(): bool
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']);
    }

    private function authenticateUser(array $user): void
    {
        unset($user['password']);
        $_SESSION['user'] = $user;
        session_regenerate_id(true);
    }

    private function trackFailedAttempt(string $email): void
    {
        if (!isset($_SESSION['failed_logins'])) {
            $_SESSION['failed_logins'] = [];
        }
        
        if (!isset($_SESSION['failed_logins'][$email])) {
            $_SESSION['failed_logins'][$email] = 0;
        }
        
        $_SESSION['failed_logins'][$email]++;
        
        if ($_SESSION['failed_logins'][$email] >= 5) {
            sleep(2); // Slow down brute force attempts
        }
    }

    private function clearFailedAttempts(string $email): void
    {
        unset($_SESSION['failed_logins'][$email]);
    }
}
