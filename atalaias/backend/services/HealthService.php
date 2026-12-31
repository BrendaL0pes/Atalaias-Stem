<?php

declare(strict_types=1);

namespace Atalaia\Services;

use Atalaia\Repositories\HealthRepository;

class HealthService
{
    public function __construct(private readonly HealthRepository $healthRepository)
    {
    }

    public function getStatus(): array
    {
        $database = $this->healthRepository->checkDatabaseConnection();
        $isHealthy = $database['connected'] === true;

        return [
            'status' => $isHealthy ? 'ok' : 'degraded',
            'service' => 'atalaia-api',
            'environment' => env('APP_ENV', 'development'),
            'timestamp' => gmdate('c'),
            'database' => $database,
        ];
    }
}
