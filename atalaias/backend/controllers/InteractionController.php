<?php

declare(strict_types=1);

namespace Atalaia\Controllers;

use Atalaia\Services\ContactConsentService;
use Atalaia\Services\InteractionService;
use Atalaia\Support\Authorization;
use Atalaia\Support\Csrf;
use Atalaia\Support\Request;
use Atalaia\Support\Response;
use Atalaia\Support\Session;

class InteractionController
{
    public function __construct(
        private readonly InteractionService $interactionService,
        private readonly ContactConsentService $contactConsentService
    ) {
    }

    public function index(): void
    {
        Session::start();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        Response::json(['status' => 'ok'] + $this->interactionService->listForUser((int) $user['id']), 200);
    }

    public function show(int $jobId): void
    {
        Session::start();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        Response::json(['status' => 'ok'] + $this->interactionService->getForUser((int) $user['id'], $jobId), 200);
    }

    public function setInteraction(int $jobId): void
    {
        Session::start();
        Csrf::requireValid();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        Response::json([
            'status' => 'ok',
        ] + $this->interactionService->setForUser((int) $user['id'], $jobId, Request::json()), 200);
    }

    public function notice(int $jobId): void
    {
        Session::start();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        Response::json(['status' => 'ok'] + $this->contactConsentService->getInterestNotice((int) $user['id'], $jobId), 200);
    }

    public function setConsents(int $jobId): void
    {
        Session::start();
        Csrf::requireValid();
        $user = Authorization::requireRole([Authorization::ROLE_PROFESSIONAL]);
        Response::json([
            'status' => 'ok',
        ] + $this->contactConsentService->updateConsents((int) $user['id'], $jobId, Request::json()), 200);
    }
}
