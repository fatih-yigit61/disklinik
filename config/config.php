<?php
// UTF-8 zorla — Türkçe karakter bozulmasını önler
if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 0);

define('SITE_URL', 'http://localhost:8080/');
define('SITE_NAME', 'Premium Dental Clinic');
define('SITE_EMAIL', 'info@dentalclinic.com');
define('SITE_PHONE', '+90 555 123 45 67');
define('SITE_ADDRESS', 'Bağcılar Mah. Sağlık Cad. No:12, İstanbul');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5242880);

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[0-9\s\+\-\(\)]{10,20}$/', $phone);
}

function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: " . SITE_URL . "admin/login.php");
        exit();
    }
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
