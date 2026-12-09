# Site CGM AI — Plano de implementação

> **Para agentes:** SUB-SKILL OBRIGATÓRIA: use superpowers:subagent-driven-development (recomendado) ou superpowers:executing-plans para implementar tarefa a tarefa. Passos em checkbox (`- [ ]`).

**Objetivo:** site institucional de página única da CGM AI (cgmai.com.br), escuro e azul no estilo de ia.cgmit.com, com quatro serviços em zigue-zague, fade de navegação e formulário de contato em PHP.

**Arquitetura:** PHP 8.1+ sem framework. `public/` é a raiz web; `partials/` monta a página; `src/` tem as classes do formulário (namespace `CgmAi\`, autoload PSR-4). Tailwind é compilado via npm em `public/assets/css/site.css` (sem Node em produção). PHPMailer envia por SMTP configurado em `.env`.

**Stack:** PHP 8.1+, Composer (phpmailer/phpmailer, vlucas/phpdotenv, phpunit/phpunit dev), npm (tailwindcss v3 CLI), JS puro, SVG.

**Spec:** `docs/superpowers/specs/2026-12-09-site-cgm-ai-design.md`

## Restrições globais
- Textos visíveis em pt-BR revisado; comentários de código em pt-BR; PSR-12 e `declare(strict_types=1);` em todo PHP.
- Paleta: fundo `#090d16`; azuis `#1e3a8a`, `#1d4ed8`, `#2563eb`, `#3b82f6`; claros `#dbeafe`, `#eff6ff`. Fonte Inter 400–800.
- E-mail oficial: `contato@cgmai.com.br`. WhatsApp: `https://wa.me/5531980301211`, exibido `+55 (31) 98030-1211`.
- Endereços: Brasil — Rua Itajaí, 535, Caravelas, Ipatinga/MG; EUA — 6 Chatham Rd., Everett, MA.
- Selo "by CGM IT" → `https://www.cgmit.com`.
- Textos para o empresário/decisor; sem números, clientes ou cases inventados.
- Nenhuma credencial em código; `.env` fora de `public/`. Saída sempre com `htmlspecialchars`.
- **Sem commits**: a pasta não é repositório git e o dono só versiona quando pedir. Os passos de "commit" deste plano ficam omitidos.

## Foco de revisão
1. Envio sem JS (POST normal) precisa funcionar e mostrar sucesso/erro na própria página, mantendo os campos digitados em caso de erro.
2. Cabeçalhos injetados: nome/e-mail com `\r\n` não podem chegar a cabeçalhos do e-mail (testar em `ContactForm`).
3. Falha do SMTP (credencial errada, servidor fora) mostra mensagem amigável e registra o erro técnico em `storage/logs/mail.log` — nunca exibe o erro ao visitante.
4. Âncora direta na URL (`/#rag`) e "voltar" do navegador devem levar à seção certa sem overlay preso na tela.
5. Menu mobile fecha ao clicar num item; nenhuma seção fica escondida atrás do menu fixo (`scroll-margin-top`).

---

## Estrutura de arquivos
```
composer.json  package.json  tailwind.config.js  phpunit.xml  .env.example  .gitignore
src/input.css
src/Config.php  src/Csrf.php  src/RateLimiter.php  src/ContactForm.php  src/Mailer.php
partials/head.php  header.php  footer.php  hero.php  servico.php  processo.php  contato.php
partials/dados/servicos.php      (textos e metadados dos 4 blocos)
public/index.php  public/contato.php  public/privacidade.php
public/assets/css/site.css (gerado)  public/assets/js/site.js
public/assets/img/logo-*.svg  agents.svg  mcp.svg  rag.svg  atendimento.svg  favicon.svg
storage/ratelimit/  storage/logs/   (gravável, fora de public/)
tests/CsrfTest.php  tests/RateLimiterTest.php  tests/ContactFormTest.php
docs/deploy.md
```

---

### Tarefa 1: Fundação do projeto e build

**Arquivos:** criar `composer.json`, `package.json`, `tailwind.config.js`, `src/input.css`, `phpunit.xml`, `.env.example`, `.gitignore`, `src/Config.php`.

**Interfaces — produz:**
- `CgmAi\Config::load(string $baseDir): void` (carrega `.env` via phpdotenv, `safeLoad`).
- `CgmAi\Config::get(string $key, ?string $default = null): ?string`.
- Chaves do `.env.example`: `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASS`, `SMTP_SECURE` (tls|ssl), `MAIL_FROM`, `MAIL_FROM_NAME`, `MAIL_TO=contato@cgmai.com.br`, `RATE_LIMIT_MAX=5`, `RATE_LIMIT_WINDOW=3600`.
- Tailwind: tema estendido com `colors.ink: '#090d16'` e `colors.brand.{900:'#1e3a8a',700:'#1d4ed8',600:'#2563eb',500:'#3b82f6',100:'#dbeafe',50:'#eff6ff'}`; `content: ['./public/**/*.php','./partials/**/*.php','./public/assets/js/*.js']`.
- Script npm `build`: `tailwindcss -i src/input.css -o public/assets/css/site.css --minify`; `watch` idem com `--watch`.

- [ ] Passo 1: criar os arquivos; `composer install`; `npm install`.
- [ ] Passo 2: `npm run build` → gera `public/assets/css/site.css` sem erro.
- [ ] Passo 3: `vendor/bin/phpunit` → roda (0 testes) sem erro de configuração.

### Tarefa 2: CSRF e limite de envios (TDD)

**Arquivos:** `src/Csrf.php`, `src/RateLimiter.php`, `tests/CsrfTest.php`, `tests/RateLimiterTest.php`.

**Interfaces — produz:**
- `Csrf::token(): string` (gera/guarda em `$_SESSION['csrf']`, 32 bytes hex), `Csrf::validate(?string $token): bool` (`hash_equals`).
- `RateLimiter::__construct(string $dir, int $max, int $windowSeconds, ?\Closure $clock = null)`; `allow(string $ip): bool` (registra a tentativa e retorna se está dentro do limite). Chave do arquivo = `sha256($ip)`; guarda timestamps; descarta os fora da janela; usa `flock`.

- [ ] Passo 1: testes:
  - `testTokenValidaQuandoIgual`, `testTokenInvalidoQuandoDiferenteOuNulo`.
  - `testPermiteCincoEBloqueiaSexto` (max 5, janela 3600: 5× true, 6ª false).
  - `testLiberaAposJanela` (relógio injetado avança 3601 s → true).
  - `testIpsDiferentesSaoIndependentes`.
- [ ] Passo 2: `vendor/bin/phpunit` → FALHA (classes inexistentes).
- [ ] Passo 3: implementar.
- [ ] Passo 4: `vendor/bin/phpunit` → PASSA.

### Tarefa 3: Validação do formulário e envio (TDD)

**Arquivos:** `src/ContactForm.php`, `src/Mailer.php`, `tests/ContactFormTest.php`, `public/contato.php`.

**Interfaces:**
- Consome: `Config`, `Csrf`, `RateLimiter`.
- Produz: `ContactForm::validate(array $post): array{data: array<string,string>, errors: array<string,string>}`.
  - Campos: `nome`* (2–100), `empresa` (≤100), `email`* (`FILTER_VALIDATE_EMAIL`), `telefone` (≤30), `servico`* ∈ `['agents','mcp','rag','atendimento','outro']`, `mensagem`* (10–5000), `consentimento`* (presente), `website` = honeypot (preenchido → erro `spam`).
  - Remove `\r` e `\n` de todos os campos de linha única; `trim` em tudo.
  - Mensagens de erro em pt-BR, por campo.
- `Mailer::send(array $data): bool` — PHPMailer SMTP com valores do `.env`; `To` = `MAIL_TO`; `Reply-To` = e-mail do visitante; assunto `Contato pelo site — {serviço}`; corpo em texto puro. Em exceção: grava em `storage/logs/mail.log` e retorna `false`.
- `public/contato.php`: aceita só POST; ordem: CSRF → rate limit → validação → envio. Se `Accept: application/json` → responde JSON `{ok: bool, message: string, errors?: {...}}`; senão → redireciona para `/?enviado=1#contato` em sucesso, ou guarda erros e dados na sessão e redireciona para `/#contato`.

- [ ] Passo 1: testes: `testDadosValidosSemErros`, `testCamposObrigatorios` (nome, email, servico, mensagem, consentimento), `testEmailInvalido`, `testServicoForaDaLista`, `testHoneypotPreenchidoEhSpam`, `testRemoveQuebrasDeLinhaDeNomeEEmail` (`"Ana\r\nBcc: x@y.com"` → sem `\r\n`).
- [ ] Passo 2: rodar → FALHA.
- [ ] Passo 3: implementar `ContactForm`, `Mailer` e `public/contato.php`.
- [ ] Passo 4: rodar → PASSA.
- [ ] Passo 5: `php -S localhost:8000 -t public` e POST sem CSRF → recusa; com `.env` de SMTP inválido → mensagem amigável e linha em `mail.log`.

### Tarefa 4: Logo e ilustrações SVG

**Arquivos:** `public/assets/img/logo-a.svg`, `logo-b.svg`, `logo-c.svg`, `favicon.svg`, `agents.svg`, `mcp.svg`, `rag.svg`, `atendimento.svg`.

- Logo: "cgm" de letras arredondadas no espírito da CGM IT (`D:\DEV\CGM\cgmit.com\docs\cgm_logo.png`), **redesenhado, não copiado**; o gancho do "g" vira traço de circuito terminando num nó luminoso; "AI" em destaque; linha "inteligência artificial"; gradiente `#1d4ed8 → #3b82f6`. Três variações de composição (A, B, C). Usar `logo-a.svg` no site até o cliente escolher. `favicon.svg` = só o "g" com o nó.
- Ilustrações em linhas azuis sobre fundo transparente, com animação CSS leve dentro do SVG (pulsos, fluxo em `stroke-dashoffset`), desligada em `prefers-reduced-motion`: agente orquestrando ferramentas; IA conectada a sistemas (ERP, planilha, banco) por conectores; documentos alimentando uma busca com resposta citando fonte; balões de WhatsApp e Instagram lado a lado. Sem logos de terceiros.

- [ ] Passo 1: criar os SVGs.
- [ ] Passo 2: abrir cada um no navegador (Playwright) e tirar screenshot → legíveis sobre `#090d16`, sem cortes.

### Tarefa 5: Página — layout, seções e textos

**Arquivos:** `partials/*.php`, `partials/dados/servicos.php`, `public/index.php`, `public/privacidade.php`.

**Interfaces:**
- `partials/dados/servicos.php` retorna lista de `['id'=>'agents'|'mcp'|'rag'|'atendimento','titulo','frase','paragrafos'=>string[],'beneficios'=>string[],'imagem','alt']`.
- `partials/servico.php` recebe `$servico` e `$indice`; índice par → texto à esquerda / imagem à direita; ímpar → invertido; no mobile empilha imagem acima.
- Ordem em `index.php`: head → header (menu: Agents, MCP, RAG, Atendimento, Contato + botão WhatsApp; hambúrguer no mobile) → hero (título, subtítulo, "Fale conosco" `#contato`, "WhatsApp"; selo "by CGM IT") → 4 serviços → processo (Diagnóstico → Piloto → Produção) → contato (formulário com CSRF, honeypot oculto, consentimento com link para `/privacidade.php`, erros/dados vindos da sessão, mensagem de sucesso com `?enviado=1`) → footer (logo + "by CGM IT", endereços, e-mail, WhatsApp, © 2026 CGM AI, link privacidade).
- `head.php`: título, meta description, Open Graph, favicon, Inter (Google Fonts), `site.css`.
- Seções com `scroll-margin-top` igual à altura do menu.
- Textos: escrever para o empresário (resultado, tempo, atendimento 24h, decisões rápidas, dados protegidos; conceito em uma frase simples). Hero sugerido: "Inteligência artificial que trabalha pela sua empresa".

- [ ] Passo 1: implementar; `npm run build`.
- [ ] Passo 2: `php -S localhost:8000 -t public`; screenshots em 1440 px e 390 px → zigue-zague alterna no desktop, empilha no mobile; fundo `#090d16`; sem rolagem horizontal.
- [ ] Passo 3: revisão ortográfica dos textos (pt-BR).

### Tarefa 6: Interações em JS

**Arquivos:** `public/assets/js/site.js` (carregado com `defer`).

- Fade de navegação: clique em link `a[href^="#"]` → overlay `#fade` (fundo `#090d16`) vai a opacidade 1 em 200 ms → `scrollIntoView` instantâneo → `history.pushState` com a âncora → overlay volta a 0. `prefers-reduced-motion`: sem overlay, rolagem direta. Overlay com `pointer-events:none` e limpeza garantida (evita ficar preso).
- Revelação ao rolar: `IntersectionObserver` adiciona `.is-visible` a `[data-reveal]`.
- Menu mobile: abre/fecha; fecha ao clicar num item; `aria-expanded`.
- Formulário: com JS, envia via `fetch` com `Accept: application/json`, mostra erros por campo e sucesso sem recarregar; botão desabilitado durante o envio.
- Botão flutuante de WhatsApp fixo no canto inferior direito.

- [ ] Passo 1: implementar; `npm run build`.
- [ ] Passo 2: Playwright: clicar em "RAG" → URL `#rag`, seção visível, overlay com opacidade 0 ao fim; abrir `/#mcp` direto → seção MCP no topo; "voltar" → sem overlay; mobile: menu fecha após clique; enviar formulário vazio → erros por campo; com JS desabilitado → envio por POST funciona e volta com mensagem.

### Tarefa 7: Instruções de publicação

**Arquivos:** `docs/deploy.md`, `README.md`.

- `deploy.md` (Ubuntu + Nginx + PHP-FPM 8.1+): pacotes (`nginx php-fpm php-mbstring php-xml composer certbot python3-certbot-nginx`); DNS (A/AAAA de `cgmai.com.br` e `www`); envio dos arquivos (rsync, sem `node_modules`, com `site.css` já gerado); `composer install --no-dev --optimize-autoloader`; `.env` a partir de `.env.example` (permissão 640); `storage/` gravável por `www-data`; server block com `root .../public`, `try_files`, PHP-FPM, bloqueio de arquivos ocultos, cabeçalhos de segurança; `certbot --nginx -d cgmai.com.br -d www.cgmai.com.br`; redirecionamento www→raiz; SPF/DKIM/DMARC do domínio de e-mail; teste do formulário; como atualizar (rebuild do CSS localmente + rsync). Nota para Apache.
- `README.md`: rodar localmente (`composer install`, `npm install`, `npm run watch`, `php -S localhost:8000 -t public`), testes, trocar a logo (`logo-a/b/c`).

- [ ] Passo 1: escrever.
- [ ] Passo 2: conferir cada comando citado contra os arquivos reais (nomes de pastas, scripts npm).

### Tarefa 8: Verificação final
- [ ] `vendor/bin/phpunit` → tudo passa.
- [ ] `npm run build` sem avisos; `php -l` em todos os `.php` sem erro.
- [ ] Screenshots desktop e mobile de cada seção; checar os 5 itens do Foco de revisão.
- [ ] Lighthouse (Playwright/Chrome) em acessibilidade ≥ 90; contraste dos textos sobre `#090d16`.
