<?php

declare(strict_types=1);

namespace CgmAi;

/**
 * Token anti-CSRF guardado na sessão.
 */
final class Csrf
{
    private const CHAVE = 'csrf';

    public static function token(): string
    {
        if (empty($_SESSION[self::CHAVE]) || !is_string($_SESSION[self::CHAVE])) {
            $_SESSION[self::CHAVE] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::CHAVE];
    }

    public static function validate(?string $token): bool
    {
        $esperado = $_SESSION[self::CHAVE] ?? null;
        if (!is_string($esperado) || $esperado === '' || $token === null || $token === '') {
            return false;
        }
        return hash_equals($esperado, $token);
    }
}
