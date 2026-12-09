<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

$tituloPagina = 'Política de privacidade — CGM AI';
$paginaInterna = true;
$partials = dirname(__DIR__) . '/partials';

require $partials . '/head.php';
require $partials . '/header.php';
?>
<main class="mx-auto max-w-3xl px-6 pt-36 pb-24 text-slate-300">
  <h1 class="text-3xl font-bold text-white md:text-4xl">Política de privacidade</h1>
  <p class="mt-6">Esta política explica como a CGM AI trata os dados enviados pelo formulário de contato deste site, em conformidade com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018).</p>
  <h2 class="mt-10 text-xl font-semibold text-white">Quais dados coletamos</h2>
  <p class="mt-3">Nome, empresa, e-mail, telefone, serviço de interesse e a mensagem que você escrever. Não usamos cookies de rastreamento nem de publicidade; o site usa apenas um cookie técnico de sessão, necessário para a segurança do formulário.</p>
  <h2 class="mt-10 text-xl font-semibold text-white">Para que usamos</h2>
  <p class="mt-3">Exclusivamente para responder ao seu contato e, se você quiser, dar continuidade à conversa comercial. Não vendemos nem compartilhamos seus dados com terceiros para fins de marketing.</p>
  <h2 class="mt-10 text-xl font-semibold text-white">Por quanto tempo guardamos</h2>
  <p class="mt-3">A mensagem é enviada à nossa caixa de e-mail e não fica armazenada no site. Mantemos a conversa enquanto for necessária para o atendimento.</p>
  <h2 class="mt-10 text-xl font-semibold text-white">Seus direitos</h2>
  <p class="mt-3">Você pode pedir acesso, correção ou exclusão dos seus dados a qualquer momento pelo e-mail <a href="mailto:contato@cgmai.com.br" class="text-brand-500 underline">contato@cgmai.com.br</a>.</p>
  <p class="mt-12"><a href="/" class="btn-ghost">Voltar ao início</a></p>
</main>
<?php require $partials . '/footer.php';
