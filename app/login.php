<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$error = '';
$identity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim((string) ($_POST['identity'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $statement = db()->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
    $statement->execute([$identity, $identity]);
    $user = $statement->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        redirect('/dashboard.php');
    }

    $error = 'Thông tin đăng nhập chưa đúng.';
}

$page_title = 'Login';
require __DIR__ . '/header.php';
?>
<section class="form-card narrow">
    <h1>Login</h1>
    <?php if (isset($_GET['registered'])): ?><div class="alert success">Đăng ký xong. Bạn có thể đăng nhập.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>
    <form method="post">
        <label>Username hoặc email<input name="identity" value="<?= h($identity) ?>" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="button" type="submit">Login</button>
    </form>
    <p class="muted">Chưa có tài khoản? <a href="/register.php">Register</a></p>
</section>
<?php require __DIR__ . '/footer.php'; ?>
