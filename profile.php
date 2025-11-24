<?php
require_once __DIR__ . '/config/init.php';
require_once BASE_PATH . '/controllers/UserController.php';

if (!isLoggedIn() && !isAdmin()) {
    header("Location: login.php?error=" . urlencode("Please login to view profiles."));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    UserController::update();
} elseif (isset($_GET['edit'])) {
    UserController::edit();
} else {
    UserController::show();
}
