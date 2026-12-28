<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Renderiza as páginas públicas pelo PHP CLI e confere estrutura, links e idioma.
 */
final class PaginasTest extends TestCase
{
    private const RAIZ = __DIR__ . '/..';
    private const TESTE_WHATSAPP = 'https://wa.me/5531990997365?text=oi';
    /** Palavras que denunciam português esquecido na versão em inglês. */
    private const SINAIS_PT = ['você', 'empresa', 'ção', 'Seu ramo', 'Conte como'];

    /** Ordem das seções da home. */
    private const ORDEM_HOME = ['topo', 'areas', 'platform', 'precos', 'segmentos', 'sites', 'como-trabalhamos', 'faq', 'contato'];

    /** @var array<string, string> */
    private static array $cache = [];

    public static function renderizar(string $script): string
    {
        if (isset(self::$cache[$script])) {
            return self::$cache[$script];
        }
        $processo = proc_open(
            [PHP_BINARY, 'public/' . $script],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            self::RAIZ,
        );
        self::assertIsResource($processo);
        $html = stream_get_contents($pipes[1]);
        $erros = stream_get_contents($pipes[2]);
        $codigo = proc_close($processo);
        self::assertSame(0, $codigo, "Falha ao renderizar {$script}: {$erros}");
        self::assertStringNotContainsString('Warning:', $html, $script);
        self::assertStringNotContainsString('Deprecated:', $html, $script);
        return self::$cache[$script] = $html;
    }

    /** @return array<string, array{string}> */
    public static function homes(): array
    {
        return ['pt' => ['index.php'], 'en' => ['en/index.php']];
    }

    /** @return array<string, array{string}> */
    public static function paginasEmIngles(): array
    {
        return ['home' => ['en/index.php'], 'platform' => ['en/platform/index.php']];
    }

    public function testHomeRenderizaNosDoisIdiomas(): void
    {
        self::assertStringContainsString('<html lang="pt-BR">', self::renderizar('index.php'));
        self::assertStringContainsString('<html lang="en">', self::renderizar('en/index.php'));
    }

    /** @dataProvider homes */
    public function testMenuDaHome(string $script): void
    {
        $html = self::renderizar($script);
        foreach (['platform', 'areas', 'precos', 'segmentos', 'contato'] as $ancora) {
            self::assertStringContainsString('href="#' . $ancora . '"', $html, $ancora);
        }
    }

    /** @dataProvider homes */
    public function testSecaoAreas(string $script): void
    {
        $html = self::renderizar($script);
        self::assertStringContainsString('id="areas"', $html);
        foreach (['atendimento', 'comercial', 'financeiro', 'controladoria', 'marketing'] as $area) {
            self::assertSame(1, substr_count($html, 'data-area="' . $area . '"'), $area);
        }
        self::assertStringContainsString($script === 'index.php' ? 'Controladoria' : 'Controlling', $html);
    }

    /** @dataProvider homes */
    public function testHeroTemTesteNoWhatsapp(string $script): void
    {
        $hero = $this->secao(self::renderizar($script), 'topo');
        self::assertStringContainsString(self::TESTE_WHATSAPP, $hero);
        self::assertStringContainsString('href="#contato"', $hero);
    }

    /** @dataProvider paginasEmIngles */
    public function testInglesSemPortugues(string $script): void
    {
        // Só o que o visitante lê: texto, alt, aria-label, title e meta content (nomes de campos são código).
        $html = self::renderizar($script);
        preg_match_all('/\b(?:alt|aria-label|title|content|placeholder)="([^"]*)"/', $html, $atributos);
        $legivel = strip_tags($html) . ' ' . implode(' ', $atributos[1]);
        foreach (self::SINAIS_PT as $sinal) {
            self::assertStringNotContainsString($sinal, $legivel, "{$script} contém \"{$sinal}\"");
        }
    }

    /** @dataProvider homes */
    public function testPlatformNaHome(string $script): void
    {
        $html = self::renderizar($script);
        $platform = substr($html, (int) strpos($html, 'id="platform"'));
        self::assertStringContainsString('id="platform"', $html);
        foreach (['knowledge', 'connect', 'engage', 'agents', 'rag', 'mcp', 'atendimento'] as $id) {
            self::assertStringContainsString('id="' . $id . '"', $platform, $id);
        }
        $url = $script === 'index.php' ? '/platform/' : '/en/platform/';
        self::assertStringContainsString('href="' . $url . '"', $platform);
        self::assertStringContainsString(self::TESTE_WHATSAPP, $platform);
        self::assertStringContainsString('CGM AI Platform', $platform);
    }

    /** @dataProvider homes */
    public function testAgentsMantidoComoAncora(string $script): void
    {
        self::assertSame(1, substr_count(self::renderizar($script), 'id="agents"'));
    }

    /** @dataProvider homes */
    public function testPrecos(string $script): void
    {
        $precos = $this->secao(self::renderizar($script), 'precos');
        foreach (['R$ 1.999', 'R$ 667', 'R$ 797', 'R$ 7.900', 'Meta'] as $texto) {
            self::assertStringContainsString($texto, $precos, $texto);
        }
        foreach (['projeto', 'platform', 'implementacao'] as $chave) {
            self::assertStringContainsString('href="?interesse=' . $chave . '#contato"', $precos, $chave);
        }
        self::assertSame(1, substr_count($precos, 'data-destaque'));
    }

