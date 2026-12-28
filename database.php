<?php
require_once __DIR__ . '/../includes/db.php';

function api_json($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function api_post($key, $default = '')
{
    return trim((string)($_POST[$key] ?? $default));
}

function api_require_admin()
{
    if (empty($_SESSION['admin_id'])) {
        api_json(['ok' => false, 'message' => 'Administrator login required.'], 401);
    }
}

function api_require_post()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        api_json(['ok' => false, 'message' => 'Invalid request method.'], 405);
    }
}
