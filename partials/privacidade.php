<?php
declare(strict_types=1);
// Página de privacidade no idioma já escolhido.
$tituloPagina = t('privacy.title');
$paginaInterna = true;
require __DIR__ . '/head.php';
require __DIR__ . '/header.php';
?>
<main class="mx-auto max-w-3xl px-6 pt-36 pb-24 text-slate-300">
  <h1 class="text-3xl font-bold text-white md:text-4xl"><?= e(t('privacy.h1')) ?></h1>
  <p class="mt-6"><?= e(t('privacy.intro')) ?></p>
  <?php foreach (t('privacy.secoes') as [$titulo, $texto]): ?>
    <h2 class="mt-10 text-xl font-semibold text-white"><?= e($titulo) ?></h2>
    <p class="mt-3"><?= e($texto) ?></p>
  <?php endforeach; ?>
  <h2 class="mt-10 text-xl font-semibold text-white"><?= e(t('privacy.direitos_titulo')) ?></h2>
  <p class="mt-3"><?= e(t('privacy.direitos')) ?> <a href="mailto:contato@cgmai.com.br" class="text-brand-500 underline">contato@cgmai.com.br</a>.</p>
  <p class="mt-12"><a href="<?= e(t('home')) ?>" class="btn-ghost"><?= e(t('privacy.voltar')) ?></a></p>
</main>
<?php require __DIR__ . '/footer.php';
