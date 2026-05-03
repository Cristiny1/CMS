<?php

declare(strict_types=1);

use Core\Database;

/* ─────────────────────────────
   CONFIG
───────────────────────────── */

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $config;

    if ($config === null) {
        $config = require dirname(__DIR__) . '/config/app.php';
    }

    if ($key === null) {
        return $config;
    }

    return $config[$key] ?? $default;
}

/* ─────────────────────────────
   BASE URL
───────────────────────────── */

function base_url(string $path = ''): string
{
    static $baseUrl = null;
    
    if ($baseUrl === null) {
        $configuredBaseUrl = rtrim((string) (getenv('APP_URL') ?: app_config('base_url', '')), '/');

        if ($configuredBaseUrl !== '' && !str_contains($configuredBaseUrl, 'localhost')) {
            $baseUrl = $configuredBaseUrl;
        } else {
            $isHttps = (
                (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            );
            $protocol = $isHttps ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['VERCEL_URL'] ?? 'localhost');
            $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
            $basePath = rtrim(dirname($scriptName), '/\\');

            // Normalize local/public entrypoints and Vercel api entrypoints.
            $basePath = preg_replace('#/(public|api)$#', '', $basePath) ?? $basePath;
            $baseUrl = rtrim($protocol . $host . $basePath, '/');
        }
    }
    
    if (empty($path)) {
        return $baseUrl;
    }
    
    return $baseUrl . '/' . ltrim($path, '/');
}

/* ─────────────────────────────
   ASSET
───────────────────────────── */

function asset(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

/* ─────────────────────────────
   UPLOADS URL - FIXED
───────────────────────────── */

function uploads_url(?string $filename = null, string $default = '/images/placeholder.jpg'): string
{
    if (empty($filename)) {
        return asset($default);
    }
    
    // Get just the filename (remove any paths)
    $filename = basename($filename);
    
    // Return the full URL to the uploads directory
    return base_url('uploads/' . $filename);
}

function post_image_url(?string $imagePath, string $fallback = ''): string
{
    if (empty($imagePath)) {
        return !empty($fallback) ? $fallback : asset('images/placeholder.jpg');
    }
    
    // Get just the filename
    $filename = basename($imagePath);
    
    return base_url('uploads/' . $filename);
}

function has_post_image(?string $imagePath): bool
{
    if (empty($imagePath)) {
        return false;
    }
    
    // Get just the filename
    $filename = basename($imagePath);
    
    // Check both possible locations
    $paths = [
        dirname(__DIR__) . '/uploads/' . $filename,           // cms1/uploads/
        dirname(__DIR__) . '/public/uploads/' . $filename,    // cms1/public/uploads/
        __DIR__ . '/../uploads/' . $filename,                  // Alternative path
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path) && is_file($path)) {
            return true;
        }
    }
    
    return false;
}

function post_image_html(array $post, array $attributes = []): string
{
    $default = [
        'loading' => 'lazy',
        'alt' => $post['title'] ?? 'Post image',
        'class' => 'post-image'
    ];

    $attrs = array_merge($default, $attributes);

    $attrString = '';
    foreach ($attrs as $key => $value) {
        $attrString .= ' ' . $key . '="' . e($value) . '"';
    }

    if (!empty($post['image'])) {
        $src = post_image_url($post['image']);
        return '<img src="' . $src . '"' . $attrString . ' onerror="this.src=\'' . asset('images/placeholder.jpg') . '\'">';
    }

    return '<div class="post-image-placeholder">
                <i class="fas fa-image"></i>
            </div>';
}

/* ─────────────────────────────
   ESCAPE
───────────────────────────── */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/* ─────────────────────────────
   SLUGIFY
───────────────────────────── */