    /** @dataProvider homes */
    public function testSites(string $script): void
    {
        self::assertStringContainsString('href="?interesse=site#contato"', $this->secao(self::renderizar($script), 'sites'));
    }

    /** @dataProvider homes */
    public function testFaq(string $script): void
    {
        self::assertSame(6, substr_count($this->secao(self::renderizar($script), 'faq'), '<details'));
    }

    /** @dataProvider homes */
    public function testComoTrabalhamosCitaPiloto(string $script): void
    {
        $secao = $this->secao(self::renderizar($script), 'como-trabalhamos');
        self::assertStringContainsString($script === 'index.php' ? 'escopo fechado' : 'fixed scope', $secao);
    }

    /** @dataProvider homes */
    public function testOrdemDasSecoes(string $script): void
    {
        $html = self::renderizar($script);
        $ordem = self::ORDEM_HOME;
        $posicoes = array_map(static fn (string $id): int|false => strpos($html, 'id="' . $id . '"'), $ordem);
        self::assertNotContains(false, $posicoes, implode(',', $ordem));
        $ordenadas = $posicoes;
        sort($ordenadas);
        self::assertSame($ordenadas, $posicoes);
    }

    /** @dataProvider homes */
    public function testSegmentos(string $script): void
    {
        $secao = $this->secao(self::renderizar($script), 'segmentos');
        foreach (['restaurantes', 'clinicas', 'agencias', 'corretores'] as $ramo) {
            $inicio = strpos($secao, 'data-segmento="' . $ramo . '"');
            self::assertNotFalse($inicio, $ramo);
            $fim = strpos($secao, '</article>', $inicio);
            $card = substr($secao, $inicio, $fim - $inicio);
            $linhas = substr_count($card, 'cena-linha');
            self::assertGreaterThanOrEqual(3, $linhas, $ramo);
            self::assertLessThanOrEqual(4, $linhas, $ramo);
            self::assertStringContainsString(self::TESTE_WHATSAPP, $card, $ramo);
        }
        self::assertStringContainsString('href="?ramo=outro#contato"', $secao);
        self::assertStringContainsString($script === 'index.php' ? 'Exemplo ilustrativo' : 'Illustrative example', $secao);
    }

    /** @dataProvider homes */
    public function testSegmentosSemProdutoDeTerceiros(string $script): void
    {
        $secao = $this->secao(self::renderizar($script), 'segmentos');
        foreach (['Mercado Livre', 'Neusa', 'Imobi', 'Pix'] as $nome) {
            self::assertStringNotContainsString($nome, $secao, $nome);
        }
    }

    /** @return array<string, array{string, string}> */
    public static function paginasPlatform(): array
    {
        return ['pt' => ['platform/index.php', 'pt'], 'en' => ['en/platform/index.php', 'en']];
    }

    /** @dataProvider paginasPlatform */
    public function testPaginaPlatform(string $script, string $lang): void
    {
        $html = self::renderizar($script);
        $pt = $lang === 'pt';
        self::assertMatchesRegularExpression('#<h1[^>]*>[^<]*CGM AI Platform#', $html);
        $canonico = 'https://cgmai.com.br' . ($pt ? '/platform/' : '/en/platform/');
        self::assertStringContainsString('<link rel="canonical" href="' . $canonico . '">', $html);
        self::assertStringContainsString('hreflang="pt-BR" href="https://cgmai.com.br/platform/"', $html);
        self::assertStringContainsString('hreflang="en" href="https://cgmai.com.br/en/platform/"', $html);
        self::assertStringContainsString('<meta property="og:url" content="' . $canonico . '">', $html);
        foreach (['knowledge', 'connect', 'engage', 'agents'] as $id) {
            self::assertStringContainsString('id="' . $id . '"', $html, $id);
        }
        self::assertStringContainsString($pt ? 'Como começa' : 'How it starts', $html);
        self::assertStringContainsString(self::TESTE_WHATSAPP, $html);
        self::assertStringContainsString($pt ? 'fictícios' : 'fictitious', $html);
        self::assertStringContainsString('R$ 667', $html);
        self::assertStringContainsString('href="' . ($pt ? '/' : '/en/') . '?interesse=platform#contato"', $html);
        self::assertStringContainsString('href="' . ($pt ? '/' : '/en/') . '#areas"', $html);
        self::assertStringContainsString('<a href="/platform/" hreflang="pt"', $html);
        self::assertStringContainsString('<a href="/en/platform/" hreflang="en"', $html);
    }

    public function testPrivacidadeCitaOsDadosDoFormulario(): void
    {
        $pt = strip_tags(self::renderizar('privacidade.php'));
        self::assertStringContainsString('ramo da empresa', $pt);
        self::assertStringContainsString('o que você procura', $pt);
        $en = strip_tags(self::renderizar('en/privacy.php'));
        self::assertStringContainsString('industry', $en);
        self::assertStringContainsString('what you are looking for', $en);
    }

    /** Trecho do HTML da seção com o id dado até a próxima <section. */
    private function secao(string $html, string $id): string
    {
        $inicio = strpos($html, 'id="' . $id . '"');
        self::assertNotFalse($inicio, "seção #{$id} ausente");
        $fim = strpos($html, '<section', $inicio + 1);
        return substr($html, $inicio, $fim === false ? null : $fim - $inicio);
    }
}
