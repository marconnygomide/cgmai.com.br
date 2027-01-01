<?php
declare(strict_types=1);

use CgmAi\ContactForm;
use CgmAi\Csrf;

$form = $_SESSION['form'] ?? ['message' => '', 'errors' => [], 'data' => []];
unset($_SESSION['form']);
$enviado = isset($_GET['enviado']);
// Valor devolvido após erro no envio; sem ele, a pré-seleção dos links (?interesse=, ?ramo=).
$escolha = ($form['data'] ?? []) !== [] ? $form['data'] : ContactForm::preselecao($_GET);
$val = static fn (string $c): string => e($form['data'][$c] ?? '');
$erro = static function (string $c) use ($form): string {
    $m = $form['errors'][$c] ?? '';
    return '<p class="erro mt-2 text-sm text-red-400" data-erro="' . $c . '">' . e($m) . '</p>';
};
?>
<section id="contato" class="py-20 md:py-28">
  <div class="mx-auto grid max-w-7xl gap-12 px-6 md:grid-cols-5">
    <div class="md:col-span-2" data-reveal>
      <p class="eyebrow"><?= e(t('contato.eyebrow')) ?></p>
      <h2 class="mt-4 text-3xl font-bold text-white md:text-4xl"><?= e(t('contato.titulo')) ?></h2>
      <p class="mt-5 text-lg text-slate-400"><?= e(t('contato.texto')) ?></p>
      <div class="mt-8 space-y-3 text-slate-300">
        <p><a href="mailto:contato@cgmai.com.br" class="hover:text-white">contato@cgmai.com.br</a></p>
        <p><a href="<?= e(t('whatsapp_atendimento.url')) ?>" target="_blank" rel="noopener" class="hover:text-white">WhatsApp <?= e(t('whatsapp_atendimento.rotulo')) ?></a></p>
      </div>
      <a href="<?= e(t('whatsapp_atendimento.url')) ?>" target="_blank" rel="noopener" class="btn-ghost mt-8"><?= e(t('contato.whatsapp_agora')) ?></a>
    </div>
    <form id="form-contato" data-falha="<?= e(t('form.falha')) ?>" action="/contato.php" method="post" class="card space-y-5 p-6 md:col-span-3 md:p-10" novalidate data-reveal>
      <div id="form-status" role="status" aria-live="polite" class="<?= ($enviado || $form['message']) ? '' : 'hidden' ?> rounded-xl px-4 py-3 text-sm <?= $enviado ? 'bg-emerald-500/10 text-emerald-300' : 'bg-red-500/10 text-red-300' ?>">
        <?= $enviado ? e(t('form.sucesso')) : e($form['message']) ?>
      </div>
      <input type="hidden" name="lang" value="<?= e(CgmAi\I18n::lang()) ?>">
      <input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
      <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="grid gap-5 md:grid-cols-2">
        <div><label for="nome" class="mb-2 block text-sm font-medium text-slate-200"><?= e(t('contato.nome')) ?> *</label><input id="nome" name="nome" class="campo" required maxlength="100" value="<?= $val('nome') ?>" autocomplete="name"><?= $erro('nome') ?></div>
        <div><label for="empresa" class="mb-2 block text-sm font-medium text-slate-200"><?= e(t('contato.empresa')) ?></label><input id="empresa" name="empresa" class="campo" maxlength="100" value="<?= $val('empresa') ?>" autocomplete="organization"><?= $erro('empresa') ?></div>
        <div><label for="email" class="mb-2 block text-sm font-medium text-slate-200"><?= e(t('contato.email')) ?> *</label><input id="email" name="email" type="email" class="campo" required value="<?= $val('email') ?>" autocomplete="email"><?= $erro('email') ?></div>
        <div><label for="telefone" class="mb-2 block text-sm font-medium text-slate-200"><?= e(t('contato.telefone')) ?></label><input id="telefone" name="telefone" type="tel" class="campo" maxlength="30" value="<?= $val('telefone') ?>" autocomplete="tel"><?= $erro('telefone') ?></div>
      </div>
      <div>
        <label for="servico" class="mb-2 block text-sm font-medium text-slate-200"><?= e(t('contato.servico')) ?> *</label>
        <select id="servico" name="servico" class="campo" required>
          <option value=""><?= e(t('contato.selecione')) ?></option>
          <?php foreach (t('contato.servicos') as $chave => $rotulo): ?>
            <option value="<?= e($chave) ?>" <?= ($escolha['servico'] ?? '') === $chave ? 'selected' : '' ?>><?= e($rotulo) ?></option>
          <?php endforeach; ?>
        </select><?= $erro('servico') ?>
      </div>
      <div>
        <label for="ramo" class="mb-2 block text-sm font-medium text-slate-200"><?= e(t('contato.ramo')) ?></label>
        <select id="ramo" name="ramo" class="campo">
          <option value=""><?= e(t('contato.ramo_opcional')) ?></option>
          <?php foreach (t('contato.ramos') as $chave => $rotulo): ?>
            <option value="<?= e($chave) ?>" <?= ($escolha['ramo'] ?? '') === $chave ? 'selected' : '' ?>><?= e($rotulo) ?></option>
          <?php endforeach; ?>
        </select><?= $erro('ramo') ?>
      </div>
      <div><label for="mensagem" class="mb-2 block text-sm font-medium text-slate-200"><?= e(t('contato.mensagem')) ?> *</label><textarea id="mensagem" name="mensagem" rows="5" class="campo" required maxlength="5000"><?= $val('mensagem') ?></textarea><?= $erro('mensagem') ?></div>
      <div>
        <label class="flex items-start gap-3 text-sm text-slate-400">
          <input type="checkbox" name="consentimento" value="1" class="mt-1 h-4 w-4 accent-brand-600" required>
          <span><?= e(t('contato.consentimento_1')) ?><a href="<?= e(t('privacy_url')) ?>" class="text-brand-500 underline hover:text-brand-100"><?= e(t('contato.consentimento_link')) ?></a>.</span>
        </label><?= $erro('consentimento') ?>
      </div>
      <button type="submit" class="btn-primary w-full justify-center md:w-auto"><?= e(t('contato.enviar')) ?></button>
    </form>
  </div>
</section>
