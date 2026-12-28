<?php

declare(strict_types=1);

use CgmAi\Mailer;
use PHPUnit\Framework\TestCase;

final class MailerTest extends TestCase
{
    public function testListaDeCopiasIgnoraVaziosEInvalidos(): void
    {
        self::assertSame(
            ['a@b.com', 'c@d.org'],
            Mailer::listaDeEmails(' a@b.com, ,invalido, c@d.org '),
        );
        self::assertSame([], Mailer::listaDeEmails(null));
    }

    public function testCorpoTrazInteresseERamo(): void
    {
        $dados = ['nome' => 'Ana', 'empresa' => '', 'email' => 'ana@acme.com.br', 'telefone' => '',
            'servico' => 'platform', 'ramo' => 'clinicas', 'mensagem' => 'Quero conversar.'];
        $corpo = Mailer::corpo($dados);
        self::assertStringContainsString('Interesse: CGM AI Platform', $corpo);
        self::assertStringContainsString('Ramo: Clínicas', $corpo);
        self::assertStringContainsString('Ramo: -', Mailer::corpo(['ramo' => ''] + $dados));
    }
}
