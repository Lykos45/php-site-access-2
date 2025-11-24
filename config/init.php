<?php
session_start();
date_default_timezone_set('America/Chicago');

// Define the absolute path to the project root
define('BASE_PATH', dirname(__DIR__));

// Pull in the PDO connection so models/controllers can rely on it
require_once BASE_PATH . '/models/db_connect.php';

// Simple auth helpers
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isUser($id) {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id;
}

// Convenience display name
$displayName = isLoggedIn() ? $_SESSION['username'] : 'Guest';
