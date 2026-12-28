# Site CGM AI encorpado — Plano de implementação

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Encorpar a home da CGM AI com Áreas, a CGM AI Platform (na home e em `/platform/`), Preços, Segmentos com mini-cenas animadas, Sites, FAQ e um Fale Conosco ampliado, em português e inglês.

**Architecture:** Mesmo site PHP sem framework. Cada seção nova é um partial em `partials/`; todo texto mora em `lang/pt.php` e `lang/en.php` (mesmas chaves); `partials/pagina.php` define a ordem da home; `/platform/` segue o esquema de `public/privacidade.php` (bootstrap → `I18n::use()` → partial). Animações só em CSS, disparadas pela classe `is-visible` que o `site.js` já põe nos `[data-reveal]`.

**Tech Stack:** PHP 8.3, PHPUnit 10, Tailwind 3 (`npm run build`), PHPMailer (sem mudança de dependência). Nenhuma dependência nova.

**Spec:** `docs/superpowers/specs/2026-12-28-site-encorpado-design.md`

## Global Constraints

- Nada de ERP, PIX, boleto, assistente com nome próprio, sistemas prontos por ramo, blog, preço de site, números/clientes/depoimentos inventados.
- Textos próprios: nenhum título ou frase copiado da B1M.
- Toda chave nova existe em `lang/pt.php` e `lang/en.php`; `I18nTest::testDicionariosTemAsMesmasChaves` continua passando.
- Preços exatos: Projeto de IA da Empresa **R$ 1.999** (único, cerca de 2 semanas, abatido da Implementação se fechada em até 60 dias); CGM AI Platform **R$ 667/mês + R$ 797 de implantação** (Engage + Knowledge, 1 WhatsApp, 1 pessoa na caixa; Connect e Agents na proposta); Implementação **R$ 7.900** (1 agente ligado a 1 sistema, testes com casos reais, regras do que a IA faz sozinha). Nota: valores de partida; mensagens cobradas pela Meta à parte. Em inglês os valores continuam em R$.
- Link de teste: `https://wa.me/5531990997365?text=oi` — rótulo pt "Testar agora no WhatsApp", en "Try it now on WhatsApp" (en com nota de que a demonstração é em português). Aparece no hero, na seção Platform, em cada card de segmento e na `/platform/`.
- WhatsApp comercial do site continua `https://wa.me/13069850843` (menu, flutuante, rodapé, contato).
- Página utilizável sem JS; `prefers-reduced-motion` mostra tudo estático; paleta, Inter, fade e `data-reveal` mantidos.
- Escapar toda saída com `e()`; valores de query string só entram se estiverem na lista de chaves.
- Cartão (`/cartao/`, `/en/card/`) intocado; `tools/tests` continua passando.
- Commits locais por tarefa em Conventional Commits PT-BR na branch `feat/site-encorpado`; **push só quando o dono pedir**.

## Review Focus

1. `?interesse=` ou `?ramo=` com valor fora da lista (ou com HTML) → ignorado, nada é refletido na página. Teste na Tarefa 1.
2. Envio sem JS com erro de validação → o formulário volta com interesse e ramo ainda selecionados. Teste na Tarefa 1.
3. Link antigo `/#mcp`, `/#rag`, `/#atendimento` → cai no módulo equivalente da Platform. Teste na Tarefa 3.
4. Página em inglês com trecho esquecido em português. Teste-guarda na Tarefa 2 (cobre home e `/en/platform/`).
5. Visitante com "reduzir movimento" ou sem JS → mini-cenas aparecem completas, sem ficar invisíveis. Verificação na Tarefa 5 (CSS) e na Tarefa 7 (navegador).

---

### Tarefa 1: Fale Conosco ampliado (interesse, ramo e pré-seleção)

**Files:**
- Modify: `src/ContactForm.php`, `src/Mailer.php`, `partials/contato.php`, `lang/pt.php`, `lang/en.php`
- Test: `tests/ContactFormTest.php`, `tests/MailerTest.php`

