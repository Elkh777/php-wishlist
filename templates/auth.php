<section class="panel auth-panel">
    <h1><?= escape($title) ?></h1>
    <?php if ($data['error']): ?>
        <p class="error" role="alert"><?= escape($data['error']) ?></p>
    <?php endif; ?>
    <form class="stack" method="post" action="index.php?page=<?= $data['is_register'] ? 'register' : 'login' ?>">
        <input type="hidden" name="csrf" value="<?= escape($token) ?>">
        <?php if ($data['is_register']): ?>
            <label>Имя в списке
                <input name="display_name" value="<?= escape($data['name']) ?>" maxlength="80" autocomplete="nickname" required>
            </label>
        <?php endif; ?>
        <label>Email
            <input name="email" type="email" value="<?= escape($data['email']) ?>" maxlength="254" autocomplete="email" required>
        </label>
        <label>Пароль
            <input name="password" type="password" autocomplete="<?= $data['is_register'] ? 'new-password' : 'current-password' ?>" required>
        </label>
        <?php if ($data['is_register']): ?>
            <label>Повтори пароль
                <input name="password_confirmation" type="password" autocomplete="new-password" required>
            </label>
        <?php endif; ?>
        <button class="button primary" type="submit"><?= $data['is_register'] ? 'Создать аккаунт' : 'Войти' ?></button>
    </form>
    <?php if ($data['is_register']): ?>
        <p>Уже есть аккаунт? <a href="index.php?page=login">Войти</a></p>
    <?php else: ?>
        <p>Нет аккаунта? <a href="index.php?page=register">Зарегистрироваться</a></p>
    <?php endif; ?>
</section>
