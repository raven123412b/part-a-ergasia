<?php
function start_app_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name('LIBRARYBETASESSID');
    session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_httponly' => true,
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Lax',
    ]);
}

function require_user(string $loginPage = 'authentication.php'): void
{
    start_app_session();

    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . $loginPage, true, 303);
        exit;
    }
}

function is_librarian(): bool
{
    return ($_SESSION['role_name'] ?? null) === 'Librarian';
}

function require_role(string $roleName, string $basePath = ''): void
{
    require_user($basePath . 'authentication.php');

    if (($_SESSION['role_name'] ?? null) !== $roleName) {
        http_response_code(403);
        exit('Forbidden Action');
    }
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function require_csrf(): void
{
    $token = filter_input(INPUT_POST, 'csrf_token');
    if (!is_string($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit('Please return to the signed-in page and try again.');
    }
}
