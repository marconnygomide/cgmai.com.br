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
        return ['home' => ['en/index.php']];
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

    /** Trecho do HTML da seção com o id dado até a próxima <section. */
    private function secao(string $html, string $id): string
    {
        $inicio = strpos($html, 'id="' . $id . '"');
        self::assertNotFalse($inicio, "seção #{$id} ausente");
        $fim = strpos($html, '<section', $inicio + 1);
        return substr($html, $inicio, $fim === false ? null : $fim - $inicio);
    }
}
