<?php
/**
 * Class Controller
 * Base class untuk semua controller
 */

class Controller {
    
    /**
     * Load view
     * @param string $view
     * @param array $data
     */
    protected function view($view, $data = []) {
        // Extract data menjadi variable
        extract($data);
        
        // Check if view file exists
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View tidak ditemukan: $view");
        }
    }
    
    /**
     * Load model
     * @param string $model
     * @return object
     */
    protected function model($model) {
        $modelFile = APP_PATH . '/models/' . $model . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die("Model tidak ditemukan: $model");
        }
    }
    
    /**
     * Upload file
     * @param array $file ($_FILES['fieldname'])
     * @param string $folder (rumah/profil)
     * @return array ['success' => bool, 'filename' => string, 'error' => string]
     */
    protected function uploadFile($file, $folder = 'rumah') {
        // Validasi apakah file ada
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => false, 'error' => 'Tidak ada file yang diupload'];
        }
        
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Terjadi error saat upload file'];
        }
        
        // Validasi ukuran file
        if ($file['size'] > MAX_FILE_SIZE) {
            return ['success' => false, 'error' => 'Ukuran file terlalu besar (maksimal 5MB)'];
        }
        
        // Validasi ekstensi file
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_IMAGE_TYPES)) {
            return ['success' => false, 'error' => 'Format file tidak didukung (hanya JPG, PNG, WEBP)'];
        }
        
        // Generate unique filename
        $filename = uniqid() . '_' . time() . '.' . $ext;
        
        // Tentukan folder tujuan
        $uploadPath = UPLOAD_PATH . '/' . $folder;
        
        // Buat folder jika belum ada
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        
        $filepath = $uploadPath . '/' . $filename;
        
        // Pindahkan file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filename' => $filename];
        }
        
        return ['success' => false, 'error' => 'Gagal mengupload file'];
    }
    
    /**
     * Delete file
     * @param string $filename
     * @param string $folder
     * @return bool
     */
    protected function deleteFile($filename, $folder = 'rumah') {
        if (empty($filename)) {
            return false;
        }
        
        $filepath = UPLOAD_PATH . '/' . $folder . '/' . $filename;
        
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        
        return false;
    }
    
    /**
     * Redirect to another page
     * @param string $path
     */
    protected function redirect($path = '') {
        redirect($path);
    }
    
    /**
     * Set flash message
     * @param string $type
     * @param string $message
     */
    protected function setFlash($type, $message) {
        setFlashMessage($type, $message);
    }
    
    /**
     * Check if user is logged in, redirect if not
     */
    protected function requireLogin() {
        requireLogin();
    }
    
    /**
     * Check if user has specific role, redirect if not
     * @param string $role
     */
    protected function requireRole($role) {
        requireRole($role);
    }
    
    /**
     * Get POST data dengan sanitasi
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function post($key, $default = null) {
        return isset($_POST[$key]) ? sanitize($_POST[$key]) : $default;
    }
    
    /**
     * Get GET data dengan sanitasi
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function get($key, $default = null) {
        return isset($_GET[$key]) ? sanitize($_GET[$key]) : $default;
    }
    
    /**
     * Check if request is POST
     * @return bool
     */
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Return JSON response
     * @param array $data
     * @param int $statusCode
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}