function slugify(string $value): string
{
    $value = mb_strtolower($value, 'UTF-8');
    $value = preg_replace('/[^\p{L}\p{N}-]+/u', '-', $value);
    
    // Remove accents
    $value = preg_replace('/[àáâãäå]/u', 'a', $value);
    $value = preg_replace('/[èéêë]/u', 'e', $value);
    $value = preg_replace('/[ìíîï]/u', 'i', $value);
    $value = preg_replace('/[òóôõö]/u', 'o', $value);
    $value = preg_replace('/[ùúûü]/u', 'u', $value);
    $value = preg_replace('/[ýÿ]/u', 'y', $value);
    $value = preg_replace('/[ç]/u', 'c', $value);
    $value = preg_replace('/[ñ]/u', 'n', $value);
    
    $value = preg_replace('/-+/', '-', $value);
    $value = trim($value, '-');
    
    if (empty($value)) {
        $value = 'post-' . uniqid();
    }
    
    return $value;
}

/* ─────────────────────────────
   EXCERPT
───────────────────────────── */

function excerpt(string $value, int $limit = 120): string
{
    $value = trim(strip_tags($value));
    $value = preg_replace('/\s+/', ' ', $value);
    
    if (strlen($value) <= $limit) {
        return $value;
    }
    
    $cut = substr($value, 0, $limit);
    $lastSpace = strrpos($cut, ' ');
    
    if ($lastSpace !== false) {
        $cut = substr($cut, 0, $lastSpace);
    }
    
    return $cut . '...';
}

/* ─────────────────────────────
   READING TIME
───────────────────────────── */

function reading_time(string $value): int
{
    $words = str_word_count(strip_tags($value));
    return max(1, (int) ceil($words / 200));
}

/* ─────────────────────────────
   DATE FORMATTING
───────────────────────────── */

function format_datetime(?string $datetime, string $format = 'M j, Y'): string
{
    if (empty($datetime)) {
        return '';
    }
    
    $timestamp = is_numeric($datetime) ? (int) $datetime : strtotime($datetime);
    
    if ($timestamp === false) {
        return '';
    }
    
    return date($format, $timestamp);
}

function time_ago(string $datetime): string
{
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff/60) . ' minutes ago';
    if ($diff < 86400) return floor($diff/3600) . ' hours ago';
    if ($diff < 604800) return floor($diff/86400) . ' days ago';
    if ($diff < 2592000) return floor($diff/604800) . ' weeks ago';
    
    return date('M j, Y', $timestamp);
}

/* ─────────────────────────────
   FLASH MESSAGES
───────────────────────────── */

function flash(string $type, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$type] = $message;
        return null;
    }

    if (!isset($_SESSION['flash'][$type])) {
        return null;
    }

    $msg = $_SESSION['flash'][$type];
    unset($_SESSION['flash'][$type]);

    return $msg;
}

function has_flash(string $type): bool
{
    return isset($_SESSION['flash'][$type]);
}

/* ─────────────────────────────
   CSRF TOKENS
───────────────────────────── */

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if (!isset($_POST['_token']) || $_POST['_token'] !== csrf_token()) {
        flash('error', 'Invalid security token. Please try again.');
        
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            http_response_code(419);
            echo json_encode(['error' => 'CSRF token mismatch']);
            exit;
        }
        
        redirect_back('dashboard');
    }
}

/* ─────────────────────────────
   USER AUTHENTICATION
───────────────────────────── */

function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}

function is_admin(): bool
{
    $user = auth_user();
    return $user && ($user['role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please login to access this page.');
        redirect('login');
    }
}

/* ─────────────────────────────
   REDIRECT HELPERS
───────────────────────────── */

function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function redirect_back(string $default = ''): void
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $baseUrl = base_url();
    
    if ($referer && strpos($referer, $baseUrl) === 0) {
        header('Location: ' . $referer);
    } elseif ($default) {
        redirect($default);
    } else {
        redirect('dashboard');
    }
    exit;
}

/* ─────────────────────────────
   SESSION HELPERS
───────────────────────────── */

function old(string $key, mixed $default = null): mixed
{
    return $_SESSION['old'][$key] ?? $default;
}

