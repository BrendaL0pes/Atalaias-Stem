<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use Atalaia\Controllers\AuthController;
use Atalaia\Controllers\CompanyController;
use Atalaia\Controllers\CsrfController;
use Atalaia\Controllers\HealthController;
use Atalaia\Controllers\ProfessionalController;
use Atalaia\Controllers\SkillController;
use Atalaia\Repositories\CompanyRepository;
use Atalaia\Repositories\HealthRepository;
use Atalaia\Repositories\ProfessionalRepository;
use Atalaia\Repositories\SkillRepository;
use Atalaia\Repositories\UserRepository;
use Atalaia\Services\AuthService;
use Atalaia\Services\CompanyService;
use Atalaia\Services\HealthService;
use Atalaia\Services\ProfessionalService;
use Atalaia\Services\SkillService;
use Atalaia\Support\HttpException;
use Atalaia\Support\Mailer;
use Atalaia\Support\Request;
use Atalaia\Support\Response;

$debug = filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN);
ini_set('display_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');

    $allowedOrigin = env('CORS_ALLOWED_ORIGIN');
    if ($allowedOrigin !== null && $allowedOrigin !== '') {
        header('Access-Control-Allow-Origin: ' . $allowedOrigin);
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    }
}

$method = Request::method();
if ($method === 'OPTIONS') {
    Response::noContent();
    exit;
}

$path = Request::path();

$requireDb = static function (): PDO {
    if (!function_exists('db')) {
        throw new HttpException('Banco de dados não configurado.', 503);
    }

    try {
        $pdo = db();
        if (!$pdo instanceof PDO) {
            throw new HttpException('Banco de dados indisponível.', 503);
        }
        return $pdo;
    } catch (Throwable $e) {
        error_log('[Atalaia DB] ' . $e->getMessage());
        throw new HttpException('Serviço de banco de dados temporariamente indisponível.', 503);
    }
};

try {
    // Health check
    if ($method === 'GET' && in_array($path, ['/', '/health', '/api', '/api/health'], true)) {
        (new HealthController(new HealthService(new HealthRepository())))->show();
        exit;
    }

    // Token CSRF
    if ($method === 'GET' && in_array($path, ['/csrf', '/api/csrf'], true)) {
        (new CsrfController())->show();
        exit;
    }

    // ATL-004 — Autenticação e recuperação de conta
    if (str_starts_with($path, '/api/auth/')) {
        $pdo = $requireDb();
        $authController = new AuthController(
            new AuthService(
                $pdo,
                new UserRepository($pdo),
                new ProfessionalRepository($pdo),
                new CompanyRepository($pdo),
                new Mailer()
            )
        );

        if ($method === 'POST' && $path === '/api/auth/register') {
            $authController->register();
            exit;
        }
        if ($method === 'POST' && $path === '/api/auth/login') {
            $authController->login();
            exit;
        }
        if ($method === 'POST' && $path === '/api/auth/logout') {
            $authController->logout();
            exit;
        }
        if ($method === 'GET' && $path === '/api/auth/me') {
            $authController->me();
            exit;
        }
        if ($method === 'POST' && $path === '/api/auth/recovery/request') {
            $authController->requestRecovery();
            exit;
        }
        if ($method === 'POST' && $path === '/api/auth/recovery/reset') {
            $authController->resetPassword();
            exit;
        }
    }

    // ATL-005 — Perfil profissional e visibilidade
    if (str_starts_with($path, '/api/professional/')) {
        $pdo = $requireDb();
        $professionalController = new ProfessionalController(
            new ProfessionalService(
                new ProfessionalRepository($pdo),
                new UserRepository($pdo)
            )
        );

        if ($method === 'GET' && $path === '/api/professional/profile') {
            $professionalController->show();
            exit;
        }
        if ($method === 'PUT' && $path === '/api/professional/profile') {
            $professionalController->update();
            exit;
        }
        if ($method === 'PATCH' && $path === '/api/professional/visibility') {
            $professionalController->updateVisibility();
            exit;
        }
        if ($method === 'PUT' && $path === '/api/professional/education') {
            $professionalController->updateEducation();
            exit;
        }
        if ($method === 'PUT' && $path === '/api/professional/projects') {
            $professionalController->updateProjects();
            exit;
        }
        if ($method === 'PUT' && $path === '/api/professional/certifications') {
            $professionalController->updateCertifications();
            exit;
        }
        if ($method === 'PUT' && $path === '/api/professional/experiences') {
            $professionalController->updateExperiences();
            exit;
        }
        if ($method === 'PUT' && $path === '/api/professional/extracurriculars') {
            $professionalController->updateExtracurriculars();
            exit;
        }
        if ($method === 'PUT' && $path === '/api/professional/languages') {
            $professionalController->updateLanguages();
            exit;
        }
    }

    if ($method === 'GET' && in_array($path, ['/skills', '/api/skills'], true)) {
        $pdo = $requireDb();
        (new SkillController(new SkillService(new SkillRepository($pdo))))->index();
        exit;
    }

    // ATL-006 — Perfil empresarial único
    if (str_starts_with($path, '/api/company/')) {
        $pdo = $requireDb();
        $companyController = new CompanyController(
            new CompanyService(new CompanyRepository($pdo))
        );

        if ($method === 'GET' && $path === '/api/company/profile') {
            $companyController->show();
            exit;
        }
        if ($method === 'PUT' && $path === '/api/company/profile') {
            $companyController->update();
            exit;
        }
    }

    Response::error('Rota não encontrada.', 404);
} catch (HttpException $e) {
    Response::error($e->getMessage(), $e->statusCode, $e->errors);
} catch (Throwable $e) {
    error_log('[Atalaia API] ' . $e->getMessage());
    Response::error(
        $debug ? $e->getMessage() : 'Erro interno do servidor.',
        500
    );
}
