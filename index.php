<?php
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['variant'])) {
    $_SESSION['variant'] = (mt_rand(0, 1) === 0) ? 'A' : 'B';
    $stmt = $pdo->prepare('UPDATE ab_stats SET impressions = impressions + 1 WHERE variant = :variant');
    $stmt->execute(['variant' => $_SESSION['variant']]);
}
$variant = $_SESSION['variant'];
// админ может посмотреть любой вариант: ?preview=A или ?preview=B (показ не считается)
if (!empty($_SESSION['admin_logged_in']) && in_array($_GET['preview'] ?? '', ['A', 'B'], true)) {
    $variant = $_GET['preview'];
}

$xml = simplexml_load_file(__DIR__ . '/variants.xml');
$title = $subtitle = '';
foreach ($xml->variant as $v) {
    if ((string)$v['id'] === $variant) {
        $title = (string)$v->title;
        $subtitle = (string)$v->subtitle;
        break;
    }
}

$success = isset($_GET['success']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Онлайн-курсы по IT — обучение и развитие навыков</title>
<meta name="description" content="Освойте востребованные IT-навыки на онлайн-курсе. Изучайте современные технологии, развивайтесь профессионально и оставляйте заявку на обучение.">
<link rel="stylesheet" href="style.css">
</head>
<body class="v-<?= strtolower($variant) ?>">
<header class="site-header">
    <div class="container">
        <span class="logo"><?php $logo = glob(__DIR__ . '/uploads/logo.{png,jpg}', GLOB_BRACE); if ($logo): ?><img src="uploads/<?= basename($logo[0]) ?>?v=<?= filemtime($logo[0]) ?>" alt="Логотип" height="40"><?php else: ?>IT-Курс<?php endif; ?></span>
        <nav><a href="#form">Оставить заявку</a></nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container">
            <h1><?= htmlspecialchars($title) ?></h1>
            <p class="subtitle"><?= htmlspecialchars($subtitle) ?></p>
            <img class="hero-img" src="img-<?= strtolower($variant) ?>.svg" alt="Иллюстрация курса"><br>
            <a href="#form" class="btn">Оставить заявку</a>
        </div>
    </section>

    <section class="benefits">
        <div class="container">
            <h2>Преимущества онлайн-курса</h2>
            <ul>
                <li>Практика на реальных проектах</li>
                <li>Поддержка наставника на всех этапах обучения</li>
                <li>Гибкий график занятий</li>
            </ul>
        </div>
    </section>

    <section id="form" class="lead-form">
        <div class="container">
            <h2>Оставить заявку на обучение</h2>
            <?php if ($success): ?>
                <p class="success-message">Спасибо! Заявка успешно отправлена.</p>
            <?php endif; ?>
            <form id="leadForm" action="submit.php" method="post" novalidate>
                <?= csrf_field() ?>
                <label>Имя
                    <input type="text" name="name" required>
                </label>
                <label>Email
                    <input type="email" name="email" required>
                </label>
                <label>Телефон
                    <input type="tel" name="phone">
                </label>
                <div id="formErrors" class="form-errors"></div>
                <button type="submit">Отправить заявку</button>
            </form>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container">&copy; 2026 Онлайн-курс по IT</div>
</footer>

<script src="script.js"></script>
</body>
</html>