function set_old(array $data): void
{
    $_SESSION['old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

/* ─────────────────────────────
   PAGINATION
───────────────────────────── */

function paginate_links(int $currentPage, int $totalPages, string $url, array $params = []): string
{
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<div class="pagination">';
    
    if ($currentPage > 1) {
        $params['page'] = $currentPage - 1;
        $query = http_build_query($params);
        $href = base_url($url . ($query ? '?' . $query : ''));
        $html .= '<a href="' . e($href) . '" class="page-link">&laquo; Previous</a>';
    } else {
        $html .= '<span class="page-link disabled">&laquo; Previous</span>';
    }
    
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);
    
    if ($start > 1) {
        $params['page'] = 1;
        $query = http_build_query($params);
        $href = base_url($url . ($query ? '?' . $query : ''));
        $html .= '<a href="' . e($href) . '" class="page-link">1</a>';
        if ($start > 2) $html .= '<span class="page-dots">...</span>';
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $params['page'] = $i;
        $query = http_build_query($params);
        $href = base_url($url . ($query ? '?' . $query : ''));
        
        if ($i === $currentPage) {
            $html .= '<span class="page-link current">' . $i . '</span>';
        } else {
            $html .= '<a href="' . e($href) . '" class="page-link">' . $i . '</a>';
        }
    }
    
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) $html .= '<span class="page-dots">...</span>';
        $params['page'] = $totalPages;
        $query = http_build_query($params);
        $href = base_url($url . ($query ? '?' . $query : ''));
        $html .= '<a href="' . e($href) . '" class="page-link">' . $totalPages . '</a>';
    }
    
    if ($currentPage < $totalPages) {
        $params['page'] = $currentPage + 1;
        $query = http_build_query($params);
        $href = base_url($url . ($query ? '?' . $query : ''));
        $html .= '<a href="' . e($href) . '" class="page-link">Next &raquo;</a>';
    } else {
        $html .= '<span class="page-link disabled">Next &raquo;</span>';
    }
    
    $html .= '</div>';
    
    return $html;
}

/* ─────────────────────────────
   IMAGE UPLOAD HANDLER - FIXED
───────────────────────────── */

function handle_image_upload(array $file, ?string $currentImage = null, string $targetDir = 'uploads/'): string|false|null
{
    // Check if remove is requested
    if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
        if ($currentImage) {
            $fullPath = dirname(__DIR__) . '/' . $targetDir . '/' . $currentImage;
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }
        return null;
    }
    
    // No file uploaded
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $currentImage;
    }
    
    // Upload error
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File too large (server limit)',
            UPLOAD_ERR_FORM_SIZE => 'File too large (form limit)',
            UPLOAD_ERR_PARTIAL => 'File only partially uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
        ];
        flash('error', $errors[$file['error']] ?? 'Unknown upload error');
        return false;
    }
    
    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes, true)) {
        flash('error', 'Only JPG, PNG, GIF, and WEBP images are allowed.');
        return false;
    }
    
    // Validate file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        flash('error', 'Image too large. Maximum size is 5MB.');
        return false;
    }
    
    // Generate unique filename
    $extension = match($mimeType) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        default => 'jpg'
    };
    
    $filename = 'post_' . uniqid() . '_' . time() . '.' . $extension;
    
    // Get uploads path (root/uploads/ not public/uploads/)
    $fullUploadPath = dirname(__DIR__) . '/' . rtrim($targetDir, '/');
    
    // Create directory if it doesn't exist
    if (!is_dir($fullUploadPath)) {
        if (!mkdir($fullUploadPath, 0755, true)) {
            flash('error', 'Cannot create uploads directory.');
            return false;
        }
    }
    
    // Check if directory is writable
    if (!is_writable($fullUploadPath)) {
        flash('error', 'Uploads directory is not writable.');
        return false;
    }
    
    $destination = $fullUploadPath . '/' . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        flash('error', 'Failed to save image.');
        return false;
    }
    
    // Delete old image if it exists and is different
    if ($currentImage && $currentImage !== $filename) {
        $oldFilePath = $fullUploadPath . '/' . $currentImage;
        if (file_exists($oldFilePath)) {
            @unlink($oldFilePath);
        }
    }
    
    return $filename;
}

/* ─────────────────────────────
   DATABASE CONNECTION
───────────────────────────── */

function db_connection(): PDO
{
    return Database::connection();
}

/* ─────────────────────────────
   AUTO-START SESSION
───────────────────────────── */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
