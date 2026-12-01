<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$page_title = $page_title ?? 'Web Fundamentals Lab';
$user = current_user();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($page_title) ?> | Web Fundamentals Lab</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/">Web Fundamentals Lab</a>
        <nav>
            <?php if ($user): ?>
                <a href="/dashboard.php">Dashboard</a>
                <a href="/http-lab.php">HTTP Lab</a>
                <a href="/logout.php">Logout</a>
            <?php else: ?>
                <a href="/login.php">Login</a>
                <a href="/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
