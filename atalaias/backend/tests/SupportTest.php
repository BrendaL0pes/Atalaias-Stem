<?php

declare(strict_types=1);

use Atalaia\Support\Csrf;
use Atalaia\Support\Session;
use Atalaia\Support\Validator;
use PHPUnit\Framework\TestCase;

final class SupportTest extends TestCase
{
    protected function setUp(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $_SESSION = [];
        }
    }

    public function testValidatorDetectsMissingAndInvalidFields(): void
    {
        $validator = (new Validator())
            ->required('name', '', 'Nome')
            ->email('email', 'invalido', 'E-mail')
            ->minLength('password', '123', 8, 'Senha')
            ->inList('work_mode', 'alienigena', ['remote', 'hybrid', 'onsite'], 'Modalidade')
            ->accepted('terms', false, 'os termos');

        $this->assertTrue($validator->fails());
        $errors = $validator->errors();
        $this->assertArrayHasKey('name', $errors);
        $this->assertArrayHasKey('email', $errors);
        $this->assertArrayHasKey('password', $errors);
        $this->assertArrayHasKey('work_mode', $errors);
        $this->assertArrayHasKey('terms', $errors);
    }

    public function testValidatorPassesWithValidFields(): void
    {
        $validator = (new Validator())
            ->required('name', 'Ada Lovelace', 'Nome')
            ->email('email', 'ada@atalaia.org', 'E-mail')
            ->minLength('password', 'senhaSegura123', 8, 'Senha')
            ->inList('work_mode', 'remote', ['remote', 'hybrid', 'onsite'], 'Modalidade')
            ->accepted('terms', true, 'os termos');

        $this->assertTrue($validator->passes());
        $this->assertSame([], $validator->errors());
    }

    public function testCsrfGeneratesAndVerifiesToken(): void
    {
        Session::remove('_csrf_token');
        $token = Csrf::token();

        $this->assertGreaterThanOrEqual(64, strlen($token));
        $this->assertTrue(Csrf::verify($token));
        $this->assertFalse(Csrf::verify('token-invalido'));
        $this->assertFalse(Csrf::verify(null));
    }
}
