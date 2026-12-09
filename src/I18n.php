<?php

declare(strict_types=1);

namespace CgmAi;

/**
 * Textos do site por idioma (arquivos em lang/).
 */
final class I18n
{
    public const IDIOMAS = ['pt', 'en'];

    private static string $lang = 'pt';
    /** @var array<string, array<string, mixed>> */
    private static array $cache = [];

    public static function use(string $lang): void
    {
        self::$lang = in_array($lang, self::IDIOMAS, true) ? $lang : 'pt';
    }

    public static function lang(): string
    {
        return self::$lang;
    }

    /**
     * Busca um texto por chave com pontos (ex.: "form.erros.email").
     * Se a chave não existir, devolve a própria chave.
     */
    public static function get(string $chave): mixed
    {
        $valor = self::dicionario();
        foreach (explode('.', $chave) as $parte) {
            if (!is_array($valor) || !array_key_exists($parte, $valor)) {
                return $chave;
            }
            $valor = $valor[$parte];
        }
        return $valor;
    }

    /** @return array<string, mixed> */
    private static function dicionario(): array
    {
        return self::$cache[self::$lang] ??= require dirname(__DIR__) . '/lang/' . self::$lang . '.php';
    }
}
