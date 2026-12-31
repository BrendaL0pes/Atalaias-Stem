<?php

declare(strict_types=1);

namespace Atalaia\Controllers;

use Atalaia\Services\HealthService;
use Atalaia\Support\Response;

class HealthController
{
    public function __construct(private readonly HealthService $healthService)
    {
    }

    public function show(): void
    {
        Response::json($this->healthService->getStatus(), 200);
    }
}
