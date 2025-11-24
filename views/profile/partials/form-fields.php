<div class="mb-3">
  <label for="name" class="form-label">Name</label>
  <input type="text" class="form-control" name="name" id="name"
         value="<?= htmlspecialchars($user['name'] ?? $post['name'] ?? '') ?>">
  <?php if (!empty($errors['name'])): ?>
    <div class="text-danger small"><?= htmlspecialchars($errors['name']) ?></div>
  <?php endif; ?>
</div>

<div class="mb-3">
  <label for="email" class="form-label">Email</label>
  <input type="email" class="form-control" name="email" id="email"
         value="<?= htmlspecialchars($user['email'] ?? $post['email'] ?? '') ?>">
  <?php if (!empty($errors['email'])): ?>
    <div class="text-danger small"><?= htmlspecialchars($errors['email']) ?></div>
  <?php endif; ?>
</div>

<div class="mb-3">
  <label for="username" class="form-label">Username</label>
  <input type="text" class="form-control" name="username" id="username"
         value="<?= htmlspecialchars($user['username'] ?? $post['username'] ?? '') ?>">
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
  <?php if (!empty($passwordHint)): ?>
    <div class="form-text"><?= htmlspecialchars($passwordHint) ?></div>
  <?php endif; ?>
</div>
