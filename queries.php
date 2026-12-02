<?php

function createUser(PDO $db, string $name, string $email, string $hash): void
{
    $query = $db->prepare('INSERT INTO users (display_name, email, password_hash) VALUES (?, ?, ?)');
    $query->execute([$name, $email, $hash]);
}

function findUserByEmail(PDO $db, string $email): ?array
{
    $query = $db->prepare('SELECT id, display_name, password_hash FROM users WHERE email = ?');
    $query->execute([$email]);
    return $query->fetch() ?: null;
}

function findUser(PDO $db, int $id): ?array
{
    $query = $db->prepare('SELECT id, display_name FROM users WHERE id = ?');
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

function listOtherUsers(PDO $db, int $id): array
{
    $query = $db->prepare('SELECT id, display_name FROM users WHERE id <> ? ORDER BY display_name, id');
    $query->execute([$id]);
    return $query->fetchAll();
}

function listWishes(PDO $db, int $userId): array
{
    $query = $db->prepare('SELECT id, title, description, created_at FROM wishes WHERE user_id = ? ORDER BY id DESC');
    $query->execute([$userId]);
    return $query->fetchAll();
}

function findOwnedWish(PDO $db, int $id, int $userId): ?array
{
    $query = $db->prepare('SELECT id, title, description FROM wishes WHERE id = ? AND user_id = ?');
    $query->execute([$id, $userId]);
    return $query->fetch() ?: null;
}

function createWish(PDO $db, int $userId, string $title, string $description): void
{
    $query = $db->prepare('INSERT INTO wishes (user_id, title, description) VALUES (?, ?, ?)');
    $query->execute([$userId, $title, $description]);
}

function updateWish(PDO $db, int $id, int $userId, string $title, string $description): void
{
    $query = $db->prepare('UPDATE wishes SET title = ?, description = ? WHERE id = ? AND user_id = ?');
    $query->execute([$title, $description, $id, $userId]);
}

function deleteWish(PDO $db, int $id, int $userId): bool
{
    $query = $db->prepare('DELETE FROM wishes WHERE id = ? AND user_id = ?');
    $query->execute([$id, $userId]);
    return $query->rowCount() === 1;
}
