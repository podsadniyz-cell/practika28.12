<?php
require_once __DIR__ . '/auth.php';
require_login();

$file = __DIR__ . '/variants.xml';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    if (isset($_POST['delete'])) {
        $pdo->prepare('DELETE FROM leads WHERE id = ?')->execute([(int)$_POST['delete']]);
        log_event($pdo, 'delete', 'заявка ' . (int)$_POST['delete']);
    } elseif (isset($_POST['title'])) {
        $xml = simplexml_load_file($file);
        foreach ($xml->variant as $v) {
            $new = trim($_POST['title'][(string)$v['id']] ?? '');
            if ($new !== '') $v->title = $new;
        }
        $xml->asXML($file);
        log_event($pdo, 'content', 'изменены заголовки');
    }
    header('Location: admin.php');
    exit;
}

$search = trim($_GET['q'] ?? '');
$filter = in_array($_GET['v'] ?? '', ['A', 'B'], true) ? $_GET['v'] : '';
$q = $pdo->prepare('SELECT * FROM leads WHERE (name LIKE ? OR email LIKE ?) AND (? = \'\' OR variant = ?) ORDER BY created_at DESC');
$q->execute(["%$search%", "%$search%", $filter, $filter]);
$leads = $q->fetchAll();
$events = $pdo->query('SELECT * FROM events ORDER BY id DESC LIMIT 15')->fetchAll();
$stats = $pdo->query('SELECT * FROM ab_stats')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Административная панель</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="admin-panel">
    <div class="admin-header">
        <h1>Административная панель</h1>
        <a href="logout.php">Выйти</a>
    </div>

    <h2>Статистика A/B-тестирования</h2>
    <table class="admin-table">
        <tr><th>Вариант</th><th>Показы</th><th>Конверсии</th><th>Конверсия, %</th></tr>
        <?php foreach ($stats as $s):
            $rate = $s['impressions'] > 0 ? round($s['conversions'] / $s['impressions'] * 100, 1) : 0;
        ?>
        <tr>
            <td><?= htmlspecialchars($s['variant']) ?></td>
            <td><?= (int)$s['impressions'] ?></td>
            <td><?= (int)$s['conversions'] ?></td>
            <td><?= $rate ?>%</td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Заголовки вариантов</h2>
    <form method="post">
        <?= csrf_field() ?>
        <?php foreach (simplexml_load_file($file)->variant as $v): ?>
        <p><?= e($v['id']) ?>: <input name="title[<?= e($v['id']) ?>]" value="<?= e($v->title) ?>" size="60"></p>
        <?php endforeach; ?>
        <button>Сохранить</button>
    </form>

    <form method="get">
        <input name="q" value="<?= e($search) ?>" placeholder="Имя или email">
        <select name="v"><option value="">Все варианты</option><?php foreach (['A','B'] as $o): ?><option <?= $filter === $o ? 'selected' : '' ?>><?= $o ?></option><?php endforeach; ?></select>
        <button>Найти</button>
    </form>

    <h2>Заявки (<?= count($leads) ?>)</h2>
    <table class="admin-table">
        <tr><th>ID</th><th>Имя</th><th>Email</th><th>Телефон</th><th>Вариант</th><th>Дата</th><th></th></tr>
        <?php foreach ($leads as $l): ?>
        <tr>
            <td><?= (int)$l['id'] ?></td>
            <td><?= htmlspecialchars($l['name']) ?></td>
            <td><?= htmlspecialchars($l['email']) ?></td>
            <td><?= htmlspecialchars($l['phone'] ?? '—') ?></td>
            <td><?= htmlspecialchars($l['variant']) ?></td>
            <td><?= htmlspecialchars($l['created_at']) ?></td>
            <td><form method="post"><?= csrf_field() ?><button name="delete" value="<?= (int)$l['id'] ?>">Удалить</button></form></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Журнал событий</h2>
    <table class="admin-table">
        <?php foreach ($events as $ev): ?>
        <tr><td><?= e($ev['created_at']) ?></td><td><?= e($ev['type']) ?></td><td><?= e($ev['info']) ?></td></tr>
        <?php endforeach; ?>
    </table>

    <p><a href="upload_logo.php">Загрузить логотип</a></p>
</main>
</body>
</html>
