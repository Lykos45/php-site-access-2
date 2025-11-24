<?php
require_once BASE_PATH . '/models/db_connect.php';

class UserModel
{
    protected static function getDB() {
        global $pdo;
        return $pdo;
    }

    public static function createUser(array $post) {
        $db = static::getDB();
        // role defaults to 'user' and is_blocked to 0
        $sql = "INSERT INTO users (username, password, name, email, role, is_blocked)
                VALUES (:username, :password, :name, :email, 'user', 0)";
        $stmt = $db->prepare($sql);

        $success = $stmt->execute([
            ':username' => $post['username'],
            ':password' => $post['password'], // plain text for class testing only
            ':name'     => $post['name'],
            ':email'    => $post['email'],
        ]);

        return $success ? $db->lastInsertId() : false;
    }

    public static function getUserById($id) {
        $db = static::getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function getAllUsers() {
        $db = static::getDB();
        $stmt = $db->query("SELECT id, username, name, email, role, is_blocked FROM users ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public static function updateUser(array $post) {
        $db = static::getDB();

        $fields = [
            'name'     => $post['name'],
            'email'    => $post['email'],
            'username' => $post['username'],
        ];

        $sql = "UPDATE users SET name = :name, email = :email, username = :username";

        if (!empty($post['password'])) {
            $fields['password'] = $post['password']; // still plain text for this class
            $sql .= ", password = :password";
        }

        $sql .= " WHERE id = :id LIMIT 1";
        $fields['id'] = $post['id'];

        $stmt = $db->prepare($sql);
        return $stmt->execute($fields);
    }

    public static function deactivateUser($id) {
        $db = static::getDB();
        $stmt = $db->prepare("UPDATE users SET is_blocked = 1 WHERE id = :id LIMIT 1");
        return $stmt->execute([':id' => $id]);
    }

    public static function deleteUser($id) {
        $db = static::getDB();
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id LIMIT 1");
        return $stmt->execute([':id' => $id]);
    }

    public static function findByUsername($username) {
        $db = static::getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }
}
