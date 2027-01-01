<?php declare(strict_types=1); ?>
<section id="precos" class="py-20 md:py-28">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto max-w-2xl text-center" data-reveal>
      <p class="eyebrow"><?= e(t('precos.eyebrow')) ?></p>
      <h2 class="mt-4 text-3xl font-bold text-white md:text-4xl"><?= e(t('precos.titulo')) ?></h2>
      <p class="mt-5 text-lg text-slate-400"><?= e(t('precos.texto')) ?></p>
    </div>
    <div class="mt-14 grid items-stretch gap-6 lg:grid-cols-3">
      <?php foreach (t('precos.planos') as $plano): ?>
        <article class="card flex flex-col p-8 <?= $plano['destaque'] ? 'border-brand-500/60 bg-brand-600/10 shadow-2xl shadow-brand-600/20 lg:-my-4 lg:py-12' : '' ?>"<?= $plano['destaque'] ? ' data-destaque' : '' ?> data-reveal>
          <p class="text-xs font-semibold uppercase tracking-[0.18em] <?= $plano['destaque'] ? 'text-brand-100' : 'text-brand-500' ?>"><?= e($plano['etiqueta']) ?></p>
          <h3 class="mt-3 text-xl font-bold text-white"><?= e($plano['nome']) ?></h3>
          <p class="mt-3 text-slate-300"><?= e($plano['frase']) ?></p>
          <?php if ($plano['preco_prefixo'] !== ''): ?><p class="mt-5 text-sm text-slate-400"><?= e($plano['preco_prefixo']) ?></p><?php endif; ?>
          <p class="<?= $plano['preco_prefixo'] !== '' ? 'mt-1' : 'mt-5' ?> flex flex-wrap items-baseline gap-1 text-white">
            <span class="text-4xl font-extrabold tracking-tight"><?= e($plano['preco']) ?></span>
            <?php if ($plano['periodo'] !== ''): ?><span class="text-sm text-slate-400"><?= e($plano['periodo']) ?></span><?php endif; ?>
          </p>
          <?php if ($plano['extra'] !== ''): ?><p class="mt-1 text-sm font-medium text-brand-100"><?= e($plano['extra']) ?></p><?php endif; ?>
          <ul class="mt-6 flex-1 space-y-3 text-sm text-slate-300">
            <?php foreach ($plano['inclui'] as $item): ?>
              <li class="flex gap-3">
                <svg class="mt-0.5 h-5 w-5 flex-none text-brand-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                <span><?= e($item) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <p class="mt-6 text-xs text-slate-400"><?= e($plano['obs']) ?></p>
          <a href="<?= e($plano['cta_url']) ?>" target="_blank" rel="noopener" class="<?= $plano['destaque'] ? 'btn-primary' : 'btn-ghost' ?> mt-6 justify-center"><?= e($plano['cta']) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="card mx-auto mt-12 max-w-3xl p-6 text-center md:p-8" data-reveal>
      <p class="text-slate-300"><?= e(t('precos.platform.faixa_1')) ?><strong class="font-semibold text-white"><?= e(t('precos.platform.faixa_preco')) ?></strong><?= e(t('precos.platform.faixa_2')) ?></p>
      <a href="<?= e(t('precos.url_pacotes')) ?>" class="btn-ghost mt-5"><?= e(t('precos.cta_pacotes')) ?></a>
    </div>
  </div>
</section>
