<?php
require_once __DIR__ . '/../config/init.php';
require_once BASE_PATH . '/controllers/UserController.php';

if (!isAdmin()) {
    header("Location: ../index.php?error=" . urlencode("Admins only."));
    exit;
}

UserController::dashboard();
