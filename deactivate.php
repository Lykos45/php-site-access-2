<?php
require_once __DIR__ . '/config/init.php';
require_once BASE_PATH . '/controllers/UserController.php';

UserController::deactivate();
