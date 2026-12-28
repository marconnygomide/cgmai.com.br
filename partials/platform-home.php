<?php declare(strict_types=1); ?>
<section id="platform" class="relative pt-20 md:pt-28">
  <div class="glow pointer-events-none absolute left-1/2 top-0 h-[480px] w-[900px] -translate-x-1/2 opacity-60"></div>
  <div class="relative mx-auto max-w-3xl px-6 text-center" data-reveal>
    <p class="eyebrow"><?= e(t('platform.eyebrow')) ?></p>
    <h2 class="mt-4 text-4xl font-extrabold text-white md:text-5xl"><?= e(t('platform.titulo')) ?></h2>
    <p class="mt-4 text-xl font-semibold text-brand-100"><?= e(t('platform.subtitulo')) ?></p>
    <p class="mt-5 text-lg text-slate-400"><?= e(t('platform.texto')) ?></p>
    <p class="mt-3 text-slate-300"><?= e(t('platform.modular')) ?></p>
  </div>
</section>
<?php
foreach (t('servicos') as $indice => $servico) {
    require __DIR__ . '/servico.php';
}
?>
<section id="platform-porque" class="pb-20 md:pb-28">
  <div class="mx-auto max-w-5xl px-6">
    <div class="card p-8 md:p-12" data-reveal>
      <h3 class="text-2xl font-bold text-white"><?= e(t('platform.porque_titulo')) ?></h3>
      <ul class="mt-6 grid gap-4 md:grid-cols-2">
        <?php foreach (t('platform.porque') as $item): ?>
          <li class="flex gap-3 text-slate-300">
            <svg class="mt-1 h-5 w-5 flex-none text-brand-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
            <span><?= e($item) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="mt-8 flex flex-wrap gap-4">
        <a href="<?= e(t('platform.url')) ?>" class="btn-primary"><?= e(t('platform.cta_pagina')) ?></a>
        <a href="<?= e(t('teste_whatsapp.url')) ?>" target="_blank" rel="noopener" class="btn-ghost"><?= e(t('teste_whatsapp.rotulo')) ?></a>
      </div>
      <?php if (t('teste_whatsapp.nota') !== ''): ?>
        <p class="mt-3 text-sm text-slate-500"><?= e(t('teste_whatsapp.nota')) ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>
