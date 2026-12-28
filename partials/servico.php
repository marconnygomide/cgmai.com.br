<?php
declare(strict_types=1);
/** @var array $servico @var int $indice */
$textoEsquerda = $indice % 2 === 0;
?>
<section id="<?= e($servico['id']) ?>" class="relative py-20 md:py-28">
  <?php if (($servico['alias'] ?? '') !== ''): ?>
    <span id="<?= e($servico['alias']) ?>" class="block" aria-hidden="true"></span>
  <?php endif; ?>
  <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 md:grid-cols-2 md:gap-20">
    <div class="<?= $textoEsquerda ? 'md:order-1' : 'md:order-2' ?> order-2" data-reveal>
      <p class="eyebrow"><?= e($servico['eyebrow']) ?></p>
      <h2 class="mt-4 text-3xl font-bold leading-tight text-white md:text-4xl"><?= e($servico['titulo']) ?></h2>
      <?php foreach ($servico['paragrafos'] as $p): ?>
        <p class="mt-5 text-lg leading-relaxed text-slate-400"><?= e($p) ?></p>
      <?php endforeach; ?>
      <?php if (($servico['nota'] ?? '') !== ''): ?>
        <p class="mt-5 rounded-xl border border-brand-500/30 bg-brand-600/10 px-4 py-3 text-sm italic text-brand-100"><?= e($servico['nota']) ?></p>
      <?php endif; ?>
      <ul class="mt-8 space-y-3">
        <?php foreach ($servico['beneficios'] as $b): ?>
          <li class="flex gap-3 text-slate-200">
            <svg class="mt-1 h-5 w-5 flex-none text-brand-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
            <span><?= e($b) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="<?= $textoEsquerda ? 'md:order-2' : 'md:order-1' ?> order-1" data-reveal>
      <div class="card p-6 md:p-10">
        <img src="/assets/img/<?= e($servico['imagem']) ?>" alt="<?= e($servico['alt']) ?>" class="mx-auto w-full max-w-md" width="480" height="400" loading="lazy">
      </div>
    </div>
  </div>
</section>
