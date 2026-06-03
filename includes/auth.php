<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';

function current_admin(): ?array
{
    start_secure_session();

    return $_SESSION['admin_user'] ?? null;
}

function is_admin_logged_in(): bool
{
    $admin = current_admin();

    return is_array($admin) && ($admin['role'] ?? '') === 'admin';
}

function require_admin(): void
{
    if (is_admin_logged_in()) {
        return;
    }

    $requestedPath = $_SERVER['REQUEST_URI'] ?? base_url('admin/dashboard.php');
    redirect(base_url('admin/login.php?redirect=' . rawurlencode($requestedPath)));
}

function login_admin(string $email, string $password): bool
{
    $statement = db()->prepare(
        'SELECT id, full_name, email, password, role FROM users WHERE email = :email AND role = :role LIMIT 1'
    );
    $statement->execute([
        'email' => $email,
        'role' => 'admin',
    ]);

    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    start_secure_session();
    session_regenerate_id(true);

    $_SESSION['admin_user'] = [
        'id' => (int) $user['id'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];

    return true;
}

function logout_admin(): void
{
    start_secure_session();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }

    session_destroy();
}

function safe_admin_redirect(?string $redirectPath): string
{
    if (!$redirectPath) {
        return base_url('admin/dashboard.php');
    }

    $decoded = rawurldecode($redirectPath);
    $base = rtrim(base_url(), '/');

    if (str_starts_with($decoded, $base . '/admin/') && !str_contains($decoded, '//')) {
        return $decoded;
    }

    if (str_starts_with($decoded, '/admin/') && !str_contains($decoded, '//')) {
        return base_url(ltrim($decoded, '/'));
    }

    return base_url('admin/dashboard.php');
}
