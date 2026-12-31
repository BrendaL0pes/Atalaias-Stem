<?php

declare(strict_types=1);

namespace Atalaia\Controllers;

use Atalaia\Services\ProfessionalService;
use Atalaia\Support\Authorization;
use Atalaia\Support\Csrf;
use Atalaia\Support\Request;
use Atalaia\Support\Response;
use Atalaia\Support\Session;

class ProfessionalController
{
    public function __construct(private readonly ProfessionalService $professionalService)
    {
    }

    public function show(): void
    {
        Session::start();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        $profile = $this->professionalService->getProfile((int) $user['id']);
        Response::json(['status' => 'ok', 'profile' => $profile], 200);
    }

    public function update(): void
    {
        Session::start();
        Csrf::requireValid();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        $profile = $this->professionalService->updateProfile((int) $user['id'], Request::json());
        Response::json(['status' => 'ok', 'profile' => $profile], 200);
    }

    public function updateVisibility(): void
    {
        Session::start();
        Csrf::requireValid();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        $result = $this->professionalService->updateVisibility((int) $user['id'], Request::json());
        Response::json($result, 200);
    }

    public function updateEducation(): void
    {
        $this->updateSection(fn (int $userId, array $input): array => $this->professionalService->updateEducation($userId, $input));
    }

    public function updateProjects(): void
    {
        $this->updateSection(fn (int $userId, array $input): array => $this->professionalService->updateProjects($userId, $input));
    }

    public function updateCertifications(): void
    {
        $this->updateSection(fn (int $userId, array $input): array => $this->professionalService->updateCertifications($userId, $input));
    }

    public function updateExperiences(): void
    {
        $this->updateSection(fn (int $userId, array $input): array => $this->professionalService->updateExperiences($userId, $input));
    }

    public function updateExtracurriculars(): void
    {
        $this->updateSection(fn (int $userId, array $input): array => $this->professionalService->updateExtracurriculars($userId, $input));
    }

    public function updateLanguages(): void
    {
        $this->updateSection(fn (int $userId, array $input): array => $this->professionalService->updateLanguages($userId, $input));
    }

    /**
     * @param callable(int, array): array $updater
     */
    private function updateSection(callable $updater): void
    {
        Session::start();
        Csrf::requireValid();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        $profile = $updater((int) $user['id'], Request::json());
        Response::json(['status' => 'ok', 'profile' => $profile], 200);
    }
}
