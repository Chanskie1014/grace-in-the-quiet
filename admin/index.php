<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if (is_admin_logged_in()) {
    redirect(base_url('admin/dashboard.php'));
}

redirect(base_url('admin/login.php'));
