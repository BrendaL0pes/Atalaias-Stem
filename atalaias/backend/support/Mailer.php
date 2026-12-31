<?php

declare(strict_types=1);

namespace Atalaia\Support;

use RuntimeException;

final class Mailer
{
    public function __construct(
        private readonly ?string $driver = null,
        private readonly ?string $logPath = null
    ) {
    }

    public function send(string $to, string $subject, string $textBody): void
    {
        $driver = strtolower($this->driver ?? (string) (env('MAIL_DRIVER', 'log') ?? 'log'));

        if ($driver === 'null' || $driver === 'none') {
            return;
        }

        if ($driver !== 'smtp') {
            $this->writeLog($to, $subject, $textBody);
            return;
        }

        $host = trim((string) (env('MAIL_HOST') ?? ''));
        if ($host === '') {
            $this->writeLog($to, $subject, $textBody);
            return;
        }

        $this->sendSmtp($to, $subject, $textBody, $host);
    }

    private function writeLog(string $to, string $subject, string $textBody): void
    {
        $path = $this->logPath ?? dirname(__DIR__) . '/storage/mail.log';
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $entry = sprintf(
            "[%s] para=%s assunto=%s\n%s\n---\n",
            gmdate('Y-m-d H:i:s'),
            $to,
            $subject,
            $textBody
        );

        file_put_contents($path, $entry, FILE_APPEND | LOCK_EX);
    }

    private function sendSmtp(string $to, string $subject, string $textBody, string $host): void
    {
        $port = (int) (env('MAIL_PORT', '587') ?? '587');
        $username = (string) (env('MAIL_USERNAME') ?? '');
        $password = (string) (env('MAIL_PASSWORD') ?? '');
        $encryption = strtolower((string) (env('MAIL_ENCRYPTION', 'tls') ?? 'tls'));
        $from = (string) (env('MAIL_FROM_ADDRESS') ?? $username);
        $fromName = (string) (env('MAIL_FROM_NAME', 'Atalaia STEM') ?? 'Atalaia STEM');

        if ($from === '' || !filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Remetente ou destinatário de e-mail inválido.');
        }

        $remote = ($encryption === 'ssl' || $encryption === 'smtps')
            ? sprintf('ssl://%s:%d', $host, $port)
            : sprintf('tcp://%s:%d', $host, $port);

        $errno = 0;
        $errstr = '';
        $fp = @stream_socket_client($remote, $errno, $errstr, 20, STREAM_CLIENT_CONNECT);
        if ($fp === false) {
            throw new RuntimeException('Falha ao conectar no SMTP: ' . $errstr);
        }

        stream_set_timeout($fp, 20);

        try {
            $this->expect($fp, 220);
            $this->command($fp, 'EHLO atalaia.local', 250);

            if ($encryption === 'tls' || $encryption === 'starttls') {
                $this->command($fp, 'STARTTLS', 220);
                $crypto = stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                if ($crypto !== true) {
                    throw new RuntimeException('Falha ao iniciar STARTTLS.');
                }
                $this->command($fp, 'EHLO atalaia.local', 250);
            }

            if ($username !== '') {
                $this->command($fp, 'AUTH LOGIN', 334);
                $this->command($fp, base64_encode($username), 334);
                $this->command($fp, base64_encode($password), 235);
            }

            $this->command($fp, 'MAIL FROM:<' . $from . '>', 250);
            $this->command($fp, 'RCPT TO:<' . $to . '>', 250);
            $this->command($fp, 'DATA', 354);

            $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
            $headers = [
                'From: ' . sprintf('"%s" <%s>', addcslashes($fromName, '"'), $from),
                'To: <' . $to . '>',
                'Subject: ' . $encodedSubject,
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: 8bit',
            ];

            $normalizedBody = str_replace(["\r\n", "\r"], "\n", $textBody);
            $normalizedBody = preg_replace('/^\./m', '..', $normalizedBody) ?? $normalizedBody;
            $payload = implode("\r\n", $headers) . "\r\n\r\n" . str_replace("\n", "\r\n", $normalizedBody) . "\r\n.";
            fwrite($fp, $payload . "\r\n");
            $this->expect($fp, 250);
            $this->command($fp, 'QUIT', 221);
        } finally {
            fclose($fp);
        }
    }

    private function command($fp, string $line, int $expectedCode): void
    {
        fwrite($fp, $line . "\r\n");
        $this->expect($fp, $expectedCode);
    }

    private function expect($fp, int $expectedCode): void
    {
        $response = '';
        while (($line = fgets($fp, 2048)) !== false) {
            $response .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }

        $code = (int) substr($response, 0, 3);
        if ($code !== $expectedCode) {
            throw new RuntimeException('Resposta SMTP inesperada (' . $code . '): ' . trim($response));
        }
    }
}
