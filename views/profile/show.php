<?php include BASE_PATH . '/views/partials/header.php'; ?>

<h1 class="mb-4">User Profile</h1>

<div class="row">
  <div class="col-md-8 col-lg-6">
    <table class="table table-bordered">
      <tbody>
        <tr>
          <th scope="row">ID</th>
          <td><?= htmlspecialchars($user['id']) ?></td>
        </tr>
        <tr>
          <th scope="row">Name</th>
          <td><?= htmlspecialchars($user['name']) ?></td>
        </tr>
        <tr>
          <th scope="row">Email</th>
          <td><?= htmlspecialchars($user['email']) ?></td>
        </tr>
        <tr>
          <th scope="row">Username</th>
          <td><?= htmlspecialchars($user['username']) ?></td>
        </tr>
        <tr>
          <th scope="row">Role</th>
          <td><?= htmlspecialchars($user['role'] ?? 'user') ?></td>
        </tr>
        <tr>
          <th scope="row">Status</th>
          <td><?= !empty($user['is_blocked']) && $user['is_blocked'] == 1 ? 'Blocked' : 'Active' ?></td>
        </tr>
      </tbody>
    </table>

    <?php if (isAdmin() || isUser($user['id'])): ?>
      <a href="profile.php?edit=1&amp;id=<?= urlencode($user['id']) ?>" class="btn btn-warning me-2">Edit Profile</a>
      <a href="deactivate.php?id=<?= urlencode($user['id']) ?>" class="btn btn-outline-danger me-2">Deactivate</a>
    <?php endif; ?>

    <?php if (isAdmin()): ?>
      <a href="delete.php?id=<?= urlencode($user['id']) ?>" class="btn btn-danger">Delete</a>
    <?php endif; ?>
  </div>
</div>

<?php include BASE_PATH . '/views/partials/footer.php'; ?>
