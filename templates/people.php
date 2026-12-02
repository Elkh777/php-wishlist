<h1>Пользователи</h1>
<?php if (!$data['users']): ?>
    <p class="panel">Других пользователей пока нет.</p>
<?php else: ?>
    <ul class="people panel">
        <?php foreach ($data['users'] as $person): ?>
            <li><a href="index.php?page=person&amp;id=<?= escape($person['id']) ?>"><?= escape($person['display_name']) ?></a></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
