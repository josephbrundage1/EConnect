<?php

/*
 * This file is included by pages that need session/authentication behavior.
 *
 * IMPORTANT:
 * session_start() must happen BEFORE any HTML is sent to the browser.
 * PHP uses the session cookie to reconnect this request with server-side
 * session data from an earlier request.
 */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function loginUser(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => $user['user_id'] ?? $user['id'],
        'name' => $user['user_name'] ?? $user['name'],
        'email' => $user['user_email'] ?? $user['email'],
        'role' => $user['user_role'] ?? $user['role']
    ];
}

function appBasePath(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
    $directory = rtrim(dirname($scriptName), '/');

    if (in_array(basename($directory), ['admin', 'inquiries', 'reviews'], true)) {
        $directory = rtrim(dirname($directory), '/');
    }

    return $directory;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'] ?? '';
        header('Location: ' . appBasePath() . '/login.php');
        exit;
    }
}

function requireRole(string $requiredRole): void
{
    requireLogin();

    if (currentUser()['role'] !== $requiredRole) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function setFlash(string $message): void
{
    $_SESSION['message'] = $message;
}

function getFlash(): ?string
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}

function logoutUser(): void
{
    $_SESSION = [];

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );

    session_destroy();
}