**Interfaces:**
- Produces:
  - `ContactForm::SERVICOS` = `['projeto' => 'Projeto de IA da Empresa', 'platform' => 'CGM AI Platform', 'implementacao' => 'Implementação', 'site' => 'Site para a empresa', 'outro' => 'Outro assunto']` (campo POST continua `servico`).
  - `ContactForm::RAMOS` = `['restaurantes' => 'Restaurantes', 'clinicas' => 'Clínicas', 'agencias' => 'Agências de marketing', 'corretores' => 'Corretores de imóveis', 'outro' => 'Outro ramo']`.
  - `ContactForm::preselecao(array $query): array{servico: string, ramo: string}` — lê `interesse` e `ramo`; devolve `''` para chave ausente/inválida.
  - `validate()` passa a devolver `data['ramo']` (`''` permitido; fora da lista → `errors['ramo']`).
  - `Mailer::corpo(array $data): string` (pública, estática) monta o texto do e-mail, com as linhas `Interesse: …` e `Ramo: …` (`-` se vazio); `send()` usa `corpo()`. Assunto: `Contato pelo site — <rótulo do interesse>`.
  - Chaves de texto: `contato.titulo` = "Conte como é um dia na sua empresa." / "Tell us what a day at your company looks like."; `contato.servico` = "O que você procura" / "What are you looking for"; `contato.servicos.{projeto,platform,implementacao,site,outro}`; `contato.ramo`, `contato.ramo_opcional`, `contato.ramos.{restaurantes,clinicas,agencias,corretores,outro}`; `contato.whatsapp_agora`; `form.erros.ramo`.

- [ ] **Step 1: Testes que falham** em `tests/ContactFormTest.php`:
  - `testAceitaNovosInteresses` — para cada chave de `SERVICOS`, `validate()` sem `errors['servico']`; `'agents'` agora dá erro.
  - `testRamoOpcionalEValidado` — `ramo=''` e `ramo='clinicas'` sem erro; `ramo='padaria'` e `ramo=['x']` com `errors['ramo']`.
  - `testPreselecaoSoAceitaChavesDaLista` — `preselecao(['interesse'=>'platform','ramo'=>'outro'])` = `['servico'=>'platform','ramo'=>'outro']`; `preselecao(['interesse'=>'<b>x</b>','ramo'=>'zzz'])` = `['servico'=>'','ramo'=>'']`; `preselecao([])` idem; valores não-string ignorados.
  - Em `tests/MailerTest.php`: `testCorpoTrazInteresseERamo` — `corpo()` contém `"Interesse: CGM AI Platform"` e `"Ramo: Clínicas"`; com ramo vazio contém `"Ramo: -"`.
- [ ] **Step 2:** `vendor/bin/phpunit` → os 4 novos falham.
- [ ] **Step 3:** Implementar as constantes, `preselecao()`, o campo `ramo` em `validate()` e `Mailer::corpo()`.
- [ ] **Step 4:** Atualizar `partials/contato.php`: título/texto novos; select "O que você procura" com `SERVICOS`; select opcional "Ramo da empresa" (`<option value="">` = `contato.ramo_opcional`); seleção = valor devolvido pelo POST com erro (`$form['data']`) ou, sem ele, `ContactForm::preselecao($_GET)`; link "Prefiro chamar no WhatsApp agora" (`wa.me/13069850843`). Textos pt e en.
- [ ] **Step 5:** `vendor/bin/phpunit` → tudo PASS (incluindo `I18nTest`).
- [ ] **Step 6: Commit** `feat(contato): interesse por oferta, ramo e pré-seleção pelo link`.

### Tarefa 2: Teste de renderização, hero, menu e Áreas

**Files:**
- Create: `tests/PaginasTest.php`, `partials/areas.php`
- Modify: `partials/hero.php`, `partials/pagina.php`, `lang/pt.php`, `lang/en.php`

