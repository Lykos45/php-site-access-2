<?php include BASE_PATH . '/views/partials/header.php'; ?>

<h1 class="mb-4 text-danger">Confirm Deactivation</h1>
<p>Are you sure you want to deactivate this account? You will need an administrator to reactivate it.</p>

<div class="card mb-3">
  <div class="card-body">
    <p><strong>User:</strong> <?= htmlspecialchars($user['username']) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
  </div>
</div>

<form method="post" action="deactivate.php">
  <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
  <button type="submit" class="btn btn-danger me-2">Confirm Deactivation</button>
  <a href="profile.php?id=<?= htmlspecialchars($user['id']) ?>" class="btn btn-secondary">Cancel</a>
</form>

<?php include BASE_PATH . '/views/partials/footer.php'; ?>
