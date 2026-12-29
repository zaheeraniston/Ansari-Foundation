<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';

if (admin_logged_in()) {
    log_activity('logout', 'Admin signed out: ' . ($_SESSION['admin_email'] ?? ''));
}
session_unset();
session_destroy();
redirect('admin/login.php');
