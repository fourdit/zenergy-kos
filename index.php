<?php
/**
 * Index.php - Router Utama Aplikasi Zenergy Kos
 * Simple MVC Routing System
 */

// Start session
session_start();

// Define konstanta untuk keamanan
define('APP_ACCESS', true);

// Load konfigurasi
require_once 'config/config.php';

// Default controller dan method
$controller = 'AuthController';
$method = 'login';
$params = [];

// Parse URL
if (isset($_GET['url'])) {
    $url = rtrim($_GET['url'], '/');
    $url = filter_var($url, FILTER_SANITIZE_URL);
    $url = explode('/', $url);
    
    // Controller (capitalize first letter + "Controller")
    if (isset($url[0]) && !empty($url[0])) {
        $controllerName = ucfirst($url[0]) . 'Controller';
        $controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            $controller = $controllerName;
        }
    }
    
    // Method
    if (isset($url[1]) && !empty($url[1])) {
        $method = $url[1];
    }
    
    // Parameters (mulai dari index 2)
    $params = array_slice($url, 2);
}

// Debug (uncomment untuk debugging)
// echo "Controller: $controller<br>";
// echo "Method: $method<br>";
// echo "Params: " . print_r($params, true) . "<br>";
// exit;

// Load controller
$controllerFile = APP_PATH . '/controllers/' . $controller . '.php';

if (!file_exists($controllerFile)) {
    die("Controller tidak ditemukan: $controller");
}

require_once $controllerFile;

// Instantiate controller
$controllerObj = new $controller();

// Call method dengan params
if (!method_exists($controllerObj, $method)) {
    die("Method tidak ditemukan: $method");
}

call_user_func_array([$controllerObj, $method], $params);