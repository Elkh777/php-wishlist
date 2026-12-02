<?php

if ($page === 'wishes' && !$isPost) {
    render('Мои желания', 'wishes', [
        'own' => true,
        'wishes' => listWishes($db, $userId),
    ]);
} elseif ($page === 'people' && !$isPost) {
    render('Пользователи', 'people', ['users' => listOtherUsers($db, $userId)]);
} elseif ($page === 'person' && !$isPost) {
    $profile = findUser($db, positiveId($_GET, 'id'));
    if (!$profile) {
        showError(404, 'Пользователь не найден.');
        return;
    }
    render('Желания пользователя', 'wishes', [
        'own' => false,
        'name' => $profile['display_name'],
        'wishes' => listWishes($db, (int) $profile['id']),
    ]);
} elseif ($page === 'delete' && $isPost) {
    if (!deleteWish($db, positiveId($_POST, 'id'), $userId)) {
        showError(404, 'Запись не найдена или недоступна.');
        return;
    }
    $_SESSION['flash'] = 'Желание удалено.';
    redirect('index.php');
} elseif ($page === 'create' || $page === 'edit') {
    $editing = $page === 'edit';
    $id = $editing ? positiveId($_GET, 'id') : 0;
    $wish = $editing ? findOwnedWish($db, $id, $userId) : ['title' => '', 'description' => ''];
    if (!$wish) {
        showError(404, 'Запись не найдена или недоступна.');
        return;
    }

    $errorMessage = '';
    if ($isPost) {
        $wish['title'] = trim(field($_POST, 'title'));
        $wish['description'] = trim(field($_POST, 'description'));

        if ($wish['title'] === '' || textLength($wish['title']) > 120) {
            $errorMessage = 'В названии должно быть от 1 до 120 символов.';
        } elseif (textLength($wish['description']) > 1000) {
            $errorMessage = 'Описание должно быть не длиннее 1000 символов.';
        } else {
            if ($editing) {
                updateWish($db, $id, $userId, $wish['title'], $wish['description']);
                $_SESSION['flash'] = 'Изменения сохранены.';
            } else {
                createWish($db, $userId, $wish['title'], $wish['description']);
                $_SESSION['flash'] = 'Желание добавлено.';
            }
            redirect('index.php');
        }
    }
    render($editing ? 'Редактировать желание' : 'Новое желание', 'wish_form', [
        'id' => $id,
        'wish' => $wish,
        'error' => $errorMessage,
    ]);
} else {
    showError(404, 'Такой страницы нет.');
}
