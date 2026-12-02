<?php

$isRegister = $page === 'register';
$name = trim(field($_POST, 'display_name'));
$email = strtolower(trim(field($_POST, 'email')));
$errorMessage = '';

if ($isPost) {
    $password = field($_POST, 'password');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errorMessage = 'Укажи корректный email.';
    } elseif ($isRegister) {
        if ($name === '' || textLength($name) > 80) {
            $errorMessage = 'Имя должно содержать от 1 до 80 символов.';
        } elseif (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
            $errorMessage = 'Пароль должен содержать от 8 до 72 байт.';
        } elseif ($password !== field($_POST, 'password_confirmation')) {
            $errorMessage = 'Пароли не совпадают.';
        } else {
            $db = connectDatabase();
            try {
                createUser($db, $name, $email, password_hash($password, PASSWORD_DEFAULT));
                $_SESSION['flash'] = 'Аккаунт создан. Теперь можно войти.';
                redirect('index.php?page=login');
            } catch (PDOException $error) {
                if ($error->getCode() !== '23000') {
                    throw $error;
                }
                $errorMessage = 'Этот email уже зарегистрирован.';
            }
        }
    } else {
        $user = findUserByEmail(connectDatabase(), $email);
        if ($user && strlen($password) <= 72 && strpos($password, "\0") === false
            && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION = [
                'user_id' => (int) $user['id'],
                'user_name' => $user['display_name'],
                'csrf' => bin2hex(random_bytes(32)),
            ];
            redirect('index.php');
        }
        $errorMessage = 'Неверный email или пароль.';
    }
}

render($isRegister ? 'Регистрация' : 'Вход', 'auth', [
    'is_register' => $isRegister,
    'name' => $name,
    'email' => $email,
    'error' => $errorMessage,
]);
