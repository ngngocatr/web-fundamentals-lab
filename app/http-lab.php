<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_login();
$page_title = 'HTTP Lab';
require __DIR__ . '/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">HTTP Request Lab</p>
    <h1>Gửi request và đọc response</h1>
    <p>Chỉ dùng endpoint nội bộ của lab. Request thực tế chạy bằng JavaScript <code>fetch()</code>.</p>
</section>
<section class="lab-layout">
    <form id="request-form" class="form-card">
        <label>Method<select id="method"><option>GET</option><option>POST</option><option>PUT</option><option>PATCH</option><option>DELETE</option></select></label>
        <label>Endpoint<select id="path"><option value="echo">/api.php?path=echo</option><option value="profile">/api.php?path=profile</option><option value="status&amp;code=201">/api.php?path=status&amp;code=201</option><option value="status&amp;code=404">/api.php?path=status&amp;code=404</option></select></label>
        <label>Request body <span class="muted">(chỉ dùng với POST, PUT, PATCH)</span><textarea id="body" rows="7">{"message":"hello lab"}</textarea></label>
        <button class="button" type="submit">Send request</button>
    </form>
    <div class="result-column">
        <section class="result-card"><h2>Request</h2><pre id="request-view">Chưa có request.</pre></section>
        <section class="result-card"><h2>Response</h2><pre id="response-view">Chưa có response.</pre></section>
    </div>
</section>
<script src="/app.js?v=<?= filemtime(__DIR__ . '/app.js') ?>"></script>
<?php require __DIR__ . '/footer.php'; ?>
