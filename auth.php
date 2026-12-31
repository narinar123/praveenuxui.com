<?php
/**
 * auth.php — Authentication logic for Praveen's Portfolio Admin
 */
if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $isHttps, 'path' => '/']);
    session_start();
}

// Define Admin credentials (Super Admin)
define('ADMIN_USER', 'admin');

function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_login() {
    // Skip login check during static site build (CLI mode)
    if (php_sapi_name() === 'cli') {
        return;
    }
    if (!is_logged_in()) {
        header("Location: /login");
        exit();
    }
}
function auth_admin_user(): string {
    $v = getenv('ADMIN_USER');
    return ($v !== false && $v !== '') ? $v : (defined('ADMIN_USER') ? ADMIN_USER : 'admin');
}
function auth_verify_password(string $password): bool {
    $hash = getenv('ADMIN_PASS_HASH');
    if ($hash === false || $hash === '') {
        $hf = __DIR__ . '/data/admin_pass_hash';
        if (is_file($hf)) $hash = trim((string)file_get_contents($hf));
    }
    return ($hash !== false && $hash !== '') && password_verify($password, $hash);
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(?string $token): bool {
    if (empty($_SESSION['csrf_token']) || !is_string($token)) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}
