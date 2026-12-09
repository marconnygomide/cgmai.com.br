<?php
declare(strict_types=1);
$etapas = t('processo.etapas');
?>
<section id="como-trabalhamos" class="py-20 md:py-28">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto max-w-2xl text-center" data-reveal>
      <p class="eyebrow"><?= e(t('processo.eyebrow')) ?></p>
      <h2 class="mt-4 text-3xl font-bold text-white md:text-4xl"><?= e(t('processo.titulo')) ?></h2>
    </div>
    <ol class="mt-14 grid gap-6 md:grid-cols-3">
      <?php foreach ($etapas as $i => [$titulo, $texto]): ?>
        <li class="card p-8" data-reveal>
          <span class="text-sm font-bold text-brand-500">0<?= $i + 1 ?></span>
          <h3 class="mt-3 text-xl font-semibold text-white"><?= e($titulo) ?></h3>
          <p class="mt-3 text-slate-400"><?= e($texto) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
