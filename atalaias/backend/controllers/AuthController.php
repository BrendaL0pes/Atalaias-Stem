<?php

declare(strict_types=1);

namespace Atalaia\Controllers;

use Atalaia\Services\AuthService;
use Atalaia\Support\Csrf;
use Atalaia\Support\Request;
use Atalaia\Support\Response;
use Atalaia\Support\Session;

class AuthController
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function register(): void
    {
        Session::start();
        Csrf::requireValid();
        $user = $this->authService->register(Request::json());
        Response::json(['status' => 'ok', 'user' => $user], 201);
    }

    public function login(): void
    {
        Session::start();
        Csrf::requireValid();
        $user = $this->authService->login(Request::json());
        Response::json(['status' => 'ok', 'user' => $user], 200);
    }

    public function logout(): void
    {
        Session::start();
        Csrf::requireValid();
        $this->authService->logout();
        Response::json(['status' => 'ok', 'message' => 'Sessão encerrada com sucesso.'], 200);
    }

    public function me(): void
    {
        Session::start();
        $user = $this->authService->currentUser();
        Response::json(['status' => 'ok', 'user' => $user], 200);
    }

    public function requestRecovery(): void
    {
        Session::start();
        Csrf::requireValid();
        $result = $this->authService->requestPasswordRecovery(Request::json());
        Response::json($result, 200);
    }

    public function resetPassword(): void
    {
        Session::start();
        Csrf::requireValid();
        $result = $this->authService->resetPassword(Request::json());
        Response::json($result, 200);
    }
}
