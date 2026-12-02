<?php

function escape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $data, string $name): string
{
    return isset($data[$name]) && is_string($data[$name]) ? $data[$name] : '';
}

function positiveId(array $data, string $name): int
{
    $id = filter_var(field($data, $name), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : $id;
}

function textLength(string $value): int
{
    $length = preg_match_all('/./us', $value);
    return $length === false ? PHP_INT_MAX : $length;
}

function redirect(string $location): void
{
    header('Location: ' . $location, true, 303);
    exit;
}

function render(string $title, string $view, array $data = []): void
{
    $currentUserName = $_SESSION['user_name'] ?? null;
    $token = $_SESSION['csrf'];
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    require __DIR__ . '/templates/header.php';
    require __DIR__ . '/templates/' . $view . '.php';
    require __DIR__ . '/templates/footer.php';
}

function showError(int $status, string $message): void
{
    http_response_code($status);
    render('Ошибка', 'error', ['message' => $message]);
}
