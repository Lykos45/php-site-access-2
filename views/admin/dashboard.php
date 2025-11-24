<?php include BASE_PATH . '/views/partials/header.php'; ?>

<h1 class="mb-4">Admin Dashboard</h1>

<p class="mb-3">Manage all registered users. Only admins can see this page.</p>

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle">
    <thead class="table-dark">
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Username</th>
        <th scope="col">Name</th>
        <th scope="col">Email</th>
        <th scope="col">Role</th>
        <th scope="col">Status</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($users)): ?>
        <?php foreach ($users as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['role']) ?></td>
            <td><?= $row['is_blocked'] ? 'Blocked' : 'Active' ?></td>
            <td>
              <a href="/webdev/Lykos45/php-site-access-2/profile.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-outline-primary me-1">View</a>
              <a href="/webdev/Lykos45/php-site-access-2/profile.php?edit=1&amp;id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-outline-warning me-1">Edit</a>
              <a href="/webdev/Lykos45/php-site-access-2/deactivate.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-outline-danger me-1">Deactivate</a>
              <a href="/webdev/Lykos45/php-site-access-2/delete.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-danger">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="7" class="text-center">No users found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include BASE_PATH . '/views/partials/footer.php'; ?>
