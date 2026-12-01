<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        $errors[] = 'Username cần 3-30 ký tự, chỉ dùng chữ, số và dấu gạch dưới.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email chưa đúng định dạng.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password cần ít nhất 6 ký tự.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Hai password chưa giống nhau.';
    }

    if (!$errors) {
        try {
            $statement = db()->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
            $statement->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
            redirect('/login.php?registered=1');
        } catch (PDOException $exception) {
            $errors[] = 'Username hoặc email đã tồn tại.';
        }
    }
}

$page_title = 'Register';
require __DIR__ . '/header.php';
?>
<section class="form-card narrow">
    <h1>Register</h1>
    <p class="muted">Tạo tài khoản để bắt đầu lab.</p>
    <?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post">
        <label>Username<input name="username" value="<?= h($username) ?>" required></label>
        <label>Email<input type="email" name="email" value="<?= h($email) ?>" required></label>
        <label>Password<input type="password" name="password" required></label>
        <label>Confirm password<input type="password" name="confirm_password" required></label>
        <button class="button" type="submit">Register</button>
    </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
