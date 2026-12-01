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
<<<<<<< HEAD
    $database->exec(
        'CREATE TABLE IF NOT EXISTS flag_submissions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            submitted_by_user_id INTEGER NOT NULL,
            submitted_by_username TEXT NOT NULL,
            flag_tool TEXT,
            flag_username TEXT,
            flag_value TEXT NOT NULL,
            ownership_match INTEGER NOT NULL,
            submitted_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (submitted_by_user_id) REFERENCES users(id)
        )'
    );
=======
>>>>>>> 552a87d (Initial web fundamentals lab)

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
<<<<<<< HEAD

function decode_week2_flag(string $flag): ?array
{
    if (!preg_match('/^week2\{([A-Za-z0-9+\/]+)\}$/', $flag, $matches)) {
        return null;
    }

    $encoded = $matches[1];
    $first_pass = base64_decode(str_pad($encoded, (4 - strlen($encoded) % 4) % 4, '='), true);

    if ($first_pass === false) {
        return null;
    }

    $payload = base64_decode(str_pad($first_pass, (4 - strlen($first_pass) % 4) % 4, '='), true);

    if ($payload === false || !preg_match('/^(Burp|curl)_([a-zA-Z0-9_]{3,30})_(\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2})$/', $payload, $parts)) {
        return null;
    }

    return ['tool' => $parts[1], 'username' => $parts[2]];
}
=======
>>>>>>> 552a87d (Initial web fundamentals lab)
