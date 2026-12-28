<?php declare(strict_types=1); ?>
<section id="areas" class="py-20 md:py-28">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto max-w-2xl text-center" data-reveal>
      <p class="eyebrow"><?= e(t('areas.eyebrow')) ?></p>
      <h2 class="mt-4 text-3xl font-bold text-white md:text-4xl"><?= e(t('areas.titulo')) ?></h2>
      <p class="mt-5 text-lg text-slate-400"><?= e(t('areas.texto')) ?></p>
    </div>
    <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
      <?php foreach (t('areas.itens') as $area): ?>
        <article class="card p-6" data-area="<?= e($area['id']) ?>" data-reveal>
          <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-600/15 text-brand-500">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $area['icone'] ?></svg>
          </span>
          <h3 class="mt-5 text-lg font-semibold text-white"><?= e($area['nome']) ?></h3>
          <p class="mt-2 text-sm text-slate-300"><?= e($area['frase']) ?></p>
          <ul class="mt-4 space-y-2 text-sm text-slate-400">
            <?php foreach ($area['tarefas'] as $tarefa): ?>
              <li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 flex-none rounded-full bg-brand-500" aria-hidden="true"></span><span><?= e($tarefa) ?></span></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="mx-auto mt-10 max-w-3xl rounded-2xl border border-brand-500/30 bg-brand-600/10 px-6 py-4 text-center text-brand-100" data-reveal><?= e(t('areas.aprovacao')) ?></p>
  </div>
</section>