**Interfaces:**
- Produces: helper de teste `PaginasTest::renderizar(string $script): string` — roda `PHP_BINARY <raiz>/public/<script>` com `proc_open`, `cwd` na raiz, e devolve o HTML (falha o teste se o código de saída ≠ 0). As Tarefas 3–6 acrescentam asserções neste arquivo.
- Chaves: `menu` = `['platform'=>…, 'areas'=>…, 'precos'=>…, 'segmentos'=>…, 'contato'=>…]` (pt: Platform, Áreas, Preços, Segmentos, Contato; en: Platform, Areas, Pricing, Industries, Contact); `teste_whatsapp.url` = `https://wa.me/5531990997365?text=oi`, `teste_whatsapp.rotulo`, `teste_whatsapp.nota` (pt vazio; en "The demo is in Portuguese."); `hero.*` (eyebrow com as áreas, título "do atendimento à controladoria", `cta` = "Quero IA na minha empresa"); `areas.eyebrow|titulo|texto|aprovacao` e `areas.itens` = lista de 5 `['id','nome','frase','tarefas'=>[3 strings],'icone'=>'<path d=…>']` na ordem Atendimento, Comercial, Financeiro, Controladoria, Marketing.

- [ ] **Step 1: Testes que falham** em `tests/PaginasTest.php`:
  - `testHomeRenderizaNosDoisIdiomas` — `index.php` tem `<html lang="pt-BR">` e `en/index.php` tem `<html lang="en">` (valor de `html_lang` em `lang/en.php`).
  - `testMenuEAncorasDaHome` (pt e en) — o HTML contém `href="#platform"`, `#areas`, `#precos`, `#segmentos`, `#contato` e os `id` correspondentes.
  - `testSecaoAreas` — `id="areas"` com 5 itens `data-area="atendimento|comercial|financeiro|controladoria|marketing"`, e o texto "Controladoria" (pt) / "Controlling" (en).
  - `testHeroTemTesteNoWhatsapp` — contém `https://wa.me/5531990997365?text=oi` e `href="#contato"`.
  - `testInglesSemPortugues` — `en/index.php` (e, a partir da Tarefa 6, `en/platform/index.php`) não contém, fora de `<option lang="pt">`/atributos `hreflang`, as palavras: `você`, `empresa`, `ção`, `Seu ramo`, `Conte como`.
- [ ] **Step 2:** `vendor/bin/phpunit --filter PaginasTest` → falham.
- [ ] **Step 3:** Hero novo, `partials/areas.php` (grade 5 cards, ícone SVG inline, `data-reveal`, linha de destaque `areas.aprovacao`), `pagina.php` chamando `areas.php` após o hero. Textos pt/en.
- [ ] **Step 4:** `vendor/bin/phpunit` → PASS. `npm run build` sem erro.
- [ ] **Step 5: Commit** `feat(home): hero renovado, menu novo e seção de áreas`.

### Tarefa 3: CGM AI Platform na home

**Files:**
- Create: `partials/platform-home.php`
- Modify: `partials/servico.php`, `partials/pagina.php`, `lang/pt.php`, `lang/en.php`
- Test: `tests/PaginasTest.php`

**Interfaces:**
- Chaves: `platform.eyebrow|titulo|texto|modular`; `servicos` vira a lista dos 4 módulos na ordem Knowledge, Connect, Engage, Agents, cada um com `id` (`knowledge|connect|engage|agents`), `alias` (`rag|mcp|atendimento|''`), `eyebrow`, `titulo`, `paragrafos` (o que faz; para quem serve), `beneficios` (ganho prático), `nota` (opcional: Mercado Livre no Connect), `imagem` (`rag.svg`, `mcp.svg`, `atendimento.svg`, `agents.svg`), `alt`; `platform.porque` (5 itens do documento; o 5º diz "demonstração por ramo" sem lista); `platform.cta_pagina` (→ `/platform/` ou `/en/platform/`, via chave `platform.url`).
- Produces: `servico.php` emite `<span id="<alias>" class="block -translate-y-24" aria-hidden="true"></span>` quando `alias` ≠ `''`, e a `nota` quando existir.

- [ ] **Step 1: Testes que falham:** `testPlatformNaHome` (pt/en) — `id="platform"`, os 4 ids de módulo, os aliases `id="rag"`, `id="mcp"`, `id="atendimento"`, link para `platform.url`, link de teste no WhatsApp; `testAgentsMantidoComoAncora` — `id="agents"` existe uma única vez.
- [ ] **Step 2:** rodar → falham.
- [ ] **Step 3:** `platform-home.php` (abertura + `foreach t('servicos')` com `servico.php` + bloco "Por que a Platform" + 2 botões); `pagina.php` troca o laço antigo por este partial, após `areas.php`. Textos fiéis a `docs/2026-12-28-cgm-ai-platform-pagina-produto.pdf`, enxutos.
- [ ] **Step 4:** `vendor/bin/phpunit` → PASS.
- [ ] **Step 5: Commit** `feat(home): CGM AI Platform com os módulos Knowledge, Connect, Engage e Agents`.

