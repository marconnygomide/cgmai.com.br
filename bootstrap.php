<?php

declare(strict_types=1);

// Inicialização comum: autoload, .env e sessão.
require __DIR__ . '/vendor/autoload.php';

CgmAi\Config::load(__DIR__);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

/** Escapa texto para HTML. */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Texto traduzido do idioma atual. */
function t(string $chave): mixed
{
    return CgmAi\I18n::get($chave);
}
