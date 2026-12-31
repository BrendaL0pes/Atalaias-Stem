<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class MysqlIntegrationTest extends TestCase
{
    public function testPdoMysqlExtensionIsAvailable(): void
    {
        $this->assertTrue(
            extension_loaded('pdo_mysql'),
            'A extensão pdo_mysql precisa estar habilitada no PHP CLI.'
        );
    }

    public function testDatabaseConnectsAndSkillsSeedExists(): void
    {
        if (!extension_loaded('pdo_mysql')) {
            $this->markTestSkipped('pdo_mysql indisponível.');
        }

        if (!function_exists('db')) {
            $this->markTestSkipped('backend/config/database.php não configurado.');
        }

        try {
            $pdo = db();
        } catch (Throwable $e) {
            $this->markTestSkipped('MySQL indisponível: ' . $e->getMessage());
        }

        $this->assertInstanceOf(PDO::class, $pdo);
        $count = (int) $pdo->query('SELECT COUNT(*) FROM skills')->fetchColumn();
        $this->assertGreaterThan(0, $count);
    }

    public function testRegisterLoginAndProfessionalProfileRoundtrip(): void
    {
        if (!extension_loaded('pdo_mysql') || !function_exists('db')) {
            $this->markTestSkipped('Ambiente MySQL indisponível.');
        }

        try {
            $pdo = db();
            $pdo->query('SELECT 1 FROM users LIMIT 1');
        } catch (Throwable $e) {
            $this->markTestSkipped('MySQL indisponível: ' . $e->getMessage());
        }

        $email = 'phpunit.prof.' . bin2hex(random_bytes(4)) . '@atalaia.test';
        $auth = new Atalaia\Services\AuthService(
            $pdo,
            new Atalaia\Repositories\UserRepository($pdo),
            new Atalaia\Repositories\ProfessionalRepository($pdo),
            new Atalaia\Repositories\CompanyRepository($pdo),
            new Atalaia\Support\Mailer('null')
        );

        $user = $auth->register([
            'name' => 'Ada Teste',
            'email' => $email,
            'password' => 'senhaSegura123',
            'user_type' => 'professional',
            'terms_accepted' => true,
            'privacy_accepted' => true,
        ]);

        $this->assertSame('professional', $user['user_type']);
        $this->assertSame($email, $user['email']);

        $logged = $auth->login([
            'email' => $email,
            'password' => 'senhaSegura123',
        ]);
        $this->assertSame($user['id'], $logged['id']);

        $service = new Atalaia\Services\ProfessionalService(
            new Atalaia\Repositories\ProfessionalRepository($pdo),
            new Atalaia\Repositories\UserRepository($pdo)
        );

        $profile = $service->updateEducation((int) $user['id'], [
            'education' => [[
                'institution' => 'UNICAMP',
                'course' => 'Ciência da Computação',
                'degree_level' => 'bacharelado',
                'is_current' => true,
            ]],
        ]);

        $this->assertCount(1, $profile['education']);
        $this->assertSame('UNICAMP', $profile['education'][0]['institution']);
        $this->assertFalse($profile['recommendation_readiness']['ready']);
    }
}
