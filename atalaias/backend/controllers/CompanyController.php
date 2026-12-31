<?php

declare(strict_types=1);

namespace Atalaia\Controllers;

use Atalaia\Services\CompanyService;
use Atalaia\Support\Authorization;
use Atalaia\Support\Csrf;
use Atalaia\Support\Request;
use Atalaia\Support\Response;
use Atalaia\Support\Session;

class CompanyController
{
    public function __construct(private readonly CompanyService $companyService)
    {
    }

    public function show(): void
    {
        Session::start();
        $user = Authorization::requireRole([Authorization::ROLE_COMPANY]);
        $company = $this->companyService->getProfile((int) $user['id']);
        Response::json(['status' => 'ok', 'company' => $company], 200);
    }

    public function update(): void
    {
        Session::start();
        Csrf::requireValid();
        $user = Authorization::requireRole([Authorization::ROLE_COMPANY]);
        $company = $this->companyService->updateProfile((int) $user['id'], Request::json());
        Response::json(['status' => 'ok', 'company' => $company], 200);
    }
}
