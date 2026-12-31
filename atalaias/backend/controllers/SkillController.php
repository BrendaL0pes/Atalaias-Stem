<?php

declare(strict_types=1);

namespace Atalaia\Controllers;

use Atalaia\Services\SkillService;
use Atalaia\Support\Response;

class SkillController
{
    public function __construct(private readonly SkillService $skillService)
    {
    }

    public function index(): void
    {
        Response::json([
            'status' => 'ok',
            'skills' => $this->skillService->listCatalog(),
        ], 200);
    }
}
