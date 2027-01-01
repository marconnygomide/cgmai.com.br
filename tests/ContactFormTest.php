<?php

declare(strict_types=1);

use CgmAi\ContactForm;
use PHPUnit\Framework\TestCase;

final class ContactFormTest extends TestCase
{
    private function valido(array $sobrescrever = []): array
    {
        return array_merge([
            'nome' => 'Ana Souza',
            'empresa' => 'ACME',
            'email' => 'ana@acme.com.br',
            'telefone' => '(31) 99999-0000',
            'servico' => 'platform',
            'mensagem' => 'Quero automatizar o atendimento da empresa.',
            'consentimento' => '1',
            'website' => '',
        ], $sobrescrever);
    }

    public function testDadosValidosSemErros(): void
    {
        $r = ContactForm::validate($this->valido());
        self::assertSame([], $r['errors']);
        self::assertSame('Ana Souza', $r['data']['nome']);
        self::assertSame('platform', $r['data']['servico']);
    }

    public function testCamposObrigatorios(): void
    {
        $r = ContactForm::validate([]);
        foreach (['nome', 'email', 'servico', 'mensagem', 'consentimento'] as $campo) {
            self::assertArrayHasKey($campo, $r['errors'], $campo);
        }
        self::assertArrayNotHasKey('empresa', $r['errors']);
        self::assertArrayNotHasKey('telefone', $r['errors']);
    }

    public function testEmailInvalido(): void
    {
        $r = ContactForm::validate($this->valido(['email' => 'ana@']));
        self::assertArrayHasKey('email', $r['errors']);
    }

    public function testServicoForaDaLista(): void
    {
        $r = ContactForm::validate($this->valido(['servico' => 'hacker']));
        self::assertArrayHasKey('servico', $r['errors']);
    }

    public function testHoneypotPreenchidoEhSpam(): void
    {
        $r = ContactForm::validate($this->valido(['website' => 'http://spam']));
        self::assertArrayHasKey('spam', $r['errors']);
    }

    public function testRemoveQuebrasDeLinhaDeNomeEEmail(): void
    {
        $r = ContactForm::validate($this->valido([
            'nome' => "Ana\r\nBcc: x@y.com",
            'email' => "ana@acme.com.br\r\nBcc: x@y.com",
        ]));
        self::assertStringNotContainsString("\n", $r['data']['nome']);
        self::assertStringNotContainsString("\r", $r['data']['nome']);
        self::assertArrayHasKey('email', $r['errors']);
    }

    public function testMensagemCurtaEValoresNaoTexto(): void
    {
        $r = ContactForm::validate($this->valido(['mensagem' => 'oi', 'nome' => ['x']]));
        self::assertArrayHasKey('mensagem', $r['errors']);
        self::assertArrayHasKey('nome', $r['errors']);
    }

    public function testAceitaNovosInteresses(): void
    {
        foreach (array_keys(ContactForm::SERVICOS) as $chave) {
            $r = ContactForm::validate($this->valido(['servico' => $chave]));
            self::assertArrayNotHasKey('servico', $r['errors'], $chave);
        }
        self::assertSame(['start', 'piloto', 'assistida', 'platform', 'site', 'outro'], array_keys(ContactForm::SERVICOS));
        $r = ContactForm::validate($this->valido(['servico' => 'agents']));
        self::assertArrayHasKey('servico', $r['errors']);
    }

    public function testRamoOpcionalEValidado(): void
    {
        foreach (['', 'clinicas'] as $ramo) {
            $r = ContactForm::validate($this->valido(['ramo' => $ramo]));
            self::assertArrayNotHasKey('ramo', $r['errors'], $ramo);
            self::assertSame($ramo, $r['data']['ramo']);
        }
        self::assertSame('', ContactForm::validate($this->valido())['data']['ramo']);
        foreach (['padaria', ['x']] as $ramo) {
            $r = ContactForm::validate($this->valido(['ramo' => $ramo]));
            self::assertArrayHasKey('ramo', $r['errors']);
        }
    }

    public function testPreselecaoSoAceitaChavesDaLista(): void
    {
        self::assertSame(['servico' => 'platform', 'ramo' => 'outro'], ContactForm::preselecao(['interesse' => 'platform', 'ramo' => 'outro']));
        self::assertSame(['servico' => '', 'ramo' => ''], ContactForm::preselecao(['interesse' => '<b>x</b>', 'ramo' => 'zzz']));
        self::assertSame(['servico' => '', 'ramo' => ''], ContactForm::preselecao([]));
        self::assertSame(['servico' => '', 'ramo' => ''], ContactForm::preselecao(['interesse' => ['platform'], 'ramo' => 1]));
    }
}
