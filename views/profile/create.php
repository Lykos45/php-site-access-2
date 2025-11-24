<?php include BASE_PATH . '/views/partials/header.php'; ?>

<h1 class="mb-4">Create Account</h1>

<div class="row">
  <div class="col-md-8 col-lg-6">
    <form method="post" action="register.php" novalidate>
      <?php
        $passwordHint = "Password must be at least 4 characters.";
        include BASE_PATH . '/views/profile/partials/form-fields.php';
      ?>
      <?php if (!empty($errors['db'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errors['db']) ?></div>
      <?php endif; ?>
      <button type="submit" class="btn btn-primary">Create Account</button>
    </form>
  </div>
</div>

<?php include BASE_PATH . '/views/partials/footer.php'; ?>
