<?php
declare(strict_types=1);
use CgmAi\I18n;

// Em páginas internas os links apontam para a home do idioma; na home, só a âncora.
$prefixo = ($paginaInterna ?? false) ? t('home') : '';
$idiomas = ['pt' => ['PT', $metaPagina['pt'] ?? '/'], 'en' => ['EN', $metaPagina['en'] ?? '/en/']];
$seletor = static function () use ($idiomas): string {
    $html = '';
    foreach ($idiomas as $cod => [$rotulo, $url]) {
        $ativo = I18n::lang() === $cod;
        $html .= '<a href="' . $url . '" hreflang="' . $cod . '" lang="' . $cod . '" class="px-1 '
            . ($ativo ? 'text-white font-semibold' : 'text-slate-400 hover:text-white') . '"'
            . ($ativo ? ' aria-current="true"' : '') . '>' . $rotulo . '</a>';
        if ($cod === 'pt') {
            $html .= '<span class="text-slate-600" aria-hidden="true">|</span>';
        }
    }
    return $html;
};
?>
<header class="fixed inset-x-0 top-0 z-50 border-b border-white/5 bg-ink/80 backdrop-blur-lg">
  <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6">
    <a href="<?= e($prefixo) ?>#topo" class="block w-28 [&>svg]:h-auto [&>svg]:w-full" aria-label="<?= e(t('home_label')) ?>"><?php require __DIR__ . '/logo.php'; ?></a>
    <nav class="hidden items-center gap-8 md:flex" aria-label="Menu">
      <?php foreach (t('menu') as $id => $rotulo): ?>
        <a href="<?= e($prefixo) ?>#<?= $id ?>" class="text-sm font-medium text-slate-300 transition hover:text-white"><?= e($rotulo) ?></a>
      <?php endforeach; ?>
      <span class="text-sm"><?= $seletor() ?></span>
      <a href="<?= e(t('whatsapp_atendimento.url')) ?>" target="_blank" rel="noopener" class="btn-primary !py-2 text-sm"><?= e(t('whatsapp')) ?></a>
    </nav>
    <div class="flex items-center gap-3 md:hidden">
      <span class="text-sm"><?= $seletor() ?></span>
      <button id="menu-botao" type="button" class="rounded-lg p-2 text-brand-50" aria-expanded="false" aria-controls="menu-mobile" aria-label="<?= e(t('menu_open')) ?>">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>
  <nav id="menu-mobile" class="hidden border-t border-white/5 bg-ink px-6 pb-6 md:hidden" aria-label="Menu">
    <?php foreach (t('menu') as $id => $rotulo): ?>
      <a href="<?= e($prefixo) ?>#<?= $id ?>" class="block py-3 text-base font-medium text-slate-200"><?= e($rotulo) ?></a>
    <?php endforeach; ?>
    <a href="<?= e(t('whatsapp_atendimento.url')) ?>" target="_blank" rel="noopener" class="btn-primary mt-3 w-full justify-center"><?= e(t('whatsapp')) ?></a>
  </nav>
</header>
