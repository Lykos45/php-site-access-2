<?php
require_once __DIR__ . '/config/init.php';

session_unset();
session_destroy();

header("Location: index.php?success=" . urlencode("You have been logged out."));
exit;
