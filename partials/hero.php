<?php declare(strict_types=1); ?>
<section id="topo" class="relative overflow-hidden pt-36 pb-24 md:pt-44 md:pb-32">
  <div class="glow pointer-events-none absolute -top-40 left-1/2 h-[720px] w-[1100px] -translate-x-1/2"></div>
  <div class="relative mx-auto max-w-5xl px-6 text-center" data-reveal>
    <p class="eyebrow"><?= e(t('hero.eyebrow')) ?></p>
    <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight text-white md:text-6xl">
      <?= e(t('hero.title_1')) ?><span class="bg-gradient-to-r from-brand-500 to-brand-100 bg-clip-text text-transparent"><?= e(t('hero.title_2')) ?></span>.
    </h1>
    <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-400"><?= e(t('hero.text')) ?></p>
    <div class="mt-10 flex flex-wrap justify-center gap-4">
      <a href="#contato" class="btn-primary"><?= e(t('hero.cta')) ?></a>
      <a href="<?= e(t('teste_whatsapp.url')) ?>" target="_blank" rel="noopener" class="btn-ghost"><?= e(t('teste_whatsapp.rotulo')) ?></a>
      <a href="<?= e(t('whatsapp_atendimento.url')) ?>" target="_blank" rel="noopener" class="btn-ghost"><?= e(t('hero.cta_whatsapp')) ?></a>
    </div>
    <?php if (t('teste_whatsapp.nota') !== ''): ?>
      <p class="mt-4 text-sm text-slate-500"><?= e(t('teste_whatsapp.nota')) ?></p>
    <?php endif; ?>
    <p class="mt-10 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">
      by <a href="https://www.cgmit.com" target="_blank" rel="noopener" class="text-brand-500 hover:text-brand-100">CGM IT</a>
    </p>
  </div>
</section>
