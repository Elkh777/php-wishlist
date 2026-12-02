<div class="page-heading">
    <div>
        <?php if (!$data['own']): ?><a href="index.php?page=people">К списку пользователей</a><?php endif; ?>
        <h1><?= $data['own'] ? 'Мои желания' : 'Желания пользователя ' . escape($data['name']) ?></h1>
    </div>
    <?php if ($data['own']): ?>
        <a class="button primary" href="index.php?page=create">Добавить желание</a>
    <?php endif; ?>
</div>
<?php if (!$data['wishes']): ?>
    <p class="panel">В списке пока нет желаний.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($data['wishes'] as $wish): ?>
            <article class="panel wish">
                <h2><?= escape($wish['title']) ?></h2>
                <?php if ($wish['description'] !== ''): ?>
                    <p class="description"><?= escape($wish['description']) ?></p>
                <?php endif; ?>
                <p class="muted"><time datetime="<?= escape(str_replace(' ', 'T', $wish['created_at'])) ?>"><?= escape(date('d.m.Y', strtotime($wish['created_at']))) ?></time></p>
                <?php if ($data['own']): ?>
                    <div class="actions">
                        <a class="button secondary" href="index.php?page=edit&amp;id=<?= escape($wish['id']) ?>">Редактировать</a>
                        <form method="post" action="index.php?page=delete">
                            <input type="hidden" name="csrf" value="<?= escape($token) ?>">
                            <input type="hidden" name="id" value="<?= escape($wish['id']) ?>">
                            <button class="button danger" type="submit">Удалить</button>
                        </form>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
