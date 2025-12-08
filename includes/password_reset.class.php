<?php
// includes/password_reset.class.php

class PasswordReset {
    protected $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Create a secure token, store its hash and return the raw token.
     * TTL in seconds (default 3600 = 1 hour).
     */
    public function createToken(int $userId, int $ttlSeconds = 3600): string {
        $token = bin2hex(random_bytes(32)); // 64 hex chars
        $hash = hash('sha256', $token);
        $expiresAt = (new DateTime())->add(new DateInterval('PT' . $ttlSeconds . 'S'))->format('Y-m-d H:i:s');

        $stmt = $this->pdo->prepare('INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) VALUES (:uid, :hash, :exp)');
        $stmt->execute([':uid' => $userId, ':hash' => $hash, ':exp' => $expiresAt]);

        return $token;
    }

    /**
     * Validate a raw token. Returns user_id on success, false on failure.
     */
    public function validateToken(string $token) {
        $hash = hash('sha256', $token);
        $stmt = $this->pdo->prepare('SELECT id, user_id, expires_at, used FROM password_reset_tokens WHERE token_hash = :hash LIMIT 1');
        $stmt->execute([':hash' => $hash]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return false;
        if ((int)$row['used']) return false;
        if (new DateTime() > new DateTime($row['expires_at'])) return false;
        return (int)$row['user_id'];
    }

    /**
     * Mark a token as used (single-use).
     */
    public function markUsed(string $token) {
        $hash = hash('sha256', $token);
        $stmt = $this->pdo->prepare('UPDATE password_reset_tokens SET used = 1 WHERE token_hash = :hash');
        $stmt->execute([':hash' => $hash]);
    }

    /**
     * Cleanup expired or used tokens.
     */
    public function cleanupExpired() {
        $stmt = $this->pdo->prepare('DELETE FROM password_reset_tokens WHERE expires_at < NOW() OR used = 1');
        $stmt->execute();
    }
}
