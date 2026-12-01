<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
$user = require_login();
$page_title = 'Dashboard';
require __DIR__ . '/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">Dashboard</p>
    <h1>Xin chào, <?= h($user['username']) ?></h1>
    <p>Đây là khu vực sau login. Mở DevTools, xem cookie rồi vào HTTP Lab để gửi request.</p>
</section>
<section class="grid two-columns">
    <article class="card"><h2>Session hiện tại</h2><dl><dt>User ID</dt><dd><?= h((string) $user['id']) ?></dd><dt>Username</dt><dd><?= h($user['username']) ?></dd><dt>Email</dt><dd><?= h($user['email']) ?></dd><dt>Session cookie</dt><dd><code><?= h(session_name()) ?></code></dd></dl></article>
    <article class="card"><h2>Bài tiếp theo</h2><ol><li>Mở DevTools &gt; Application &gt; Cookies.</li><li>Gọi GET <code>/api.php?path=profile</code> trong HTTP Lab.</li><li>Logout rồi gửi lại request.</li><li>So sánh response trước và sau logout.</li></ol><a class="button" href="/http-lab.php">Mở HTTP Lab</a></article>
</section>
<<<<<<< HEAD
<section class="form-card narrow submission-card">
    <h2>Submit week-2</h2>
    <?php if (($_GET['submission'] ?? '') === 'invalid'): ?>
        <div class="alert error">Flag chưa đúng định dạng.</div>
    <?php elseif (($_GET['submission'] ?? '') === 'accepted'): ?>
        <div class="alert success">Submit thành công</div>
        <?php if (($_GET['match'] ?? '') !== '1'): ?><p class="hint">Lộ nha:)</p><?php endif; ?>
    <?php endif; ?>
    <form method="post" action="/submit-week-2.php">
        <label>Flag<input name="flag" required autocomplete="off" placeholder="week2{...}"></label>
        <button class="button" type="submit">Submit week-2</button>
    </form>
</section>
=======
>>>>>>> 552a87d (Initial web fundamentals lab)
<?php require __DIR__ . '/footer.php'; ?>
