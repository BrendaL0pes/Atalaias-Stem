<?php

declare(strict_types=1);

namespace Atalaia\Repositories;

use PDO;
use Throwable;

class HealthRepository
{
    public function checkDatabaseConnection(): array
    {
        if (!function_exists('db')) {
            return [
                'configured' => false,
                'connected' => false,
            ];
        }

        try {
            $pdo = db();
            if (!$pdo instanceof PDO) {
                return [
                    'configured' => false,
                    'connected' => false,
                ];
            }

            $pdo->query('SELECT 1');

            return [
                'configured' => true,
                'connected' => true,
            ];
        } catch (Throwable) {
            return [
                'configured' => true,
                'connected' => false,
            ];
        }
    }
}
