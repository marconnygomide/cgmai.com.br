<?php declare(strict_types=1); ?>
<section id="sites" class="py-20 md:py-28">
  <div class="mx-auto max-w-5xl px-6">
    <div class="card grid gap-10 p-8 md:grid-cols-2 md:p-12" data-reveal>
      <div>
        <p class="eyebrow"><?= e(t('sites.eyebrow')) ?></p>
        <h2 class="mt-4 text-3xl font-bold text-white"><?= e(t('sites.titulo')) ?></h2>
        <p class="mt-5 text-slate-400"><?= e(t('sites.texto')) ?></p>
        <a href="<?= e(t('sites.cta_url')) ?>" target="_blank" rel="noopener" class="btn-primary mt-8"><?= e(t('sites.cta')) ?></a>
      </div>
      <ul class="space-y-4 self-center">
        <?php foreach (t('sites.pontos') as $ponto): ?>
          <li class="flex gap-3 rounded-xl border border-white/10 bg-white/[0.03] px-5 py-4 text-slate-200">
            <svg class="mt-0.5 h-5 w-5 flex-none text-brand-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
            <span><?= e($ponto) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
