<?php
// config.php

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'location_service');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('BASE_URL', '/location_service_app/'); // e.g., '/app/' if app is in subfolder

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Exception $e) {
    die("DB connection failed: " . htmlspecialchars($e->getMessage()));
}

session_start();

function is_logged_in() {
    return isset($_SESSION['user']);
}
function current_user() {
    return $_SESSION['user'] ?? null;
}
function has_role($role) {
    if (!is_logged_in()) return false;
    $roles = ['user' => 1, 'admin' => 2];
    $userRole = current_user()['role'];
    if ($role === 'user') return in_array($userRole, ['user', 'admin']);
    if ($role === 'admin') return $userRole === 'admin';
    return false;
}
?>
