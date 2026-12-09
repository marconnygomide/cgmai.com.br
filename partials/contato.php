<?php
declare(strict_types=1);

use CgmAi\ContactForm;
use CgmAi\Csrf;

$form = $_SESSION['form'] ?? ['message' => '', 'errors' => [], 'data' => []];
unset($_SESSION['form']);
$enviado = isset($_GET['enviado']);
$val = static fn (string $c): string => e($form['data'][$c] ?? '');
$erro = static function (string $c) use ($form): string {
    $m = $form['errors'][$c] ?? '';
    return '<p class="erro mt-2 text-sm text-red-400" data-erro="' . $c . '">' . e($m) . '</p>';
};
?>
<section id="contato" class="py-20 md:py-28">
  <div class="mx-auto grid max-w-7xl gap-12 px-6 md:grid-cols-5">
    <div class="md:col-span-2" data-reveal>
      <p class="eyebrow">Contato</p>
      <h2 class="mt-4 text-3xl font-bold text-white md:text-4xl">Vamos conversar sobre o que a IA pode fazer pela sua empresa?</h2>
      <p class="mt-5 text-lg text-slate-400">Conte um pouco do seu desafio. Respondemos em até um dia útil.</p>
      <div class="mt-8 space-y-3 text-slate-300">
        <p><a href="mailto:contato@cgmai.com.br" class="hover:text-white">contato@cgmai.com.br</a></p>
        <p><a href="https://wa.me/5531980301211" target="_blank" rel="noopener" class="hover:text-white">WhatsApp +55 (31) 98030-1211</a></p>
      </div>
    </div>
    <form id="form-contato" action="/contato.php" method="post" class="card space-y-5 p-6 md:col-span-3 md:p-10" novalidate data-reveal>
      <div id="form-status" role="status" aria-live="polite" class="<?= ($enviado || $form['message']) ? '' : 'hidden' ?> rounded-xl px-4 py-3 text-sm <?= $enviado ? 'bg-emerald-500/10 text-emerald-300' : 'bg-red-500/10 text-red-300' ?>">
        <?= $enviado ? 'Mensagem enviada! Retornaremos em breve.' : e($form['message']) ?>
      </div>
      <input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
      <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="grid gap-5 md:grid-cols-2">
        <div><label for="nome" class="mb-2 block text-sm font-medium text-slate-200">Nome *</label><input id="nome" name="nome" class="campo" required maxlength="100" value="<?= $val('nome') ?>" autocomplete="name"><?= $erro('nome') ?></div>
        <div><label for="empresa" class="mb-2 block text-sm font-medium text-slate-200">Empresa</label><input id="empresa" name="empresa" class="campo" maxlength="100" value="<?= $val('empresa') ?>" autocomplete="organization"><?= $erro('empresa') ?></div>
        <div><label for="email" class="mb-2 block text-sm font-medium text-slate-200">E-mail *</label><input id="email" name="email" type="email" class="campo" required value="<?= $val('email') ?>" autocomplete="email"><?= $erro('email') ?></div>
        <div><label for="telefone" class="mb-2 block text-sm font-medium text-slate-200">Telefone</label><input id="telefone" name="telefone" type="tel" class="campo" maxlength="30" value="<?= $val('telefone') ?>" autocomplete="tel"><?= $erro('telefone') ?></div>
      </div>
      <div>
        <label for="servico" class="mb-2 block text-sm font-medium text-slate-200">Serviço de interesse *</label>
        <select id="servico" name="servico" class="campo" required>
          <option value="">Selecione…</option>
          <?php foreach (ContactForm::SERVICOS as $chave => $rotulo): ?>
            <option value="<?= e($chave) ?>" <?= ($form['data']['servico'] ?? '') === $chave ? 'selected' : '' ?>><?= e($rotulo) ?></option>
          <?php endforeach; ?>
        </select><?= $erro('servico') ?>
      </div>
      <div><label for="mensagem" class="mb-2 block text-sm font-medium text-slate-200">Mensagem *</label><textarea id="mensagem" name="mensagem" rows="5" class="campo" required maxlength="5000"><?= $val('mensagem') ?></textarea><?= $erro('mensagem') ?></div>
      <div>
        <label class="flex items-start gap-3 text-sm text-slate-400">
          <input type="checkbox" name="consentimento" value="1" class="mt-1 h-4 w-4 accent-brand-600" required>
          <span>Concordo que a CGM AI use estes dados apenas para responder ao meu contato, conforme a <a href="/privacidade.php" class="text-brand-500 underline hover:text-brand-100">política de privacidade</a>.</span>
        </label><?= $erro('consentimento') ?>
      </div>
      <button type="submit" class="btn-primary w-full justify-center md:w-auto">Enviar mensagem</button>
    </form>
  </div>
</section>
