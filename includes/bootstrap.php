<?php
// Shared start-up for every page: session, CSRF protection and database connection.
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

require_once __DIR__ . '/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require_valid_token();
}

require __DIR__ . '/../config/database.php';
