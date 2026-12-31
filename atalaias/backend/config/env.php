<?php

declare(strict_types=1);

/**
 * Carregador minimalista de variáveis de ambiente (.env)
 * sem dependências externas, compatível com hospedagem compartilhada.
 */
function loadEnvFile(string $path): void
{
    if (!is_file($path)) {
        return;
    }

    $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $entry = parseEnvLine($line);
        if ($entry === null) {
            continue;
        }

        [$key, $value] = $entry;
        if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
        }
    }
}

/** @return array{0: string, 1: string}|null */
function parseEnvLine(string $line): ?array
{
    $trimmed = trim($line);
    if ($trimmed === '' || str_starts_with($trimmed, '#')) {
        $result = null;
    } else {
        $separatorPos = strpos($trimmed, '=');
        if ($separatorPos === false) {
            $result = null;
        } else {
            $key = trim(substr($trimmed, 0, $separatorPos));
            if ($key === '') {
                $result = null;
            } else {
                $value = trim(substr($trimmed, $separatorPos + 1));
                $length = strlen($value);
                if (
                    $length >= 2
                    && (($value[0] === '"' && $value[$length - 1] === '"')
                        || ($value[0] === "'" && $value[$length - 1] === "'"))
                ) {
                    $value = substr($value, 1, -1);
                }
                $result = [$key, $value];
            }
        }
    }
    return $result;
}

function env(string $key, ?string $default = null): ?string
{
    if (array_key_exists($key, $_ENV)) {
        $value = (string) $_ENV[$key];
    } else {
        $environmentValue = getenv($key);
        $value = $environmentValue !== false ? (string) $environmentValue : $default;
    }
    return $value;
}