### Tarefa 4: Preços, Sites, Como trabalhamos e Antes de começar

**Files:**
- Create: `partials/precos.php`, `partials/sites.php`, `partials/faq.php`
- Modify: `partials/processo.php` (só texto via lang), `partials/pagina.php`, `lang/pt.php`, `lang/en.php`
- Test: `tests/PaginasTest.php`

**Interfaces:**
- Chaves: `precos.eyebrow|titulo|texto|nota`; `precos.planos` = 3 itens na ordem projeto, platform, implementacao, cada um `['chave','nome','etiqueta','preco','periodo','extra','inclui'=>[…],'obs','cta','destaque'=>bool]` (só `platform` com `destaque` = true); `sites.eyebrow|titulo|texto|pontos(3)|cta`; `processo.etapas[1]` passa a citar o piloto de escopo fechado; `faq.eyebrow|titulo|itens` = 6 pares `[pergunta, resposta]` na ordem do spec.
- Consumes: `ContactForm::SERVICOS` (Tarefa 1) — os botões levam a `?interesse=<chave>#contato` (`projeto`, `platform`, `implementacao`, `site`).

- [ ] **Step 1: Testes que falham:** `testPrecos` (pt) — `id="precos"`, textos `R$ 1.999`, `R$ 667`, `R$ 797`, `R$ 7.900`, links `?interesse=projeto#contato`, `?interesse=platform#contato`, `?interesse=implementacao#contato`, nota da Meta; en com os mesmos valores em R$. `testSites` — `id="sites"` e `?interesse=site#contato`. `testFaq` — `id="faq"` com 6 `<details>`. `testOrdemDasSecoes` — os `id` aparecem no HTML nesta ordem: topo, areas, platform, precos, sites, como-trabalhamos, faq, contato (a Tarefa 5 insere `segmentos` entre `precos` e `sites`).
- [ ] **Step 2:** rodar → falham.
- [ ] **Step 3:** Os três partials (cards de preço com a Platform no meio, destacada; bloco de sites; `<details>`/`<summary>` estilizados), ordem em `pagina.php`, textos pt/en.
- [ ] **Step 4:** `vendor/bin/phpunit` → PASS.
- [ ] **Step 5: Commit** `feat(home): preços, criação de sites e perguntas frequentes`.

### Tarefa 5: Segmentos com mini-cenas animadas

**Files:**
- Create: `partials/segmentos.php`
- Modify: `src/input.css`, `partials/pagina.php`, `lang/pt.php`, `lang/en.php`
- Test: `tests/PaginasTest.php`

**Interfaces:**
- Chaves: `segmentos.eyebrow|titulo|texto|ilustracao` ("Exemplo ilustrativo" / "Illustrative example"); `segmentos.itens` = 4 itens na ordem restaurantes, clinicas, agencias, corretores, cada um `['chave','nome','frase','situacoes'=>[3–4],'cena'=>[['tipo'=>'cliente'|'ia'|'status','texto'=>…], …3–4 linhas]]`; `segmentos.outro.titulo` ("Seu ramo não está aqui? Conte como a empresa trabalha."), `segmentos.outro.cta`.
- Consumes: `ContactForm::RAMOS` (Tarefa 1) — o bloco final leva a `?ramo=outro#contato`; cada card tem o link de teste no WhatsApp.
- CSS (em `src/input.css`): `.cena-linha` com `style="--i:N"`; `.js [data-reveal] .cena-linha { opacity:0 }`; `.js [data-reveal].is-visible .cena-linha { animation: cena-entra .5s ease forwards; animation-delay: calc(var(--i) * .7s) }`; dentro do bloco `prefers-reduced-motion` já existente: `.cena-linha { opacity:1; animation:none }`. Sem JS novo.

