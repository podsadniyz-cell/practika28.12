<?php
require_once __DIR__ . '/auth.php';
require_login();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['logo'])) {
    $file = $_FILES['logo'];
    $info = is_uploaded_file($file['tmp_name']) ? getimagesize($file['tmp_name']) : false;
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'];

    if (!csrf_ok() || $file['error'] !== UPLOAD_ERR_OK) {
        $message = 'Ошибка при загрузке файла.';
    } elseif (!$info || !isset($types[$info[2]])) {
        $message = 'Допустимы только файлы JPEG и PNG.';
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $message = 'Размер файла не должен превышать 2 МБ.';
    } else {
        // расширение берём из содержимого файла, а не из его имени
        array_map('unlink', glob(__DIR__ . '/uploads/logo.*'));
        $ok = move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/logo.' . $types[$info[2]]);
        $message = $ok ? 'Логотип загружен и показан на сайте.' : 'Не удалось сохранить файл.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Загрузка логотипа</title><link rel="stylesheet" href="style.css"></head>
<body>
<main class="admin-panel">
    <h1>Загрузка логотипа</h1>
    <?php if ($message): ?><p><?= $message ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="file" name="logo" accept="image/jpeg,image/png" required>
        <button type="submit">Загрузить</button>
    </form>
    <p><a href="admin.php">← Назад в панель</a></p>
</main>
</body>
</html>
