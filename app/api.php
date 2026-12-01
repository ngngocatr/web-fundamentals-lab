<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$path = (string) ($_GET['path'] ?? 'echo');
$raw_body = file_get_contents('php://input');
$body = json_decode($raw_body, true);

if ($path === 'profile' && !current_user()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Login required', 'hint' => 'Cookie session chưa hợp lệ hoặc đã logout.'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($path === 'status') {
    $code = (int) ($_GET['code'] ?? 200);
    $allowed = [200, 201, 400, 401, 403, 404, 405];
    $code = in_array($code, $allowed, true) ? $code : 400;
    http_response_code($code);
    echo json_encode(['ok' => $code < 400, 'status_code' => $code, 'method' => $method], JSON_PRETTY_PRINT);
    exit;
}

$response = [
    'ok' => true,
    'message' => 'Lab nhận được request.',
    'method' => $method,
    'path' => $path,
    'query' => $_GET,
    'headers' => request_headers_for_lab(),
    'cookie_present' => !empty($_COOKIE),
    'body' => $body ?? ($raw_body !== '' ? $raw_body : null),
];

if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    http_response_code(405);
    $response['ok'] = false;
    $response['message'] = 'Method not allowed in this lab.';
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
