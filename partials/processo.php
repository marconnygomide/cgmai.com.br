<?php
declare(strict_types=1);
$etapas = [
    ['Diagnóstico', 'Entendemos sua operação e apontamos onde a IA traz retorno mais rápido.'],
    ['Piloto', 'Colocamos uma solução para rodar em escala pequena e medimos o resultado com você.'],
    ['Produção', 'Com o resultado comprovado, ampliamos, treinamos a equipe e acompanhamos.'],
];
?>
<section id="como-trabalhamos" class="py-20 md:py-28">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto max-w-2xl text-center" data-reveal>
      <p class="eyebrow">Como trabalhamos</p>
      <h2 class="mt-4 text-3xl font-bold text-white md:text-4xl">Da primeira conversa ao resultado, sem salto no escuro.</h2>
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
