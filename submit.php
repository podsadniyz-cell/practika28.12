<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'errors' => ['csrf' => 'Обновите страницу и попробуйте снова.']], JSON_UNESCAPED_UNICODE);
    exit;
}

$name    = trim(strip_tags($_POST['name'] ?? ''));
$email   = trim(strip_tags($_POST['email'] ?? ''));
$phone   = trim(strip_tags($_POST['phone'] ?? ''));
$variant = $_SESSION['variant'] ?? 'A'; // берём из сессии, а не из формы
$variant = ($variant === 'B') ? 'B' : 'A';

$errors = [];
if ($name === '') {
    $errors['name'] = 'Укажите имя.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Некорректный адрес email.';
}
if ($phone !== '') {
    $digits = preg_replace('/\D/', '', $phone);
    if (strlen($digits) < 10) {
        $errors['phone'] = 'Телефон должен содержать не менее 10 цифр.';
    }
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO leads (name, email, phone, variant) VALUES (:name, :email, :phone, :variant)'
    );
    $stmt->execute([
        'name'    => $name,
        'email'   => $email,
        'phone'   => $phone !== '' ? $phone : null,
        'variant' => $variant,
    ]);

    $stmt = $pdo->prepare('UPDATE ab_stats SET conversions = conversions + 1 WHERE variant = :variant');
    $stmt->execute(['variant' => $variant]);

    log_event($pdo, 'lead', 'вариант ' . $variant);

    echo json_encode(['success' => true, 'message' => 'Заявка успешно отправлена.'], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'errors' => ['general' => 'Ошибка сервера. Попробуйте позже.']], JSON_UNESCAPED_UNICODE);
}
