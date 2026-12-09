<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/dashboard.php');
}

$flag = trim((string) ($_POST['flag'] ?? ''));
$decoded = decode_week2_flag($flag);

if (!$decoded) {
    redirect('/dashboard.php?submission=invalid');
}

$ownership_match = $decoded['username'] === $user['username'];
$statement = db()->prepare(
    'INSERT INTO flag_submissions (submitted_by_user_id, submitted_by_username, flag_tool, flag_username, flag_value, ownership_match) VALUES (?, ?, ?, ?, ?, ?)'
);
$statement->execute([
    $user['id'],
    $user['username'],
    $decoded['tool'],
    $decoded['username'],
    $flag,
    $ownership_match ? 1 : 0,
]);

redirect('/dashboard.php?submission=accepted&tool=' . urlencode($decoded['tool']) . '&owner=' . urlencode($decoded['username']) . '&match=' . ($ownership_match ? '1' : '0'));
