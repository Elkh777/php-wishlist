<?php

require __DIR__ . '/database.php';
require __DIR__ . '/queries.php';
require __DIR__ . '/helpers.php';

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');

if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$page = field($_GET, 'page') ?: 'wishes';
$method = $_SERVER['REQUEST_METHOD'];
$isPost = $method === 'POST';
$userId = $_SESSION['user_id'] ?? 0;

if ($method !== 'GET' && !$isPost) {
    header('Allow: GET, POST');
    showError(405, 'Этот метод запроса не поддерживается.');
    exit;
}

if ($isPost && !hash_equals($_SESSION['csrf'], field($_POST, 'csrf'))) {
    showError(403, 'Форма устарела. Открой страницу заново и повтори действие.');
    exit;
}

try {
    if ($page === 'login' || $page === 'register') {
        if ($userId) {
            redirect('index.php');
        }
        require __DIR__ . '/auth.php';
    } elseif (!$userId) {
        redirect('index.php?page=login');
    } elseif ($page === 'logout' && $isPost) {
        $_SESSION = [];
        session_regenerate_id(true);
        redirect('index.php?page=login');
    } elseif (in_array($page, ['wishes', 'people', 'person', 'edit', 'create', 'delete'], true)) {
        $db = connectDatabase();
        require __DIR__ . '/wish_actions.php';
    } else {
        showError(404, 'Такой страницы нет.');
    }
} catch (PDOException $error) {
    error_log($error->getMessage());
    showError(503, 'База данных недоступна. Проверь запуск MySQL, импорт database.sql и настройки подключения.');
}
