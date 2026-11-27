<?php

declare(strict_types=1);

namespace App\Core;

/**
 * PSR-4 Style Autoloader powered by spl_autoload_register
 */
final class Autoloader
{
    public static function register(): void
    {
        spl_autoload_register(static function (string $className): void {
            $prefix = 'App\\';
            if (!str_starts_with($className, $prefix)) {
                return;
            }

            $relativeClass = substr($className, strlen($prefix));
            $parts = explode('\\', $relativeClass);
            if (count($parts) < 2) {
                return;
            }

            $namespaceDir = strtolower(array_shift($parts));
            $filePath = dirname(__DIR__)
                . DIRECTORY_SEPARATOR . $namespaceDir
                . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $parts) . '.php';

            if (is_file($filePath)) {
                require_once $filePath;
            }
        });
    }
}
