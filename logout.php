<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logoutUser();
    header('Location: ' . appBasePath() . '/index.php');
    exit;
}

http_response_code(405);
echo 'Must send a post request';
exit;
