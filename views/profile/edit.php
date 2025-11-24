<?php include BASE_PATH . '/views/partials/header.php'; ?>

<h1 class="mb-4">Edit Profile</h1>

<div class="row">
  <div class="col-md-8 col-lg-6">
    <form method="post" action="profile.php" novalidate>
      <input type="hidden" name="id" value="<?= htmlspecialchars($user['id'] ?? $post['id'] ?? '') ?>">
      <?php
        $passwordHint = "Leave blank to keep your current password.";
        include BASE_PATH . '/views/profile/partials/form-fields.php';
      ?>
      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
      <?php endif; ?>
      <button type="submit" class="btn btn-primary">Save Changes</button>
      <a href="profile.php?id=<?= htmlspecialchars($user['id'] ?? $post['id'] ?? '') ?>" class="btn btn-secondary ms-2">Cancel</a>
    </form>
  </div>
</div>

<?php include BASE_PATH . '/views/partials/footer.php'; ?>
