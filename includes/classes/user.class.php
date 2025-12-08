<?php
// includes/classes/user.class.php

class User {
    /** @var PDO|null */
    protected $pdo;

    public function __construct(PDO $pdo = null) {
        $this->pdo = $pdo;
    }

    public function getByEmail(string $email) {
        if (!$this->pdo) {
            throw new RuntimeException('User class missing PDO instance');
        }
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUsername(string $username) {
        if (!$this->pdo) {
            throw new RuntimeException('User class missing PDO instance');
        }
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function login(string $username, string $password) {
        $user = $this->getByUsername($username);
        if (!$user) return false;
        if (!password_verify($password, $user['password'])) return false;
        // Optionally rehash
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare('UPDATE users SET password = :pw WHERE id = :id');
            $stmt->execute([':pw' => $newHash, ':id' => $user['id']]);
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        return true;
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    public function isLoggedIn(): bool {
        return !empty($_SESSION['user_id']);
    }
}
