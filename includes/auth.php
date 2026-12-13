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

// TODO: Add shared account/session functions here.
// Suggested functions:
// - requireLogin() to send visitors to login.php when they are not signed in.
// - requireAdmin() to check that the signed-in user has the admin role.
// - currentUser() to retrieve the signed-in user's information.

/*
 * Return the currently authenticated user stored in the session.
 *
 * We store only the information the application needs. We DO NOT store
 * the user's password or password hash in the session.
 */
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
    $_SESSION['user'] = [
        'id' => $user['user_id'],
        'name' => $user['user_name'],
        'email' => $user['user_email'],
        'role' => $user['user_role']
    ];

    session_regenerate_id(true);
}

function requireLogin(): void
{
    if($_SESSION['user'] == ''){
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }

}

function requireRole(string $requiredRole): void
{
    requireLogin();
    if(currentUser()['role'] != $requiredRole){
        http_response_code(403);
        exit;
    }
}

function setFlash(string $message): void
{
    $_SESSION['message'] = $message;
}

function getFlash(): ?string
{
    $message = ($_SESSION['message'] ?? null);
    unset($_SESSION['message']);
    return $message;

}

function logoutUser(): void
{
    $_SESSION = array();
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',                     
        time() - 42000,                      
        $params["path"],                   
        $params["domain"],                   
        $params["secure"],
        $params["httponly"]
    );
    session_destroy();
}
