<section class="panel form-panel">
    <h1><?= escape($title) ?></h1>
    <?php if ($data['error']): ?>
        <p class="error" role="alert"><?= escape($data['error']) ?></p>
    <?php endif; ?>
    <form class="stack" method="post" action="index.php?page=<?= $data['id'] ? 'edit&amp;id=' . escape($data['id']) : 'create' ?>">
        <input type="hidden" name="csrf" value="<?= escape($token) ?>">
        <label>Название
            <input name="title" value="<?= escape($data['wish']['title']) ?>" maxlength="120" required>
        </label>
        <label>Описание
            <textarea name="description" rows="5" maxlength="1000"><?= escape($data['wish']['description']) ?></textarea>
        </label>
        <div class="actions">
            <button type="submit" class="button primary">Сохранить</button>
            <a class="button secondary" href="index.php">Отмена</a>
        </div>
    </form>
</section>
