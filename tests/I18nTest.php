<?php

declare(strict_types=1);

use CgmAi\ContactForm;
use CgmAi\I18n;
use PHPUnit\Framework\TestCase;

final class I18nTest extends TestCase
{
    protected function tearDown(): void
    {
        I18n::use('pt');
    }

    public function testPadraoEhPortugues(): void
    {
        I18n::use('pt');
        self::assertSame('Contato', I18n::get('menu.contato'));
        self::assertSame('/', I18n::get('home'));
    }

    public function testIngles(): void
    {
        I18n::use('en');
        self::assertSame('Contact', I18n::get('menu.contato'));
        self::assertSame('/en/', I18n::get('home'));
    }

    public function testIdiomaDesconhecidoViraPortugues(): void
    {
        I18n::use('xx');
        self::assertSame('pt', I18n::lang());
    }

    public function testChaveInexistenteDevolveAPropriaChave(): void
    {
        self::assertSame('nao.existe', I18n::get('nao.existe'));
    }

    public function testDicionariosTemAsMesmasChaves(): void
    {
        $pt = require dirname(__DIR__) . '/lang/pt.php';
        $en = require dirname(__DIR__) . '/lang/en.php';
        $chaves = static function (array $a, string $p = '') use (&$chaves): array {
            $r = [];
            foreach ($a as $k => $v) {
                $r[] = $p . $k;
                if (is_array($v) && !array_is_list($v)) {
                    $r = array_merge($r, $chaves($v, $p . $k . '.'));
                }
            }
            return $r;
        };
        self::assertSame($chaves($pt), $chaves($en));
        self::assertCount(count($pt['servicos']), $en['servicos']);
    }

    public function testErrosDoFormularioEmIngles(): void
    {
        I18n::use('en');
        $r = ContactForm::validate(['email' => 'x']);
        self::assertSame('Please enter a valid email address.', $r['errors']['email']);
    }
}
