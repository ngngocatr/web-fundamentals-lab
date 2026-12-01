<?php

declare(strict_types=1);

session_start();

const DB_FILE = __DIR__ . '/data/lab.sqlite';

function db(): PDO
{
    static $database;

    if ($database instanceof PDO) {
        return $database;
    }

    $database = new PDO('sqlite:' . DB_FILE);
    $database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $database->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $database->exec('PRAGMA foreign_keys = ON');
    $database->exec(
        'CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            email TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'
    );

    return $database;
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $statement = db()->prepare('SELECT id, username, email FROM users WHERE id = ?');
    $statement->execute([$_SESSION['user_id']]);
    $user = $statement->fetch();

    return $user ?: null;
}

function require_login(): array
{
    $user = current_user();

    if (!$user) {
        header('Location: /login.php');
        exit;
    }

    return $user;
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function request_headers_for_lab(): array
{
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $safe = [];

    foreach ($headers as $name => $value) {
        if (strtolower($name) === 'cookie') {
            $safe[$name] = '[browser cookie attached]';
            continue;
        }

        $safe[$name] = $value;
    }

    return $safe;
}
