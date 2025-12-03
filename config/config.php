<?php
/**
 * File Konfigurasi Utama Zenergy Kos
 * Berisi konstanta dan pengaturan global aplikasi
 */

// Mencegah direct access
defined('APP_ACCESS') or define('APP_ACCESS', true);

// =============================================
// DATABASE CONFIGURATION
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'zenergy_kos');

// =============================================
// APPLICATION CONFIGURATION
// =============================================
define('BASE_URL', 'http://localhost/zenergy-kos');
define('APP_NAME', 'Zenergy Kos');
define('APP_VERSION', '1.0.0');

// =============================================
// PATH CONFIGURATION
// =============================================
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('UPLOAD_RUMAH_PATH', UPLOAD_PATH . '/rumah');
define('UPLOAD_PROFIL_PATH', UPLOAD_PATH . '/profil');

// =============================================
// URL PATHS
// =============================================
define('ASSETS_URL', BASE_URL . '/public');
define('CSS_URL', ASSETS_URL . '/css');
define('JS_URL', ASSETS_URL . '/js');
define('IMG_URL', ASSETS_URL . '/images');
define('UPLOAD_URL', ASSETS_URL . '/uploads');
define('UPLOAD_RUMAH_URL', UPLOAD_URL . '/rumah');
define('UPLOAD_PROFIL_URL', UPLOAD_URL . '/profil');

// =============================================
// SESSION CONFIGURATION
// =============================================
define('SESSION_NAME', 'zenergy_session');
define('SESSION_LIFETIME', 7200); // 2 jam dalam detik

// =============================================
// FILE UPLOAD CONFIGURATION
// =============================================
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB dalam bytes
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'webp']);

// =============================================
// TIMEZONE CONFIGURATION
// =============================================
date_default_timezone_set('Asia/Jakarta');

// =============================================
// ERROR REPORTING (ubah untuk production)
// =============================================
// Development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Production (uncomment untuk production)
// error_reporting(0);
// ini_set('display_errors', 0);
// ini_set('log_errors', 1);
// ini_set('error_log', ROOT_PATH . '/logs/error.log');

// =============================================
// SECURITY CONFIGURATION
// =============================================
define('PASSWORD_MIN_LENGTH', 6);
define('HASH_ALGO', PASSWORD_BCRYPT);

// =============================================
// PAGINATION CONFIGURATION
// =============================================
define('ITEMS_PER_PAGE', 10);

// =============================================
// STATUS THRESHOLD (untuk badge warna)
// =============================================
define('STATUS_HEMAT_MAX', 70); // < 70% = Hemat (hijau)
define('STATUS_NORMAL_MAX', 90); // 70-90% = Normal (orange)
// > 90% = Mendekati Batas (merah)

// =============================================
// HELPER FUNCTIONS
// =============================================

/**
 * Fungsi untuk redirect
 * @param string $path
 */
function redirect($path = '') {
    $url = BASE_URL . '/' . ltrim($path, '/');
    header("Location: $url");
    exit;
}

/**
 * Fungsi untuk mengecek apakah user sudah login
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['id_pengguna']);
}

/**
 * Fungsi untuk mengecek role user
 * @param string $role
 * @return bool
 */
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Fungsi untuk memaksa login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('auth/login');
    }
}

/**
 * Fungsi untuk memaksa role tertentu
 * @param string $role
 */
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        redirect('error/unauthorized');
    }
}

/**
 * Fungsi untuk sanitasi input
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Fungsi untuk validasi email
 * @param string $email
 * @return bool
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Fungsi untuk format rupiah
 * @param float $angka
 * @return string
 */
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Fungsi untuk format desimal (untuk kWh)
 * @param float $angka
 * @param int $desimal
 * @return string
 */
function formatDesimal($angka, $desimal = 1) {
    return number_format($angka, $desimal, ',', '.');
}

/**
 * Fungsi untuk mendapatkan status badge berdasarkan persentase
 * @param float $persentase
 * @return array ['text' => string, 'color' => string, 'class' => string]
 */
function getStatusBadge($persentase) {
    if ($persentase < STATUS_HEMAT_MAX) {
        return [
            'text' => 'Hemat',
            'color' => 'green',
            'class' => 'badge-success'
        ];
    } elseif ($persentase >= STATUS_HEMAT_MAX && $persentase < STATUS_NORMAL_MAX) {
        return [
            'text' => 'Normal',
            'color' => 'orange',
            'class' => 'badge-warning'
        ];
    } else {
        return [
            'text' => 'Mendekati Batas',
            'color' => 'red',
            'class' => 'badge-danger'
        ];
    }
}

/**
 * Fungsi untuk mendapatkan class progress bar
 * @param float $persentase
 * @return string
 */
function getProgressClass($persentase) {
    if ($persentase < STATUS_HEMAT_MAX) {
        return 'progress-bar-green';
    } elseif ($persentase >= STATUS_HEMAT_MAX && $persentase < STATUS_NORMAL_MAX) {
        return 'progress-bar-orange';
    } else {
        return 'progress-bar-red';
    }
}

/**
 * Fungsi untuk mendapatkan nama bulan dalam Bahasa Indonesia
 * @param int $bulan
 * @return string
 */
function getNamaBulan($bulan) {
    $bulan_array = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    return $bulan_array[$bulan] ?? '';
}

/**
 * Fungsi untuk mendapatkan range tanggal minggu
 * @param int $minggu
 * @param int $bulan
 * @param int $tahun
 * @return array ['start' => string, 'end' => string, 'text' => string]
 */
function getMingguDateRange($minggu, $bulan, $tahun) {
    $start_day = ($minggu - 1) * 7 + 1;
    $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
    $end_day = min($minggu * 7, $jumlah_hari);
    
    $start_date = sprintf('%04d-%02d-%02d', $tahun, $bulan, $start_day);
    $end_date = sprintf('%04d-%02d-%02d', $tahun, $bulan, $end_day);
    
    $nama_bulan = getNamaBulan($bulan);
    $text = "$start_day-$end_day $nama_bulan $tahun";
    
    return [
        'start' => $start_date,
        'end' => $end_date,
        'start_day' => $start_day,
        'end_day' => $end_day,
        'text' => $text
    ];
}

/**
 * Fungsi untuk set flash message
 * @param string $type (success, error, warning, info)
 * @param string $message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Fungsi untuk get dan clear flash message
 * @return array|null
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

/**
 * Fungsi untuk membuat folder jika belum ada
 * @param string $path
 * @return bool
 */
function ensureDirectoryExists($path) {
    if (!file_exists($path)) {
        return mkdir($path, 0755, true);
    }
    return true;
}

// =============================================
// CREATE UPLOAD DIRECTORIES
// =============================================
ensureDirectoryExists(UPLOAD_PATH);
ensureDirectoryExists(UPLOAD_RUMAH_PATH);
ensureDirectoryExists(UPLOAD_PROFIL_PATH);

// =============================================
// AUTOLOAD CLASSES
// =============================================
spl_autoload_register(function($class) {
    // Core classes
    $core_file = APP_PATH . '/core/' . $class . '.php';
    if (file_exists($core_file)) {
        require_once $core_file;
        return;
    }
    
    // Model classes
    $model_file = APP_PATH . '/models/' . $class . '.php';
    if (file_exists($model_file)) {
        require_once $model_file;
        return;
    }
    
    // Controller classes
    $controller_file = APP_PATH . '/controllers/' . $class . '.php';
    if (file_exists($controller_file)) {
        require_once $controller_file;
        return;
    }
});