<?php
// TODO: Start the session, clear the session data, destroy the session,
// and redirect the visitor to index.php.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logoutUser();
    header('Location: index.php');
    exit;
}

http_response_code(405);
echo 'Must send a post request';
exit;
