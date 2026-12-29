<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/db.php';

const ADMIN_IDLE_TIMEOUT = 1800; // 30 minutes

function admin_logged_in(): bool
{
    if (empty($_SESSION['admin_id'])) {
        return false;
    }
    $last = (int)($_SESSION['admin_last_active'] ?? 0);
    if ($last > 0 && (time() - $last) > ADMIN_IDLE_TIMEOUT) {
        session_unset();
        session_destroy();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        flash('err', 'Your session expired due to inactivity. Please sign in again.');
        return false;
    }
    $_SESSION['admin_last_active'] = time();
    return true;
}

function current_admin(): ?array
{
    if (!admin_logged_in()) {
        return null;
    }
    return [
        'id' => (int)$_SESSION['admin_id'],
        'name' => (string)($_SESSION['admin_name'] ?? 'Admin'),
        'email' => (string)($_SESSION['admin_email'] ?? ''),
        'role' => (string)($_SESSION['admin_role'] ?? 'manager'),
    ];
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        redirect('admin/login.php');
    }
}
