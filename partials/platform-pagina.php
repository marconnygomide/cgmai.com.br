<?php
declare(strict_types=1);
// Página da CGM AI Platform no idioma já escolhido.
$paginaInterna = true;
$metaPagina = [
    'titulo' => t('platform_pagina.meta_title'),
    'descricao' => t('platform_pagina.meta_description'),
    'pt' => '/platform/',
    'en' => '/en/platform/',
];
$plano = array_values(array_filter(t('precos.planos'), static fn (array $p): bool => $p['chave'] === 'platform'))[0];
$contatoPlatform = t('home') . '?interesse=platform#contato';
require __DIR__ . '/head.php';
require __DIR__ . '/header.php';
?>
<main>
  <section id="topo" class="relative overflow-hidden pt-36 pb-16 md:pt-44">
    <div class="glow pointer-events-none absolute -top-40 left-1/2 h-[720px] w-[1100px] -translate-x-1/2"></div>
    <div class="relative mx-auto max-w-4xl px-6 text-center" data-reveal>
      <p class="eyebrow"><?= e(t('platform.eyebrow')) ?></p>
      <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-white md:text-6xl"><?= e(t('platform.titulo')) ?></h1>
      <p class="mt-5 text-xl font-semibold text-brand-100 md:text-2xl"><?= e(t('platform.subtitulo')) ?></p>
      <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-400"><?= e(t('platform.texto')) ?></p>
      <p class="mt-3 text-slate-300"><?= e(t('platform.modular')) ?></p>
      <div class="mt-10 flex flex-wrap justify-center gap-4">
        <a href="<?= e($contatoPlatform) ?>" class="btn-primary"><?= e(t('platform_pagina.hero_cta')) ?></a>
        <a href="<?= e(t('teste_whatsapp.url')) ?>" target="_blank" rel="noopener" class="btn-ghost"><?= e(t('teste_whatsapp.rotulo')) ?></a>
      </div>
    </div>
  </section>
  <?php foreach (t('servicos') as $indice => $servico) {
      require __DIR__ . '/servico.php';
  } ?>
  <section class="py-16">
    <div class="mx-auto max-w-5xl px-6">
      <div class="card p-8 md:p-12" data-reveal>
        <h2 class="text-2xl font-bold text-white"><?= e(t('platform.porque_titulo')) ?></h2>
        <ul class="mt-6 grid gap-4 md:grid-cols-2">
          <?php foreach (t('platform.porque') as $item): ?>
            <li class="flex gap-3 text-slate-300"><span class="mt-2 h-1.5 w-1.5 flex-none rounded-full bg-brand-500" aria-hidden="true"></span><span><?= e($item) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>
  <section class="py-16">
    <div class="mx-auto grid max-w-5xl gap-6 px-6 md:grid-cols-2">
      <div class="card p-8" data-reveal>
        <h2 class="text-2xl font-bold text-white"><?= e(t('platform_pagina.comeca_titulo')) ?></h2>
        <p class="mt-4 text-slate-300"><?= e(t('platform_pagina.comeca_texto')) ?></p>
      </div>
      <div class="card border-brand-500/40 p-8" data-reveal>
        <h2 class="text-2xl font-bold text-white"><?= e(t('platform_pagina.teste_titulo')) ?></h2>
        <p class="mt-4 text-slate-300"><?= e(t('platform_pagina.teste_texto')) ?></p>
        <a href="<?= e(t('teste_whatsapp.url')) ?>" target="_blank" rel="noopener" class="btn-primary mt-6"><?= e(t('teste_whatsapp.rotulo')) ?></a>
        <p class="mt-4 text-sm text-slate-500"><?= e(t('platform_pagina.teste_aviso')) ?></p>
      </div>
    </div>
  </section>
  <section class="pb-24 pt-8">
    <div class="mx-auto max-w-xl px-6">
      <div class="card border-brand-500/60 bg-brand-600/10 p-8 text-center" data-reveal>
        <p class="eyebrow"><?= e(t('platform_pagina.preco_titulo')) ?></p>
        <p class="mt-4 text-white"><span class="text-5xl font-extrabold"><?= e($plano['preco']) ?></span> <span class="text-slate-400"><?= e($plano['periodo']) ?></span></p>
        <p class="mt-1 font-medium text-brand-100"><?= e($plano['extra']) ?></p>
        <ul class="mt-6 space-y-2 text-sm text-slate-300">
          <?php foreach ($plano['inclui'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
        </ul>
        <p class="mt-4 text-xs text-slate-400"><?= e($plano['obs']) ?> <?= e(t('precos.nota')) ?></p>
        <a href="<?= e($contatoPlatform) ?>" class="btn-primary mt-6 justify-center"><?= e(t('platform_pagina.preco_cta')) ?></a>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>
