<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?> · Список желаний</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php"><span aria-hidden="true">✦</span> Список желаний</a>
        <?php if ($currentUserName !== null): ?>
            <nav aria-label="Основное меню">
                <a href="index.php">Мои желания</a>
                <a href="index.php?page=people">Пользователи</a>
            </nav>
            <form method="post" action="index.php?page=logout">
                <input type="hidden" name="csrf" value="<?= escape($token) ?>">
                <button class="button secondary" type="submit">Выйти</button>
            </form>
        <?php endif; ?>
    </div>
</header>
<main class="container">
    <?php if ($flash): ?>
        <p class="notice" role="status"><?= escape($flash) ?></p>
    <?php endif; ?>
