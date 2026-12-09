<?php
declare(strict_types=1);
$menu = ['agents' => 'Agents', 'mcp' => 'MCP', 'rag' => 'RAG', 'atendimento' => 'Atendimento', 'contato' => 'Contato'];
$prefixo = ($paginaInterna ?? false) ? '/' : '';
?>
<header class="fixed inset-x-0 top-0 z-50 border-b border-white/5 bg-ink/80 backdrop-blur-lg">
  <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6">
    <a href="<?= $prefixo ?>#topo" class="block w-28 [&>svg]:h-auto [&>svg]:w-full" aria-label="CGM AI — início"><?php require __DIR__ . '/logo.php'; ?></a>
    <nav class="hidden items-center gap-8 md:flex" aria-label="Principal">
      <?php foreach ($menu as $id => $rotulo): ?>
        <a href="<?= $prefixo ?>#<?= $id ?>" class="text-sm font-medium text-slate-300 transition hover:text-white"><?= e($rotulo) ?></a>
      <?php endforeach; ?>
      <a href="https://wa.me/5531980301211" target="_blank" rel="noopener" class="btn-primary !py-2 text-sm">WhatsApp</a>
    </nav>
    <button id="menu-botao" type="button" class="rounded-lg p-2 text-brand-50 md:hidden" aria-expanded="false" aria-controls="menu-mobile" aria-label="Abrir menu">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
  </div>
  <nav id="menu-mobile" class="hidden border-t border-white/5 bg-ink px-6 pb-6 md:hidden" aria-label="Principal (celular)">
    <?php foreach ($menu as $id => $rotulo): ?>
      <a href="<?= $prefixo ?>#<?= $id ?>" class="block py-3 text-base font-medium text-slate-200"><?= e($rotulo) ?></a>
    <?php endforeach; ?>
    <a href="https://wa.me/5531980301211" target="_blank" rel="noopener" class="btn-primary mt-3 w-full justify-center">WhatsApp</a>
  </nav>
</header>
