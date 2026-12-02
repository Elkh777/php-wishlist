<?php

function connectDatabase(): PDO
{
    $localConfig = __DIR__ . '/config.local.php';
    $config = require is_file($localConfig) ? $localConfig : __DIR__ . '/config.php';

    return new PDO($config['dsn'], $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
