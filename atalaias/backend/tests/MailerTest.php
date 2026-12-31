<?php

declare(strict_types=1);

use Atalaia\Support\Mailer;
use PHPUnit\Framework\TestCase;

final class MailerTest extends TestCase
{
    public function testLogDriverWritesMessageWithoutSending(): void
    {
        $path = sys_get_temp_dir() . '/atalaia-mailer-test.log';
        if (is_file($path)) {
            unlink($path);
        }

        $mailer = new Mailer('log', $path);
        $mailer->send('ada@atalaia.org', 'Recuperação de conta — Atalaia STEM', "Link: http://localhost/recuperar\n");

        $this->assertFileExists($path);
        $contents = (string) file_get_contents($path);
        $this->assertStringContainsString('ada@atalaia.org', $contents);
        $this->assertStringContainsString('Recuperação de conta', $contents);
        $this->assertStringContainsString('http://localhost/recuperar', $contents);

        unlink($path);
    }
}
