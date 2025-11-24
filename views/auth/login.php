<?php include BASE_PATH . '/views/partials/header.php'; ?>

<h1 class="mb-4">Login</h1>

<div class="row">
  <div class="col-md-6 col-lg-4">
    <form method="post" action="login.php" novalidate>
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" name="username" id="username"
               value="<?= htmlspecialchars($post['username'] ?? '') ?>">
        <?php if (!empty($errors['username'])): ?>
          <div class="text-danger small"><?= htmlspecialchars($errors['username']) ?></div>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" id="password">
        <?php if (!empty($errors['password'])): ?>
          <div class="text-danger small"><?= htmlspecialchars($errors['password']) ?></div>
        <?php endif; ?>
      </div>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
      <?php endif; ?>

      <button type="submit" class="btn btn-primary">Sign In</button>
    </form>
  </div>
</div>

<?php include BASE_PATH . '/views/partials/footer.php'; ?>
