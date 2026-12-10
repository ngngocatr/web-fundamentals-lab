<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$user = current_user();

if (!$user) {
    http_response_code(401);
    echo json_encode(['message' => 'Login required.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$tool_header = strtolower(trim((string) ($_SERVER['HTTP_X_LAB_TOOL'] ?? '')));
$user_agent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');

if ($tool_header === 'burp') {
    $tool = 'Burp';
} elseif (str_starts_with($user_agent, 'curl/')) {
    $tool = 'curl';
} else {
    echo json_encode(['message' => 'Dùng những công cụ hôm trước học đi'], JSON_UNESCAPED_UNICODE);
    exit;
}

$payload = sprintf('%s_%s_%s', $tool, $user['username'], date('Y-m-d_H-i-s'));
$flag = 'week2{' . rtrim(base64_encode(base64_encode($payload)), '=') . '}';

echo json_encode([
    'message' => sprintf('Bạn đã nhận được flag của %s.', $tool),
    'flag' => $flag,
], JSON_UNESCAPED_UNICODE);
