<?php

// Database settings. Change these values if your local MySQL setup is different.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'econnect';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

function connectDB(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    // Keep the PDO connection setup in one function so every page can reuse it.
    return new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
}

function e($value): string
{
    // Escape values before displaying database or form content in HTML.
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function executeQuery ($conn, $query, $data=[]) {
    // Prepare the statement
    $stmt = $conn->prepare($query);

    // Executing on the actual DB server
    $stmt->execute($data);
    return $stmt;
}

function findUser($conn,$email): array{
    $query = 
    ('SELECT user_id, user_name, user_email, password_hash, user_role
    FROM users
    WHERE user_email LIKE ?');
    $result = executeQuery($conn,$query,[$email]);
    return $result;
}

// TODO: Add reservation helper functions.
// Suggested functions:
// - getReservationsForUser($conn, $userId)
// - getAvailableTickets($conn, $eventId)
// - createReservation($conn, $userId, $eventId, $quantity)
