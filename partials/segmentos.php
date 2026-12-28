<?php
declare(strict_types=1);
$estiloCena = [
    'cliente' => 'mr-8 self-start rounded-2xl rounded-tl-sm bg-white/10 text-slate-100',
    'ia' => 'ml-8 self-end rounded-2xl rounded-tr-sm bg-brand-600 text-white',
    'status' => 'self-center rounded-full border border-emerald-400/40 bg-emerald-500/10 text-emerald-300 text-xs font-semibold',
];
?>
<section id="segmentos" class="py-20 md:py-28">
  <div class="mx-auto max-w-7xl px-6">
    <div class="mx-auto max-w-2xl text-center" data-reveal>
      <p class="eyebrow"><?= e(t('segmentos.eyebrow')) ?></p>
      <h2 class="mt-4 text-3xl font-bold text-white md:text-4xl"><?= e(t('segmentos.titulo')) ?></h2>
      <p class="mt-5 text-lg text-slate-400"><?= e(t('segmentos.texto')) ?></p>
    </div>
    <div class="mt-14 grid gap-6 md:grid-cols-2">
      <?php foreach (t('segmentos.itens') as $seg): ?>
        <article class="card flex flex-col p-6 md:p-8" data-segmento="<?= e($seg['chave']) ?>" data-reveal>
          <h3 class="text-xl font-bold text-white"><?= e($seg['nome']) ?></h3>
          <p class="mt-2 text-slate-300"><?= e($seg['frase']) ?></p>
          <div class="mt-6 rounded-2xl border border-white/10 bg-ink/80 p-4" role="img" aria-label="<?= e(t('segmentos.ilustracao')) ?>">
            <p class="mb-3 text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-500" aria-hidden="true"><?= e(t('segmentos.ilustracao')) ?></p>
            <div class="flex flex-col gap-2" aria-hidden="true">
              <?php foreach ($seg['cena'] as $i => $linha): ?>
                <p class="cena-linha max-w-[85%] px-4 py-2 text-sm <?= $estiloCena[$linha['tipo']] ?>" style="--i: <?= (int) $i ?>"><?= e($linha['texto']) ?></p>
              <?php endforeach; ?>
            </div>
          </div>
          <ul class="mt-6 flex-1 space-y-2 text-sm text-slate-400">
            <?php foreach ($seg['situacoes'] as $situacao): ?>
              <li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 flex-none rounded-full bg-brand-500" aria-hidden="true"></span><span><?= e($situacao) ?></span></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= e(t('teste_whatsapp.url')) ?>" target="_blank" rel="noopener" class="btn-ghost mt-6 justify-center text-sm"><?= e(t('teste_whatsapp.rotulo')) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="mt-10 flex flex-col items-center gap-4 rounded-2xl border border-brand-500/30 bg-brand-600/10 px-6 py-8 text-center" data-reveal>
      <h3 class="text-xl font-bold text-white"><?= e(t('segmentos.outro.titulo')) ?></h3>
      <p class="max-w-2xl text-slate-300"><?= e(t('segmentos.outro.texto')) ?></p>
      <a href="?ramo=outro#contato" class="btn-primary"><?= e(t('segmentos.outro.cta')) ?></a>
      <?php if (t('teste_whatsapp.nota') !== ''): ?>
        <p class="text-sm text-slate-500"><?= e(t('teste_whatsapp.nota')) ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>
