<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function clean_input(?string $value): string
{
    return trim(strip_tags((string) $value));
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function base_url(string $path = ''): string
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $adminPosition = strpos($scriptDir, '/admin');
    $projectRoot = $adminPosition === false ? $scriptDir : substr($scriptDir, 0, $adminPosition);
    $projectRoot = rtrim($projectRoot, '/');

    return ($projectRoot === '' ? '' : $projectRoot) . '/' . ltrim($path, '/');
}

function csrf_token(): string
{
    start_secure_session();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_token(?string $token): bool
{
    start_secure_session();

    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function flash_set(string $type, string $message): void
{
    start_secure_session();
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash_get(): ?array
{
    start_secure_session();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($flash) ? $flash : null;
}

function active_class(string $page, string $currentPage): string
{
    return $page === $currentPage
        ? 'bg-stone-100 text-emerald-800'
        : 'text-stone-600 hover:bg-stone-50 hover:text-emerald-800';
}
