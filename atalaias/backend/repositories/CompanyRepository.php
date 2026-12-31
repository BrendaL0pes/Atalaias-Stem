<?php

declare(strict_types=1);

namespace Atalaia\Repositories;

use PDO;

class CompanyRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function createEmpty(int $userId, string $name): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO companies (user_id, name) VALUES (:user_id, :name)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'name' => $name,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, name, description, website
             FROM companies
             WHERE user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function update(int $companyId, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE companies
             SET name = :name,
                 description = :description,
                 website = :website
             WHERE id = :id'
        );
        $stmt->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'website' => $data['website'],
            'id' => $companyId,
        ]);
    }
}
