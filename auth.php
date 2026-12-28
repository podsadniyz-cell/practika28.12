<?php
/**
 * Единая точка проверки доступа к административной панели
 */
require_once __DIR__ . '/config.php';

function require_login(): void
{
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: login.php');
        exit;
    }
    if (time() - ($_SESSION['last_seen'] ?? 0) > 900) { // 15 минут бездействия
        $_SESSION = [];
        header('Location: login.php');
        exit;
    }
    $_SESSION['last_seen'] = time();
}
