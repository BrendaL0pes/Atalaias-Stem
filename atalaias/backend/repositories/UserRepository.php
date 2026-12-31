<?php

declare(strict_types=1);

namespace Atalaia\Repositories;

use PDO;

class UserRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, email, password_hash, phone, user_type, terms_accepted_at, privacy_accepted_at, created_at
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, email, phone, user_type, terms_accepted_at, privacy_accepted_at, created_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, email, password_hash, phone, user_type, terms_accepted_at, privacy_accepted_at)
             VALUES (:name, :email, :password_hash, :phone, :user_type, :terms_accepted_at, :privacy_accepted_at)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'phone' => $data['phone'] ?? null,
            'user_type' => $data['user_type'],
            'terms_accepted_at' => $data['terms_accepted_at'],
            'privacy_accepted_at' => $data['privacy_accepted_at'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updatePassword(int $userId, string $passwordHash): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id'
        );
        $stmt->execute([
            'password_hash' => $passwordHash,
            'id' => $userId,
        ]);
    }

    public function updatePhone(int $userId, ?string $phone): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET phone = :phone WHERE id = :id'
        );
        $stmt->execute([
            'phone' => $phone,
            'id' => $userId,
        ]);
    }

    public function invalidateActiveRecoveryTokens(int $userId, string $nowUtc): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE account_recovery_tokens
             SET invalidated_at = :now
             WHERE user_id = :user_id AND used_at IS NULL AND invalidated_at IS NULL'
        );
        $stmt->execute([
            'now' => $nowUtc,
            'user_id' => $userId,
        ]);
    }

    public function createRecoveryToken(int $userId, string $tokenHash, string $expiresAtUtc): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO account_recovery_tokens (user_id, token_hash, channel, expires_at)
             VALUES (:user_id, :token_hash, :channel, :expires_at)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'token_hash' => $tokenHash,
            'channel' => 'email',
            'expires_at' => $expiresAtUtc,
        ]);
    }

    public function findValidRecoveryToken(string $tokenHash, string $nowUtc): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, expires_at
             FROM account_recovery_tokens
             WHERE token_hash = :token_hash
               AND used_at IS NULL
               AND invalidated_at IS NULL
               AND expires_at > :now
             ORDER BY id DESC
             LIMIT 1'
        );
        $stmt->execute([
            'token_hash' => $tokenHash,
            'now' => $nowUtc,
        ]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function markRecoveryTokenUsed(int $tokenId, string $nowUtc): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE account_recovery_tokens
             SET used_at = :now
             WHERE id = :id'
        );
        $stmt->execute([
            'now' => $nowUtc,
            'id' => $tokenId,
        ]);
    }
}
