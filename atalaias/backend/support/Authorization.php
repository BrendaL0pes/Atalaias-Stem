<?php

declare(strict_types=1);

namespace Atalaia\Support;

final class Authorization
{
    public const ROLE_PROFESSIONAL = 'professional';
    public const ROLE_COMPANY = 'company';
    public const ROLE_ADMIN = 'admin';

    public static function requireAuth(): array
    {
        $user = Session::currentUser();
        if ($user === null) {
            Response::error('Autenticação necessária.', 401);
            exit;
        }

        return $user;
    }

    /**
     * @param string[] $allowedRoles
     */
    public static function requireRole(array $allowedRoles): array
    {
        $user = self::requireAuth();
        $role = (string) ($user['user_type'] ?? '');

        if (!in_array($role, $allowedRoles, true)) {
            Response::error('Acesso não autorizado para este perfil.', 403);
            exit;
        }

        return $user;
    }
}
