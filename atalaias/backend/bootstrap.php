<?php

declare(strict_types=1);

require_once __DIR__ . '/config/env.php';

loadEnvFile(dirname(__DIR__) . '/.env');

$composerAutoload = __DIR__ . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefixes = [
            'Atalaia\\Controllers\\' => __DIR__ . '/controllers/',
            'Atalaia\\Services\\' => __DIR__ . '/services/',
            'Atalaia\\Repositories\\' => __DIR__ . '/repositories/',
            'Atalaia\\Support\\' => __DIR__ . '/support/',
        ];

        foreach ($prefixes as $prefix => $baseDir) {
            if (str_starts_with($class, $prefix)) {
                $relative = substr($class, strlen($prefix));
                $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
                if (is_file($file)) {
                    require_once $file;
                }
                return;
            }
        }
    });
}

$databaseConfig = __DIR__ . '/config/database.php';
if (is_file($databaseConfig)) {
    require_once $databaseConfig;
}
