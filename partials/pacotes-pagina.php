<?php
declare(strict_types=1);
// Página de pacotes no idioma já escolhido.
$paginaInterna = true;
$metaPagina = [
    'titulo' => t('pacotes_pagina.meta_title'),
    'descricao' => t('pacotes_pagina.meta_description'),
    'pt' => '/pacotes/',
    'en' => '/en/packages/',
];
require __DIR__ . '/head.php';
require __DIR__ . '/header.php';
?>
<main>
  <section id="topo" class="relative overflow-hidden pt-36 pb-24 md:pt-44">
    <div class="glow pointer-events-none absolute -top-40 left-1/2 h-[720px] w-[1100px] -translate-x-1/2"></div>
    <div class="relative mx-auto max-w-7xl px-6">
      <div class="mx-auto max-w-3xl text-center" data-reveal>
        <p class="eyebrow"><?= e(t('pacotes_pagina.eyebrow')) ?></p>
        <h1 class="mt-4 text-3xl font-bold text-white md:text-4xl"><?= e(t('pacotes_pagina.titulo')) ?></h1>
        <p class="mt-5 text-lg text-slate-400"><?= e(t('pacotes_pagina.texto')) ?></p>
      </div>
      <div class="card tabela-wrap mt-12 p-4 md:p-8" data-reveal>
        <table class="tabela-pacotes">
          <thead>
            <tr>
              <?php foreach (t('pacotes_pagina.colunas') as $coluna): ?>
                <th scope="col"><?= e($coluna) ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach (t('pacotes_pagina.linhas') as $linha): ?>
              <tr>
                <th scope="row"><?= e($linha[0]) ?></th>
                <td><?= e($linha[1]) ?></td>
                <td><?= e($linha[2]) ?></td>
                <td><?= e($linha[3]) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="mx-auto mt-8 max-w-3xl text-center text-sm text-slate-400" data-reveal><?= e(t('pacotes_pagina.regras')) ?></p>
      <div class="mt-8 flex flex-wrap justify-center gap-4" data-reveal>
        <a href="<?= e(t('pacotes_pagina.cta_start_url')) ?>" target="_blank" rel="noopener" class="btn-primary"><?= e(t('pacotes_pagina.cta_start')) ?></a>
        <a href="<?= e(t('pacotes_pagina.cta_teste_url')) ?>" target="_blank" rel="noopener" class="btn-ghost"><?= e(t('pacotes_pagina.cta_teste')) ?></a>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>
