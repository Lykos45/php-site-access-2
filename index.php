<?php
require_once __DIR__ . '/config/init.php';
include BASE_PATH . '/views/partials/header.php';
?>

<h1 class="mb-4">Welcome to the CodeStream User Portal</h1>

<p>This demo application shows registration, profile editing, and admin-only access control using PHP, PDO, and basic MVC structure.</p>

<ul>
  <li>New here? <a href="register.php">Create an account</a>.</li>
  <li>Already registered? <a href="login.php">Login</a>.</li>
  <?php if (isAdmin()): ?>
    <li>Admins can manage users from the <a href="admin/dashboard.php">Admin Dashboard</a>.</li>
  <?php endif; ?>
</ul>

<?php include BASE_PATH . '/views/partials/footer.php'; ?>
