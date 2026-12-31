<?php

declare(strict_types=1);

namespace Atalaia\Services;

use Atalaia\Repositories\CompanyRepository;
use Atalaia\Repositories\ProfessionalRepository;
use Atalaia\Repositories\UserRepository;
use Atalaia\Support\Authorization;
use Atalaia\Support\HttpException;
use Atalaia\Support\Mailer;
use Atalaia\Support\Session;
use Atalaia\Support\Validator;
use PDO;
use Throwable;

class AuthService
{
    private const RECOVERY_TTL_SECONDS = 1800; // 30 minutos

    private readonly Mailer $mailer;

    public function __construct(
        private readonly PDO $pdo,
        private readonly UserRepository $userRepository,
        private readonly ProfessionalRepository $professionalRepository,
        private readonly CompanyRepository $companyRepository,
        ?Mailer $mailer = null
    ) {
        $this->mailer = $mailer ?? new Mailer();
    }

    public function register(array $input): array
    {
        $name = isset($input['name']) ? trim((string) $input['name']) : '';
        $email = isset($input['email']) ? strtolower(trim((string) $input['email'])) : '';
        $password = isset($input['password']) ? (string) $input['password'] : '';
        $phone = isset($input['phone']) && trim((string) $input['phone']) !== ''
            ? trim((string) $input['phone'])
            : null;
        $userType = isset($input['user_type']) ? trim((string) $input['user_type']) : '';
        $termsAccepted = $input['terms_accepted'] ?? false;
        $privacyAccepted = $input['privacy_accepted'] ?? false;

        // Proíbe explicitamente cadastro público com papel admin.
        $validator = (new Validator())
            ->required('name', $name, 'Nome')
            ->maxLength('name', $name, 120, 'Nome')
            ->required('email', $email, 'E-mail')
            ->email('email', $email, 'E-mail')
            ->maxLength('email', $email, 190, 'E-mail')
            ->required('password', $password, 'Senha')
            ->minLength('password', $password, 8, 'Senha')
            ->required('user_type', $userType, 'Tipo de conta')
            ->inList(
                'user_type',
                $userType,
                [Authorization::ROLE_PROFESSIONAL, Authorization::ROLE_COMPANY],
                'Tipo de conta'
            )
            ->accepted('terms_accepted', $termsAccepted, 'os termos de uso')
            ->accepted('privacy_accepted', $privacyAccepted, 'a política de privacidade');

        if ($phone !== null) {
            $validator->maxLength('phone', $phone, 30, 'Telefone');
        }

        if ($validator->fails()) {
            throw new HttpException('Dados de cadastro inválidos.', 422, $validator->errors());
        }

        if ($this->userRepository->findByEmail($email) !== null) {
            throw new HttpException('Já existe uma conta cadastrada com este e-mail.', 409, [
                'email' => 'E-mail já cadastrado.',
            ]);
        }

        $now = gmdate('Y-m-d H:i:s');
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $this->pdo->beginTransaction();
        try {
            $userId = $this->userRepository->create([
                'name' => $name,
                'email' => $email,
                'password_hash' => $passwordHash,
                'phone' => $phone,
                'user_type' => $userType,
                'terms_accepted_at' => $now,
                'privacy_accepted_at' => $now,
            ]);

            if ($userType === Authorization::ROLE_PROFESSIONAL) {
                $this->professionalRepository->createEmpty($userId);
            } else {
                $companyName = isset($input['company_name']) && trim((string) $input['company_name']) !== ''
                    ? trim((string) $input['company_name'])
                    : $name;
                $this->companyRepository->createEmpty($userId, $companyName);
            }

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }

        $userPayload = [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'user_type' => $userType,
        ];

        Session::start();
        Session::regenerate();
        Session::set('user', $userPayload);

        return $userPayload;
    }

    public function login(array $input): array
    {
        $email = isset($input['email']) ? strtolower(trim((string) $input['email'])) : '';
        $password = isset($input['password']) ? (string) $input['password'] : '';

        $validator = (new Validator())
            ->required('email', $email, 'E-mail')
            ->email('email', $email, 'E-mail')
            ->required('password', $password, 'Senha');

        if ($validator->fails()) {
            throw new HttpException('Credenciais inválidas.', 422, $validator->errors());
        }

        $user = $this->userRepository->findByEmail($email);
        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            throw new HttpException('E-mail ou senha inválidos.', 401);
        }

