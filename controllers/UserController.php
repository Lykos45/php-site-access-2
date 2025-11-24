<?php
require_once BASE_PATH . '/config/init.php';
require_once BASE_PATH . '/models/UserModel.php';

class UserController
{
    // Registration (public)
    public static function register() {
        $post = [
            'name'     => '',
            'email'    => '',
            'username' => '',
            'password' => '',
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post['name']     = trim($_POST['name'] ?? '');
            $post['email']    = trim($_POST['email'] ?? '');
            $post['username'] = trim($_POST['username'] ?? '');
            $post['password'] = $_POST['password'] ?? '';

            if ($post['name'] === '') {
                $errors['name'] = 'Name is required.';
            }

            if (!filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Please enter a valid email address.';
            }

            if ($post['username'] === '') {
                $errors['username'] = 'Username is required.';
            }

            if (strlen($post['password']) < 4) {
                $errors['password'] = 'Password must be at least 4 characters.';
            }

            if (empty($errors)) {
                $userId = UserModel::createUser($post);

                if ($userId) {
                    // Auto-login new user for convenience
                    $_SESSION['user_id']  = $userId;
                    $_SESSION['username'] = $post['username'];
                    $_SESSION['role']     = 'user';

                    header("Location: profile.php?id=" . urlencode($userId));
                    exit;
                } else {
                    $errors['db'] = 'Failed to save user to database.';
                }
            }
        }

        // Show create form
        $user = null;
        require BASE_PATH . '/views/profile/create.php';
    }

    // Login
    public static function login() {
        $post = ['username' => ''];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post['username'] = trim($_POST['username'] ?? '');
            $password         = $_POST['password'] ?? '';

            if ($post['username'] === '') {
                $errors['username'] = 'Username is required.';
            }
            if ($password === '') {
                $errors['password'] = 'Password is required.';
            }

            if (empty($errors)) {
                $user = UserModel::findByUsername($post['username']);

                if (!$user || $user['password'] !== $password) {
                    $errors['general'] = 'Invalid username or password.';
                } elseif (!empty($user['is_blocked']) && $user['is_blocked'] == 1) {
                    $errors['general'] = 'This account is blocked. Please contact your instructor.';
                } else {
                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role']     = $user['role'] ?? 'user';

                    // Admins go to dashboard, others to their profile
                    if (isAdmin()) {
                        header("Location: admin/dashboard.php");
                    } else {
                        header("Location: profile.php?id=" . urlencode($user['id']));
                    }
                    exit;
                }
            }
        }

        require BASE_PATH . '/views/auth/login.php';
    }

    // Show profile (owner or admin)
    public static function show() {
        if (!isset($_GET['id'])) {
            header("Location: index.php?error=" . urlencode("No user specified."));
            exit;
        }

        $id = (int) $_GET['id'];
        $user = UserModel::getUserById($id);

        if (!$user) {
            header("Location: index.php?error=" . urlencode("User not found."));
            exit;
        }

        if (!isAdmin() && !isUser($id)) {
            header("Location: index.php?error=" . urlencode("You are not allowed to view this profile."));
            exit;
        }

        require BASE_PATH . '/views/profile/show.php';
    }

    // Load edit form (owner or admin)
    public static function edit() {
        if (!isset($_GET['id'])) {
            header("Location: index.php?error=" . urlencode("No user specified."));
            exit;
        }

        $id = (int) $_GET['id'];
        $user = UserModel::getUserById($id);

        if (!$user) {
            header("Location: index.php?error=" . urlencode("User not found."));
            exit;
        }

        if (!isAdmin() && !isUser($id)) {
            header("Location: index.php?error=" . urlencode("You are not allowed to edit this profile."));
            exit;
        }

        $errors = [];
        $post = [];
        require BASE_PATH . '/views/profile/edit.php';
    }

    // Handle profile update (owner or admin)
    public static function update() {
        $errors = [];
        $post = [
            'id'       => $_POST['id'] ?? null,
            'name'     => trim($_POST['name'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
        ];

        if (!$post['id']) {
            header("Location: index.php?error=" . urlencode("Missing user ID."));
            exit;
        }

        $id = (int) $post['id'];

        if (!isAdmin() && !isUser($id)) {
            header("Location: index.php?error=" . urlencode("You are not allowed to update this profile."));
            exit;
        }

        if ($post['name'] === '') {
            $errors['name'] = 'Name is required.';
        }

        if (!filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($post['username'] === '') {
            $errors['username'] = 'Username is required.';
        }

        if (!empty($post['password']) && strlen($post['password']) < 4) {
            $errors['password'] = 'Password must be at least 4 characters if provided.';
        }

        if (empty($errors)) {
            if (UserModel::updateUser($post)) {
                header("Location: profile.php?id=" . urlencode($id) .
                       "&success=" . urlencode("Profile updated successfully."));
                exit;
            } else {
                $errors['general'] = "Failed to update user.";
            }
        }

        $user = $post;
        require BASE_PATH . '/views/profile/edit.php';
    }

    // Combined GET/POST deactivate (soft delete)
    public static function deactivate() {
        $id = $_POST['id'] ?? $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?error=" . urlencode("No user ID provided."));
            exit;
        }
        $id = (int) $id;

        // POST: perform deactivation
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isAdmin() && !isUser($id)) {
                header("Location: index.php?error=" . urlencode("Unauthorized action."));
                exit;
            }

            if (UserModel::deactivateUser($id)) {
                // If the current user deactivated themselves, log them out
                if (isUser($id) && !isAdmin()) {
                    session_unset();
                    session_destroy();
                    header("Location: index.php?success=" . urlencode("Your account has been deactivated."));
                    exit;
                }

                header("Location: admin/dashboard.php?success=" . urlencode("User deactivated."));
                exit;
            }

            header("Location: index.php?error=" . urlencode("Failed to deactivate user."));
            exit;
        }

        // GET: show confirmation
        $user = UserModel::getUserById($id);
        if (!$user) {
            header("Location: index.php?error=" . urlencode("User not found."));
            exit;
        }

        if (!isAdmin() && !isUser($id)) {
            header("Location: index.php?error=" . urlencode("Unauthorized action."));
            exit;
        }

        require BASE_PATH . '/views/profile/deactivate.php';
    }

    // Admin-only dashboard
    public static function dashboard() {
        if (!isAdmin()) {
            header("Location: index.php?error=" . urlencode("Admins only."));
            exit;
        }

        $users = UserModel::getAllUsers();
        require BASE_PATH . '/views/admin/dashboard.php';
    }

    // Admin-only hard delete
    public static function delete() {
        if (!isAdmin()) {
            header("Location: index.php?error=" . urlencode("Admins only."));
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            if ($id && UserModel::deleteUser($id)) {
                header("Location: admin/dashboard.php?success=" . urlencode("User deleted."));
                exit;
            }
            header("Location: admin/dashboard.php?error=" . urlencode("Failed to delete user."));
            exit;
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            $user = UserModel::getUserById($id);
            if ($user) {
                require BASE_PATH . '/views/profile/delete-verify.php';
                return;
            }
        }

        header("Location: admin/dashboard.php?error=" . urlencode("No user ID specified."));
        exit;
    }
}
