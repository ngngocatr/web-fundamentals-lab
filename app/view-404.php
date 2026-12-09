<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = require_login();
$submissions = db()->query(
    'SELECT submitted_by_username, flag_tool, flag_username, ownership_match, submitted_at
     FROM flag_submissions
     ORDER BY id DESC'
)->fetchAll();

$page_title = 'Submission log';
require __DIR__ . '/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">Week-2</p>
    <h1>Submission log</h1>
    <p>Log lưu tool, người share flag, người submit và trạng thái kiểm tra owner. Không hiển thị nguyên flag.</p>
</section>
<section class="result-card">
    <?php if (!$submissions): ?>
        <p class="muted">Chưa có submission.</p>
    <?php else: ?>
        <div class="table-scroll"><table><thead><tr><th>Thời gian</th><th>Người submit</th><th>Tool</th><th>Người share flag</th><th>Kết quả</th></tr></thead><tbody>
        <?php foreach ($submissions as $submission): ?>
            <tr><td><?= h($submission['submitted_at']) ?></td><td><?= h($submission['submitted_by_username']) ?></td><td><?= h((string) $submission['flag_tool']) ?></td><td><?= h((string) $submission['flag_username']) ?></td><td><?= $submission['ownership_match'] ? 'Đúng owner' : 'Khác owner - lộ nha:)' ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
