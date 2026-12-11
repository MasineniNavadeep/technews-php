<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
define('APP_PATH', dirname(__DIR__));
define('PROJECT_PATH', dirname(__DIR__, 2));
define('BASE_URL', '/mysite/Technews_php/public');

$db = require APP_PATH . '/config/database.php';
$dsn = "mysql:host={$db['host']};dbname={$db['database']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['username'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit('Invalid security token. Go back and try again.');
    }
}
function is_logged_in(): bool {
    return !empty($_SESSION['user']);
}
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: ' . url('login.php'));
        exit;
    }
}
function require_admin(): void {
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Access denied. Administrator permission is required.');
    }
}
