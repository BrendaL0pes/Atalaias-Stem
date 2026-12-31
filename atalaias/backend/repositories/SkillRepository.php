<?php

declare(strict_types=1);

namespace Atalaia\Repositories;

use PDO;

class SkillRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, name, category FROM skills ORDER BY category ASC, name ASC'
        );

        return $stmt !== false ? ($stmt->fetchAll() ?: []) : [];
    }
}