- [ ] **Step 1: Testes que falham:** `testSegmentos` (pt/en) — `id="segmentos"`, 4 cards `data-segmento="restaurantes|clinicas|agencias|corretores"`, cada um com `.cena-linha` (3–4) e o link de teste; o bloco final com `?ramo=outro#contato`; o texto `segmentos.ilustracao`. `testOrdemDasSecoes` completo (com `segmentos` entre `precos` e `sites`). `testSegmentosSemProdutoDeTerceiros` — o HTML não contém "Mercado Livre", "Neusa", "Imobi", "Pix".
- [ ] **Step 2:** rodar → falham.
- [ ] **Step 3:** Partial, CSS e textos (cenas próprias: clínica confirma consulta e nunca dá orientação de saúde; restaurante recebe pedido e manda à cozinha; agência envia rascunho para aprovação; corretor responde lead da noite e sugere visita).
- [ ] **Step 4:** `vendor/bin/phpunit` → PASS; `npm run build`; conferir no `site.css` que `cena-entra` existe.
- [ ] **Step 5: Commit** `feat(home): segmentos com mini-cenas animadas`.

### Tarefa 6: Página `/platform/` e `/en/platform/`

**Files:**
- Create: `partials/platform-pagina.php`, `public/platform/index.php`, `public/en/platform/index.php`
- Modify: `partials/head.php` (aceitar `$metaPagina` opcional: title, description, canonical, hreflang pt/en), `lang/pt.php`, `lang/en.php`
- Test: `tests/PaginasTest.php`

**Interfaces:**
- Consumes: `t('servicos')` e `partials/servico.php` (Tarefa 3) para os 4 módulos; `precos.planos` item `platform` (Tarefa 4) para o card de preço; `teste_whatsapp.*` (Tarefa 2).
- Chaves: `platform_pagina.meta_title|meta_description|hero_titulo|hero_texto|comeca_titulo|comeca_texto|teste_titulo|teste_texto|teste_aviso` (dados da demonstração são fictícios) e `platform.url` (`/platform/`, `/en/platform/`).
- Os `public/*/index.php` seguem `public/privacidade.php`: bootstrap → `I18n::use()` → `$paginaInterna = true` → partial.

- [ ] **Step 1: Testes que falham:** `testPaginaPlatform` (pt/en) — `<h1>` com "CGM AI Platform", canonical `https://cgmai.com.br/platform/` (en `/en/platform/`), hreflang cruzado, 4 módulos, "Como começa"/"How it starts", link de teste, aviso de dados fictícios, preço `R$ 667`, link `/?interesse=platform#contato` (en `/en/?interesse=platform#contato`); menu com links absolutos para a home (`/#areas`). Acrescentar `en/platform/index.php` ao `testInglesSemPortugues`.
- [ ] **Step 2:** rodar → falham.
- [ ] **Step 3:** Implementar head opcional, partial e os dois `index.php`.
- [ ] **Step 4:** `vendor/bin/phpunit` → PASS; `.venv/Scripts/python -m pytest tools/tests -q` → 60 passed (cartão intacto).
- [ ] **Step 5: Commit** `feat(platform): página da CGM AI Platform em pt e en`.

### Tarefa 7: Verificação no navegador e documentação

**Files:**
- Modify: `README.md` (seções novas e onde ficam os textos/preços), `docs/deploy.md` (lembrar `npm run build` + commit do `site.css` antes do `git pull` na Hostinger)

- [ ] **Step 1:** `npm run build`; `php -S localhost:8000 -t public`; capturas 1440 e 390 de `/`, `/en/`, `/platform/`, `/en/platform/`.
- [ ] **Step 2:** Conferir: menu e fade para cada âncora nova; `/#mcp` cai no Connect; mini-cenas animam ao rolar; com `prefers-reduced-motion` (emulação do Playwright) e com JS desligado tudo aparece; `<details>` abre sem JS; botão de preço pré-seleciona o interesse; "Seu ramo não está aqui?" pré-seleciona "Outro ramo"; envio sem JS com erro mantém interesse e ramo; select legível no tema escuro.
- [ ] **Step 3:** `vendor/bin/phpunit` e `pytest tools/tests` → tudo PASS; `php -l` em todos os PHP.
- [ ] **Step 4:** Atualizar README e deploy.md.
- [ ] **Step 5: Commit** `docs: seções novas do site e publicação`.
