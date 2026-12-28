<?php
require_once __DIR__ . '/config.php';

function db_connect()
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        throw new RuntimeException('Database connection failed: ' . $conn->connect_error);
    }

    $conn->set_charset('utf8mb4');

    return $conn;
}

function log_activity($action, $details = null, $userId = null)
{
    $conn = db_connect();
    $isAdmin = !empty($_SESSION['admin_id']);
    $actorId = $isAdmin ? null : ($userId ?? ($_SESSION['user_id'] ?? null));
    $actorType = $isAdmin ? 'admin' : ($actorId ? 'user' : 'guest');
    $ip = substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
    if ($actorId === null) {
        $stmt = $conn->prepare('INSERT INTO activity_logs (user_id, actor_type, action, details, ip_address) VALUES (NULL, ?, ?, ?, ?)');
        $stmt->bind_param('ssss', $actorType, $action, $details, $ip);
    } else {
        $stmt = $conn->prepare('INSERT INTO activity_logs (user_id, actor_type, action, details, ip_address) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('issss', $actorId, $actorType, $action, $details, $ip);
    }
    $stmt->execute();
}

function db_query($sql, $params = [])
{
    $conn = db_connect();
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        throw new RuntimeException('Database query failed: ' . $conn->error);
    }

    if (!empty($params)) {
        $types = '';
        foreach ($params as $value) {
            if (is_int($value)) {
                $types .= 'i';
            } elseif (is_float($value)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }

        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        throw new RuntimeException('Database execution failed: ' . $stmt->error);
    }

    $result = $stmt->get_result();
    if ($result === false) {
        return $stmt;
    }

    return $result;
}

function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

function set_flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function current_user()
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $result = db_query(
        'SELECT id, first_name, last_name, email, password_hash, created_at FROM users WHERE id = ?',
        [$_SESSION['user_id']]
    );

    return $result->fetch_assoc();
}

function current_admin()
{
    if (!isset($_SESSION['admin_id'])) {
        return null;
    }

    $result = db_query(
        'SELECT id, username, full_name FROM admin_users WHERE id = ?',
        [$_SESSION['admin_id']]
    );

    return $result->fetch_assoc();
}

function asset_path($path)
{
    return '/Rhu sanisidro/' . ltrim($path, '/');
}
