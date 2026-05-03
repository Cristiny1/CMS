<?php  
declare(strict_types=1);  

namespace Controllers;  

use Core\Controller; 
use Models\Category; 
use Models\Post;  

class PostController extends Controller {     
    private Post $posts;     
    private Category $categories;     
    
    public function __construct()     
    {         
        $this->posts = new Post();         
        $this->categories = new Category();     
    }     
    
    public function index(): void     
    {         
        $page = max(1, (int) ($_GET['page'] ?? 1));         
        $search = trim($_GET['q'] ?? '');         
        $perPage = (int) app_config('per_page', 6);         
        $user = auth_user();         
        $result = $this->posts->paginateForUser((int) $user['id'], is_admin(), $page, $perPage, $search);         
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));         
        
        $this->view('posts/index', [             
            'title' => 'Manage Posts',             
            'posts' => $result['data'],             
            'search' => $search,             
            'pagination' => paginate_links($page, $totalPages, 'posts', ['q' => $search]),         
        ]);     
    }     
    
    public function create(): void     
    {         
        $this->view('posts/create', [             
            'title' => 'Create Post',             
            'categories' => $this->categories->all(),         
        ]);         
        clear_old();     
    }     
    
    public function store(): void     
    {         
        verify_csrf();          
        $data = $this->validatedPostData();         
        if (isset($data['redirect'])) {             
            redirect($data['redirect']);         
        }          
        $this->posts->create($data);         
        clear_old();         
        flash('success', 'Post created successfully.');         
        redirect('posts');     
    }     
    
    public function edit(string $id): void     
    {         
        $post = $this->posts->find((int) $id);         
        if (! $post || ! $this->canManage($post)) {             
            flash('error', 'Post not found or access denied.');             
            redirect('posts');         
        }          
        
        $this->view('posts/edit', [             
            'title' => 'Edit Post',             
            'post' => $post,             
            'categories' => $this->categories->all(),         
        ]);         
        clear_old();     
    }     
    
    public function update(string $id): void     
    {         
        verify_csrf();          
        $post = $this->posts->find((int) $id);         
        if (! $post || ! $this->canManage($post)) {             
            flash('error', 'Post not found or access denied.');             
            redirect('posts');         
        }          
        $data = $this->validatedPostData((int) $id, $post['image']);         
        if (isset($data['redirect'])) {             
            redirect($data['redirect']);         
        }          
        $this->posts->update((int) $id, $data);         
        clear_old();         
        flash('success', 'Post updated successfully.');         
        redirect('posts');     
    }     
    
    public function delete(string $id): void     
    {         
        verify_csrf();          
        $post = $this->posts->find((int) $id);         
        if (! $post || ! $this->canManage($post)) {             
            flash('error', 'Post not found or access denied.');             
            redirect('posts');         
        }          
        
        // Delete associated image
        if (!empty($post['image'])) {
            $uploadPath = rtrim(app_config('uploads_path'), DIRECTORY_SEPARATOR);
            $imagePath = $uploadPath . DIRECTORY_SEPARATOR . $post['image'];
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }
        
        $this->posts->delete((int) $id);         
        flash('success', 'Post deleted successfully.');         
        redirect('posts');     
    }     
    
    private function canManage(array $post): bool     
    {         
        return is_admin() || (int) $post['user_id'] === (int) auth_user()['id'];     
    }     
    
    private function validatedPostData(?int $ignoreId = null, ?string $currentImage = null): array     
    {         
        $title = trim($_POST['title'] ?? '');         
        $slug = trim($_POST['slug'] ?? '');         
        $content = trim($_POST['content'] ?? '');         
        $categoryId = (int) ($_POST['category_id'] ?? 0);         
        
        set_old([             
            'title' => $title,             
            'slug' => $slug,             
            'content' => $content,             
            'category_id' => $categoryId,         
        ]);         
        
        if ($title === '' || $content === '' || $categoryId <= 0) {             
            flash('error', 'Title, content, and category are required.');             
            return ['redirect' => $ignoreId ? 'posts/' . $ignoreId . '/edit' : 'posts/create'];         
        }         
        
        $slug = $slug !== '' ? slugify($slug) : slugify($title);         
        if ($this->posts->slugExists($slug, $ignoreId)) {             
            flash('error', 'Slug already exists. Please choose another.');             
            return ['redirect' => $ignoreId ? 'posts/' . $ignoreId . '/edit' : 'posts/create'];         
        }         
        
        $category = $this->categories->find($categoryId);         
        if (! $category) {             
            flash('error', 'Selected category is invalid.');             
            return ['redirect' => $ignoreId ? 'posts/' . $ignoreId . '/edit' : 'posts/create'];         
        }         
        
        $image = $this->handleImageUpload($currentImage);         
        if ($image === false) {             
            return ['redirect' => $ignoreId ? 'posts/' . $ignoreId . '/edit' : 'posts/create'];         
        }         
        
        return [             
            'user_id' => (int) auth_user()['id'],             
            'category_id' => $categoryId,             
            'title' => $title,             
            'slug' => $slug,             
            'content' => $content,             
            'image' => $image,         
        ];     
    }     
    
    private function handleImageUpload(?string $currentImage = null): string|false|null
    {
        // Check if remove is requested
        if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
            if ($currentImage) {
                $uploadPath = rtrim(app_config('uploads_path'), DIRECTORY_SEPARATOR);
                $oldFilePath = $uploadPath . DIRECTORY_SEPARATOR . $currentImage;
                if (file_exists($oldFilePath)) {
                    @unlink($oldFilePath);
                }
            }
            return null;
        }
        
        // Check if file was uploaded
        if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
            return $currentImage;
        }
        
        // Check for upload errors
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors = [
                UPLOAD_ERR_INI_SIZE => 'File too large (server limit)',
                UPLOAD_ERR_FORM_SIZE => 'File too large (form limit)',
                UPLOAD_ERR_PARTIAL => 'File only partially uploaded',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file',
                UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
            ];
            $errorMsg = $errors[$_FILES['image']['error']] ?? 'Unknown upload error';
            flash('error', 'Image upload failed: ' . $errorMsg);
            return false;
        }
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes, true)) {
            flash('error', 'Only JPG, PNG, GIF, and WEBP images are allowed.');
            return false;
        }
        
        // Validate file size (max 5MB)
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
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
        
        // Get uploads path
        $uploadPath = rtrim(app_config('uploads_path'), DIRECTORY_SEPARATOR);
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadPath)) {
            if (!mkdir($uploadPath, 0755, true)) {
                flash('error', 'Cannot create uploads directory. Please check permissions.');
                return false;
            }
        }
        
        // Check if directory is writable
        if (!is_writable($uploadPath)) {
            flash('error', 'Uploads directory is not writable. Please check permissions.');
            return false;
        }
        
        $destination = $uploadPath . DIRECTORY_SEPARATOR . $filename;
        
        // Move uploaded file
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            flash('error', 'Failed to save image. Please check directory permissions.');
            return false;
        }
        
        // Delete old image if it exists and is different
        if ($currentImage && $currentImage !== $filename) {
            $oldFilePath = $uploadPath . DIRECTORY_SEPARATOR . $currentImage;
            if (file_exists($oldFilePath)) {
                @unlink($oldFilePath);
            }
        }
        
        return $filename;
    }
}