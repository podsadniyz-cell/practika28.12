<?php
require_once __DIR__ . '/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $q = $pdo->prepare("SELECT COUNT(*) FROM events WHERE type = 'login_fail' AND ip = ? AND created_at > NOW() - INTERVAL 5 MINUTE");
    $q->execute([$_SERVER['REMOTE_ADDR'] ?? '']);
    $blocked = $q->fetchColumn() >= 5;

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if (!$blocked && csrf_ok() && $user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['last_seen'] = time();
        log_event($pdo, 'login', $user['username']);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $user['username'];
        header('Location: admin.php');
        exit;
    }
    if (!$blocked) log_event($pdo, 'login_fail', substr($username, 0, 50));
    $error = $blocked ? 'Слишком много попыток. Подождите 5 минут.' : 'Неверный логин или пароль.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Вход в административную панель</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="admin-login">
    <h1>Вход в административную панель</h1>
    <?php if ($error): ?><p class="form-errors"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Логин <input type="text" name="username" required></label>
        <label>Пароль <input type="password" name="password" required></label>
        <button type="submit">Войти</button>
    </form>
</main>
</body>
</html>
