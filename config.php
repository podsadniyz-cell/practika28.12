<?php
// Подключение к базе данных (конфигурация под OpenServer)
define('DB_HOST', 'MySQL-8.0');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'landing_ab');

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die('Ошибка подключения к базе данных. Проверьте config.php.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', '0');

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_ok(): bool { return is_string($_POST['csrf'] ?? null) && hash_equals(csrf_token(), $_POST['csrf']); }
function log_event(PDO $pdo, string $type, string $info = ''): void
{
    $pdo->prepare('INSERT INTO events (type, info, ip) VALUES (?, ?, ?)')
        ->execute([$type, $info, $_SERVER['REMOTE_ADDR'] ?? '']);
}
