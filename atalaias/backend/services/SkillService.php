<?php

declare(strict_types=1);

namespace Atalaia\Services;

use Atalaia\Repositories\SkillRepository;

class SkillService
{
    public function __construct(private readonly SkillRepository $skillRepository)
    {
    }

    public function listCatalog(): array
    {
        return $this->skillRepository->listAll();
    }
}
