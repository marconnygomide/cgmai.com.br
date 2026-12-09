<?php

declare(strict_types=1);

use CgmAi\Csrf;
use PHPUnit\Framework\TestCase;

final class CsrfTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testTokenValidaQuandoIgual(): void
    {
        $token = Csrf::token();
        self::assertSame(64, strlen($token));
        self::assertSame($token, Csrf::token());
        self::assertTrue(Csrf::validate($token));
    }

    public function testTokenInvalidoQuandoDiferenteOuNulo(): void
    {
        Csrf::token();
        self::assertFalse(Csrf::validate('abc'));
        self::assertFalse(Csrf::validate(null));
        self::assertFalse(Csrf::validate(''));
    }

    public function testInvalidoSemTokenNaSessao(): void
    {
        self::assertFalse(Csrf::validate(''));
    }
}
