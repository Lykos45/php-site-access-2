<?php
require_once BASE_PATH . '/config/init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CodeStream User Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="This page includes content assisted by AI tools.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="/webdev/Lykos45/php-site-access-2/index.php">CodeStream Solutions</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="/webdev/Lykos45/php-site-access-2/index.php">Home</a>
        </li>
        <?php if (isLoggedIn()): ?>
          <li class="nav-item">
            <a class="nav-link" href="/webdev/Lykos45/php-site-access-2/profile.php?id=<?= urlencode($_SESSION['user_id']) ?>">My Profile</a>
          </li>
          <?php if (isAdmin()): ?>
            <li class="nav-item">
              <a class="nav-link" href="/webdev/Lykos45/php-site-access-2/admin/dashboard.php">Admin Dashboard</a>
            </li>
          <?php endif; ?>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="/webdev/Lykos45/php-site-access-2/register.php">Register</a>
          </li>
        <?php endif; ?>
      </ul>
      <span class="navbar-text me-3">
        Hello, <?= htmlspecialchars($displayName) ?>
      </span>
      <div class="d-flex">
        <?php if (isLoggedIn()): ?>
          <a class="btn btn-outline-light" href="/webdev/Lykos45/php-site-access-2/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-outline-light me-2" href="/webdev/Lykos45/php-site-access-2/login.php">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<div class="container mb-4">
  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success" role="alert">
      <?= htmlspecialchars($_GET['success']) ?>
    </div>
  <?php endif; ?>

  <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger" role="alert">
      <?= htmlspecialchars($_GET['error']) ?>
    </div>
  <?php endif; ?>
