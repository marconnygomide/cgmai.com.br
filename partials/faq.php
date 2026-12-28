<?php declare(strict_types=1); ?>
<section id="faq" class="py-20 md:py-28">
  <div class="mx-auto max-w-3xl px-6">
    <div class="text-center" data-reveal>
      <p class="eyebrow"><?= e(t('faq.eyebrow')) ?></p>
      <h2 class="mt-4 text-3xl font-bold text-white md:text-4xl"><?= e(t('faq.titulo')) ?></h2>
    </div>
    <div class="mt-12 space-y-3">
      <?php foreach (t('faq.itens') as [$pergunta, $resposta]): ?>
        <details class="faq card group px-6 py-5" data-reveal>
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-white">
            <?= e($pergunta) ?>
            <svg class="h-5 w-5 flex-none text-brand-500 transition group-open:rotate-45" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M10 4v12M4 10h12"/></svg>
          </summary>
          <p class="mt-3 text-slate-400"><?= e($resposta) ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
