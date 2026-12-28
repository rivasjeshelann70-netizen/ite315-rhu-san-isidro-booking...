<?php
require_once __DIR__ . '/db.php';

function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        set_flash('warning', 'Please log in to continue.');
        redirect(asset_path('pages/Log-in.html'));
    }
}

function require_admin()
{
    if (!isset($_SESSION['admin_id'])) {
        set_flash('warning', 'Admin access is required.');
        redirect(asset_path('admin/login.php'));
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
