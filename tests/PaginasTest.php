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
    private const ORDEM_HOME = ['topo', 'faixa-pacotes', 'areas', 'platform', 'precos', 'segmentos', 'sites', 'como-trabalhamos', 'faq', 'contato'];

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
        return ['home' => ['en/index.php'], 'platform' => ['en/platform/index.php'], 'packages' => ['en/packages/index.php']];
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
        $pt = $script === 'index.php';
        $html = self::renderizar($script);
        $precos = $this->secao($html, 'precos');
        $valores = $pt
            ? ['R$ 300', 'R$ 3.000', 'R$ 10.000', 'R$ 667/mês', 'Meta']
            : ['US$ 55', 'US$ 550', 'US$ 1,750', 'US$ 120/month', 'Meta'];
        foreach ($valores as $texto) {
            self::assertStringContainsString($texto, $precos, $texto);
        }
        foreach (['R$ 1.999', 'R$ 7.900', 'R$ 797', 'US$ 140', '13069850843'] as $antigo) {
            self::assertStringNotContainsString($antigo, $html, $antigo);
        }
        self::assertStringContainsString('https://wa.me/5531990997365?text=', $precos);
        self::assertStringContainsString('https://wa.me/5531980301211?text=', $precos);
        self::assertStringContainsString('href="' . ($pt ? '/pacotes/' : '/en/packages/') . '"', $precos);
        self::assertSame(1, substr_count($precos, 'data-destaque'));
        $faixa = $this->secao($html, 'faixa-pacotes');
        self::assertStringContainsString($pt ? 'R$ 300' : 'US$ 55', $faixa);
        self::assertStringContainsString('href="#precos"', $faixa);
    }

    /** @return array<string, array{string, string}> */
    public static function paginasPacotes(): array
    {
        return ['pt' => ['pacotes/index.php', 'pt'], 'en' => ['en/packages/index.php', 'en']];
    }

    /** @dataProvider paginasPacotes */
    public function testPaginaPacotes(string $script, string $lang): void
    {
        $html = self::renderizar($script);
        $pt = $lang === 'pt';
        $canonico = 'https://cgmai.com.br' . ($pt ? '/pacotes/' : '/en/packages/');
        self::assertStringContainsString('<link rel="canonical" href="' . $canonico . '">', $html);
        self::assertStringContainsString('hreflang="pt-BR" href="https://cgmai.com.br/pacotes/"', $html);
        self::assertStringContainsString('hreflang="en" href="https://cgmai.com.br/en/packages/"', $html);
        foreach (['MCP server', 'MCP client', 'Fine-tuning', 'Machine learning', 'MLOps', 'SAP + I' . ($pt ? 'A' : 'I')] as $servico) {
            self::assertStringContainsString($servico, $html, $servico);
        }
        foreach (['R$ 1.999', 'R$ 7.900', 'R$ 797', 'US$ 140'] as $antigo) {
            self::assertStringNotContainsString($antigo, $html, $antigo);
        }
        self::assertStringContainsString('https://wa.me/5531990997365?text=', $html);
    }

    /** @dataProvider homes */
    public function testSites(string $script): void
    {
        $sites = $this->secao(self::renderizar($script), 'sites');
        self::assertStringContainsString('https://wa.me/5531990997365?text=', $sites);
        self::assertStringContainsString($script === 'index.php' ? 'a partir de R$ 500' : 'from US$ 90', $sites);
    }

    /** @dataProvider homes */
    public function testFaq(string $script): void
    {
        self::assertSame(8, substr_count($this->secao(self::renderizar($script), 'faq'), '<details'));
    }

    /** @dataProvider homes */
    public function testComoTrabalhamosCitaPiloto(string $script): void
    {
        $secao = $this->secao(self::renderizar($script), 'como-trabalhamos');
        self::assertStringContainsString($script === 'index.php' ? 'escopo fechado' : 'fixed scope', $secao);
        self::assertStringContainsString('Start', $secao);
        self::assertStringContainsString($script === 'index.php' ? 'Piloto' : 'Pilot', $secao);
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
        self::assertStringContainsString($pt ? 'R$ 667' : 'US$ 120', $html);
        self::assertStringContainsString($pt ? 'R$ 797' : 'US$ 140', $html);
        self::assertStringNotContainsString('13069850843', $html);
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
