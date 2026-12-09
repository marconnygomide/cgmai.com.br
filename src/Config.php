<?php

declare(strict_types=1);

namespace CgmAi;

use Dotenv\Dotenv;

/**
 * Leitura da configuração do arquivo .env (fora da raiz pública).
 */
final class Config
{
    private static bool $carregado = false;

    public static function load(string $baseDir): void
    {
        if (self::$carregado) {
            return;
        }
        Dotenv::createImmutable($baseDir)->safeLoad();
        self::$carregado = true;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $valor = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($valor === false || $valor === null || $valor === '') {
            return $default;
        }
        return (string) $valor;
    }
}
