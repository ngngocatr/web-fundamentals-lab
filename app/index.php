<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
db();
$page_title = 'Trang chủ';
require __DIR__ . '/header.php';
?>
<section class="intro">
    <p class="eyebrow">Bài thực hành tương tác</p>
    <h1>Quan sát web bằng cách gửi request</h1>
    <p>Đăng ký tài khoản, đăng nhập rồi thử các HTTP method. Lab hiển thị request và response để bạn đối chiếu với kiến thức trong bài giảng.</p>
    <div class="actions">
        <a class="button" href="/register.php">Tạo tài khoản</a>
        <a class="button secondary" href="/login.php">Đăng nhập</a>
    </div>
</section>
<section class="grid three-columns">
    <article class="card"><h2>1. Authentication</h2><p>Thử register, login, logout và quan sát session cookie.</p></article>
    <article class="card"><h2>2. HTTP methods</h2><p>Gửi GET, POST, PUT, PATCH và DELETE đến endpoint nội bộ.</p></article>
    <article class="card"><h2>3. Request / response</h2><p>Xem method, URL, headers, body, status code và response body.</p></article>
</section>
<?php require __DIR__ . '/footer.php'; ?>
