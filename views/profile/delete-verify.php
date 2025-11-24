<?php include BASE_PATH . '/views/partials/header.php'; ?>

<h1 class="mb-4 text-danger">Confirm Delete</h1>
<p>This action <strong>cannot</strong> be undone. Are you sure you want to permanently delete this account?</p>

<div class="card mb-3">
  <div class="card-body">
    <p><strong>User:</strong> <?= htmlspecialchars($user['username']) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
  </div>
</div>

<form method="post" action="delete.php">
  <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
  <button type="submit" class="btn btn-danger me-2">Confirm Delete</button>
  <a href="admin/dashboard.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include BASE_PATH . '/views/partials/footer.php'; ?>
