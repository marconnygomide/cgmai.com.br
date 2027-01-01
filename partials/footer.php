<?php declare(strict_types=1); ?>
<footer class="border-t border-white/5 py-14">
  <div class="mx-auto grid max-w-7xl gap-10 px-6 md:grid-cols-4">
    <div class="md:col-span-2">
      <div class="w-40 [&>svg]:h-auto [&>svg]:w-full"><?php require __DIR__ . '/logo.php'; ?></div>
      <p class="mt-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">by <a href="https://www.cgmit.com" target="_blank" rel="noopener" class="text-brand-500 hover:text-brand-100">CGM IT</a></p>
    </div>
    <div class="text-sm text-slate-400">
      <p class="font-semibold text-slate-200"><?= e(t('footer.brasil')) ?></p>
      <p class="mt-2">Rua Itajaí, 535, Caravelas<br>Ipatinga/MG</p>
      <p class="mt-5 font-semibold text-slate-200"><?= e(t('footer.eua')) ?></p>
      <p class="mt-2">6 Chatham Rd., Everett, MA</p>
    </div>
    <div class="text-sm text-slate-400">
      <p class="font-semibold text-slate-200"><?= e(t('footer.contato')) ?></p>
      <p class="mt-2"><a href="mailto:contato@cgmai.com.br" class="hover:text-white">contato@cgmai.com.br</a></p>
      <p class="mt-2"><a href="<?= e(t('whatsapp_atendimento.url')) ?>" target="_blank" rel="noopener" class="hover:text-white">WhatsApp <?= e(t('whatsapp_atendimento.rotulo')) ?></a></p>
      <p class="mt-2"><a href="<?= e(t('privacy_url')) ?>" class="hover:text-white"><?= e(t('footer.privacidade')) ?></a></p>
    </div>
  </div>
  <p class="mx-auto mt-12 max-w-7xl px-6 text-xs text-slate-500">© <?= date('Y') ?> CGM AI. <?= e(t('footer.direitos')) ?></p>
</footer>
<a href="<?= e(t('whatsapp_atendimento.url')) ?>" target="_blank" rel="noopener" aria-label="<?= e(t('footer.whatsapp_label')) ?>" class="fixed bottom-5 right-5 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-brand-600 text-white shadow-xl shadow-brand-600/40 transition hover:scale-105 hover:bg-brand-500">
  <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm0 18.2a8.2 8.2 0 01-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1112 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 01-3.3-2.9c-.3-.4.3-.4.8-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 00-.7.3 3 3 0 00-.9 2.2 5.2 5.2 0 001.1 2.7 11.8 11.8 0 004.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.2-.2-.5-.3z"/></svg>
</a>
</body>
</html>