        $userPayload = [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
            'user_type' => (string) $user['user_type'],
        ];

        Session::start();
        Session::regenerate();
        Session::set('user', $userPayload);

        return $userPayload;
    }

    public function logout(): void
    {
        Session::start();
        Session::destroy();
    }

    public function currentUser(): array
    {
        $sessionUser = Authorization::requireAuth();
        $user = $this->userRepository->findById((int) $sessionUser['id']);
        if ($user === null) {
            Session::destroy();
            throw new HttpException('Sessão inválida.', 401);
        }

        return [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
            'phone' => $user['phone'],
            'user_type' => (string) $user['user_type'],
            'created_at' => $user['created_at'],
        ];
    }

    /**
     * Nunca revela se o e-mail existe na base.
     * Invalida tokens anteriores e gera token de uso único válido por 30 minutos.
     */
    public function requestPasswordRecovery(array $input): array
    {
        $email = isset($input['email']) ? strtolower(trim((string) $input['email'])) : '';

        $validator = (new Validator())
            ->required('email', $email, 'E-mail')
            ->email('email', $email, 'E-mail');

        if ($validator->fails()) {
            throw new HttpException('Informe um e-mail válido.', 422, $validator->errors());
        }

        $user = $this->userRepository->findByEmail($email);
        if ($user !== null) {
            $nowUtc = gmdate('Y-m-d H:i:s');
            $expiresAtUtc = gmdate('Y-m-d H:i:s', time() + self::RECOVERY_TTL_SECONDS);
            $rawToken = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $rawToken);

            $this->userRepository->invalidateActiveRecoveryTokens((int) $user['id'], $nowUtc);
            $this->userRepository->createRecoveryToken((int) $user['id'], $tokenHash, $expiresAtUtc);

            $appUrl = rtrim((string) (env('APP_URL', 'http://localhost:5173') ?? 'http://localhost:5173'), '/');
            $resetUrl = $appUrl . '/recuperar/redefinir?token=' . urlencode($rawToken);
            $name = (string) $user['name'];
            $body = "Olá, {$name}.\n\n"
                . "Recebemos um pedido para redefinir a senha da sua conta na Atalaia STEM.\n\n"
                . "Acesse o link abaixo em até 30 minutos:\n{$resetUrl}\n\n"
                . "Se você não solicitou esta recuperação, ignore este e-mail.\n";

            try {
                $this->mailer->send(
                    (string) $user['email'],
                    'Recuperação de conta — Atalaia STEM',
                    $body
                );
            } catch (Throwable $e) {
                error_log('[Atalaia Mail] ' . $e->getMessage());
            }
        }

        return [
            'status' => 'ok',
            'message' => 'Se o e-mail estiver cadastrado, enviaremos instruções para recuperação da conta.',
        ];
    }

    public function resetPassword(array $input): array
    {
        $rawToken = isset($input['token']) ? trim((string) $input['token']) : '';
        $newPassword = isset($input['password']) ? (string) $input['password'] : '';

        $validator = (new Validator())
            ->required('token', $rawToken, 'Token de recuperação')
            ->required('password', $newPassword, 'Nova senha')
            ->minLength('password', $newPassword, 8, 'Nova senha');

        if ($validator->fails()) {
            throw new HttpException('Dados inválidos para redefinição de senha.', 422, $validator->errors());
        }

        $nowUtc = gmdate('Y-m-d H:i:s');
        $tokenHash = hash('sha256', $rawToken);
        $record = $this->userRepository->findValidRecoveryToken($tokenHash, $nowUtc);

        if ($record === null) {
            throw new HttpException('Token inválido, expirado ou já utilizado.', 400);
        }

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $this->pdo->beginTransaction();
        try {
            $this->userRepository->updatePassword((int) $record['user_id'], $passwordHash);
            $this->userRepository->markRecoveryTokenUsed((int) $record['id'], $nowUtc);
            $this->userRepository->invalidateActiveRecoveryTokens((int) $record['user_id'], $nowUtc);
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }

        return [
            'status' => 'ok',
            'message' => 'Senha atualizada com sucesso.',
        ];
    }
}
