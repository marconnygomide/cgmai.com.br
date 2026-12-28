# Site CGM AI encorpado: áreas, Platform, preços e segmentos — design

Data: 2026-12-28 · Status: revisado; aguardando aprovação do dono

## Intenção

Hoje o site da CGM AI é uma vitrine de apresentação. Ele está bom e fica: visual escuro e azul, zigue-zague, fade, formulário, bilíngue, cartão. O dono quer **encorpá-lo** para vender. Isso significa:
- mostrar o que a IA faz em cada área da empresa;
- dar destaque ao produto carro-chefe, a **CGM AI Platform**;
- mostrar preço claro;
- mostrar exemplos por ramo de negócio.

A referência foi o site da B1M Digital (https://www.b1mdigital.com.br/). A ideia é adaptar o que é bom, nunca copiar textos, nomes ou layout.

O público continua sendo o empresário que decide a compra. Fala-se de resultado e não de tecnologia.

## Objetivos
- Áreas da empresa com IA: Atendimento, Comercial, Financeiro, Controladoria e Marketing.
- A CGM AI Platform como miolo da home, com uma página própria.
- Três ofertas com preço: Projeto de IA da Empresa, CGM AI Platform e Implementação.
- IA por segmento: restaurantes, clínicas, agências e corretores, mais o bloco "Seu ramo não está aqui?".
- Oferta de criação de site ("A CGM cria o site da sua empresa").
- "Antes de começar": perguntas frequentes curtas.
- Fale Conosco no espírito de "conte como é um dia na sua empresa".
- Tudo nos dois idiomas, com o inglês atualizado junto com o português.

## Fora do escopo (não fazer)
- ERP, PIX e boleto.
- Assistente com nome próprio (tipo "Bia").
- Sistemas prontos por ramo. Nos segmentos não se cita produto específico, só o que a CGM faz.
- Blog.
- Preço de site.
- Depoimentos, números ou clientes inventados.
- Trocar de linguagem: o site segue em PHP.

## Anti-objetivos (seria falha mesmo funcionando)
- O site parecer uma cópia da B1M: mesmos títulos, mesma ordem de cards, mesmos textos.
- Perder o que já funciona: cartão em `/cartao/` e `/en/card/`, formulário com CSRF, limite de envios e cópia por e-mail, fade, visual.
- Inglês desatualizado ou com trechos em português.
- Prometer o que a Platform não faz. O texto da Platform segue o documento do dono (`docs/2026-12-28-cgm-ai-platform-pagina-produto.pdf`).

## Restrições
- PHP 8.1+ sem framework, Tailwind compilado (`npm run build`, com o `site.css` versionado) e Hostinger com o `.htaccess` atual.
- Textos só em `lang/pt.php` e `lang/en.php`, com as mesmas chaves. O teste `I18nTest` já garante isso.
- Mantém a paleta, a fonte Inter, `data-reveal`, o fade e `prefers-reduced-motion`. Sem bibliotecas novas.
- Página utilizável sem JS.

## Abordagens consideradas
1. **Escolhida: estender o site PHP atual.** Seções novas como partials, textos nos dicionários e uma página `/platform/` no mesmo esquema das páginas internas (privacidade). É o que preserva o que já funciona e já está no ar.
2. Reescrever em Python, como sugerido de passagem. Descartada: refaria formulário, e-mail e publicação sem ganho para o visitante. O Python continua só no gerador do cartão.
3. Uma página por seção (áreas, preços, segmentos). Descartada por ora: o site é de apresentação e a página única com âncoras e fade é o padrão escolhido. Só a Platform ganha página própria, para ter link direto e virar a futura página do SaaS.

## Como fica a home (ordem)

```
Menu: Platform · Áreas · Preços · Segmentos · Contato   PT|EN  [WhatsApp]
1. Hero               (existente, texto ajustado)
2. Áreas              (nova)
3. CGM AI Platform    (zigue-zague existente, convertido)
4. Preços             (nova)
5. Segmentos          (nova)
6. Sites              (nova)
7. Como trabalhamos   (existente)
8. Antes de começar   (nova)
9. Fale Conosco       (existente, ampliado)
Rodapé (existente)
```

### 1. Hero
- Mantém o layout.
- Novo título na linha de "IA trabalhando na sua empresa, do atendimento à controladoria" (redação própria, sem copiar a B1M).
- Botões: "Quero IA na minha empresa" (#contato), "Testar agora no WhatsApp" (link de teste) e o WhatsApp atual.
- O eyebrow passa a citar as áreas, e não as siglas.

### 2. Áreas (`#areas`)
- Grade de 5 cards: Atendimento, Comercial, Financeiro, Controladoria e Marketing.
- Cada card tem ícone SVG inline, nome, uma frase e três tarefas de exemplo.
- Texto próprio, sempre com a mensagem "você aprova o que importa": a IA prepara e a pessoa decide.
- Exemplos, a redigir pelo construtor:
  - **Atendimento:** responde 24h e passa para a equipe com o histórico.
  - **Comercial:** qualifica o contato, prepara a proposta e lembra o retorno.
  - **Financeiro:** avisa o que vence, cobra com a régua aprovada e resume o caixa do dia.
  - **Controladoria:** fecha números, aponta desvio entre o orçado e o realizado, e entrega o relatório gerencial no horário.
  - **Marketing:** rascunha posts e campanhas e responde comentários, tudo com aprovação antes de publicar.
- Fecha com uma linha de destaque: "Dinheiro, cliente e publicação só saem com o seu OK" (redação própria).

### 3. CGM AI Platform (`#platform`)
- Abertura: título e subtítulo do documento ("Atendimento que responde, consulta e não deixa cliente esperando"), mais "você contrata só os módulos que fazem sentido".
- O zigue-zague existente (`partials/servico.php`, `t('servicos')`) passa a ter quatro módulos, reaproveitando as ilustrações:
  - **Knowledge**, com `rag.svg`;
  - **Connect**, com `mcp.svg`;
  - **Engage**, com `atendimento.svg`;
  - **Agents**, com `agents.svg`.
  - Os ids das âncoras viram `knowledge`, `connect`, `engage` e `agents`.
  - *Decisão do construtor:* os ids antigos (`#mcp`, `#rag`, `#atendimento`) continuam válidos como âncoras vazias no início dos blocos correspondentes (Connect, Knowledge e Engage), para links antigos não quebrarem. O `#agents` segue no bloco Agents.
- Cada módulo: eyebrow com o nome, título curto, "o que faz" e "para quem serve" como parágrafos, e "ganho prático" como lista de benefícios.
- Textos fiéis ao documento, enxugados para o espaço. A menção ao Mercado Livre fica como nota no Connect, e os dois agentes (Coordenador de Atendimento e Vendas Mercado Livre) ficam no Agents.
- Depois dos quatro módulos, um bloco "Por que a Platform" (os 5 itens do documento) e dois botões: "Conhecer a Platform" (`/platform/`) e "Testar agora no WhatsApp".

### 4. Preços (`#precos`)
- Título na linha de "Primeiro o projeto, depois o agente" (redação própria). Três cards, com a Platform no meio e em destaque:
  - **Projeto de IA da Empresa: R$ 1.999**, pagamento único, cerca de 2 semanas. Inclui o mapa das tarefas que se repetem, o que dá para integrar hoje e a ordem, o prazo e o valor de cada passo. Nota: abatido da Implementação se ela for fechada em até 60 dias.
  - **CGM AI Platform: R$ 667/mês + R$ 797 de implantação.** Não precisa do Projeto. Inclui Engage + Knowledge, 1 número de WhatsApp e 1 pessoa da equipe na caixa de atendimento. Connect e Agents entram na proposta.
  - **Implementação: R$ 7.900.** Inclui um agente ligado a um sistema da empresa, testes com casos reais antes de liberar e regras do que a IA faz sozinha e do que passa para a pessoa.
- Nota geral: os valores são de partida e a proposta fecha o total (canais, pessoas, integrações). As mensagens cobradas pela Meta no WhatsApp são pagas à parte.
- Cada card tem um botão para #contato. O link já escolhe a oferta no formulário (ver Fale Conosco).
- Em inglês os preços ficam em reais (R$), com a mesma nota. Não há conversão de moeda.

### 5. Segmentos (`#segmentos`)
- Grade de 4 cards: Restaurantes, Clínicas, Agências de marketing e Corretores de imóveis.
- Cada card: ícone, nome, uma frase e 3 a 4 situações do dia a dia com IA, sem citar sistema específico. Por exemplo:
  - **Clínica:** confirma consulta na véspera, responde dúvida fora do horário (horário, endereço, preparo aprovado; nunca orientação de saúde) e lista quem não volta há meses.
  - **Restaurante:** cardápio e horário respondidos na hora, pedido organizado para a equipe e resumo do movimento.
  - **Agência:** ata da reunião, rascunho para aprovação e relatório do mês.
  - **Corretor:** lead da noite respondido com as informações do imóvel e visita sugerida para a agenda.
- **Mini-cena animada por segmento** (aprovada pelo dono em 2026-12-28):
  - Cada card tem uma pequena tela, em HTML e CSS, com 3 ou 4 linhas que aparecem em sequência: um balão de mensagem do cliente, a resposta da IA e um selo de status ("Confirmado", "Enviado à cozinha", "Aguardando você").
  - Ideia própria. A B1M serviu só de inspiração para "mostrar a rotina acontecendo".
  - Só CSS (`@keyframes` com atrasos). A animação começa quando o card entra na tela, pelo mesmo `data-reveal`, e roda uma vez.
  - Com `prefers-reduced-motion`, ou sem JS, tudo aparece pronto e estático.
  - Os dados da cena são de exemplo e ficam marcados como ilustração.
- Cada card de segmento tem o botão "Testar agora no WhatsApp". O número de demonstração (31 99099-7365) só tem demonstrações; o WhatsApp oficial de cada cliente é levantado no projeto. *Decidido pelo dono em 2026-12-28.*
- Bloco final: "Seu ramo não está aqui? Conte como a empresa trabalha." O botão leva a `?ramo=outro#contato`. O PHP pré-seleciona "Outro ramo" no formulário, o que também funciona sem JS.

### 6. Sites (`#sites`)
- Bloco curto: "A CGM cria o site da sua empresa".
- Três pontos: feito sob medida e sem modelo pronto; pronto para o Google e para o WhatsApp; domínio em nome do cliente.
- Botão "Quero o meu site", que leva a #contato com a oferta "Site" pré-selecionada.
- Sem preço nem portfólio. Pode citar este próprio site como exemplo, sem link extra.

### 7. Como trabalhamos (existente)
- Mantém as 3 etapas (Diagnóstico, Piloto e Produção).
- A etapa Piloto incorpora o "piloto de escopo fechado" do documento: um atendimento, os seus documentos, o seu WhatsApp, e só depois ampliar.

### 8. Antes de começar (`#faq`)
- Seis perguntas com `<details>`/`<summary>`, que abrem e fecham sem JS:
  1. Preciso trocar os sistemas que uso?
  2. A IA decide sozinha?
  3. Meus dados ficam seguros? (consulta somente leitura, código de verificação, acesso só para quem você autorizar)
  4. Quanto tempo leva para começar?
  5. Posso testar antes de contratar? (Teste agora no WhatsApp; piloto)
  6. Vocês atendem a minha cidade? (100% online, Brasil e EUA)
- Respostas curtas e próprias. Nada de prometer prazo exato que o dono não deu: na 4, "o Projeto leva cerca de 2 semanas; o piloto é combinado na proposta".

### 9. Fale Conosco (existente, ampliado)
- Título "Conte como é um dia na sua empresa" (adaptação acordada) e texto de apoio. Mantém o link "Prefiro chamar no WhatsApp".
- Campos: nome, empresa, e-mail, telefone, **interesse** (obrigatório), **ramo** (opcional), mensagem e consentimento.
- **Interesse** substitui o "Serviço de interesse" atual. Opções:
  - `projeto` (Projeto de IA da Empresa);
  - `platform` (CGM AI Platform);
  - `implementacao` (Implementação);
  - `site` (Site para a empresa);
  - `outro` (Outro assunto).
  - O campo continua se chamando `servico` no POST, para não quebrar o endpoint. Os rótulos em pt para o e-mail ficam em `ContactForm::SERVICOS`.
- **Ramo:** `restaurantes`, `clinicas`, `agencias`, `corretores`, `outro`, ou vazio. Valor fora da lista é erro de validação. O ramo entra no e-mail interno.
- Pré-seleção via query string: `?interesse=<chave>` e `?ramo=<chave>`. Só se aceitam chaves da lista; qualquer outro valor é ignorado. Os botões de preço, de site e de segmento usam isso.

### Página `/platform/` e `/en/platform/`
- Arquivos `public/platform/index.php` e `public/en/platform/index.php`, no mesmo esquema de `privacidade.php`: `$paginaInterna = true`, com header e rodapé do site.
- Conteúdo:
  - hero da Platform;
  - os quatro módulos completos ("O que faz", "Para quem serve", "Ganho prático"), com as ilustrações;
  - "Por que a Platform";
  - "Como começa" (piloto);
  - "Teste agora, leva um minuto": mande "oi" para 31 99099-7365 e escolha "Testar uma IA". Os dados da demonstração são fictícios;
  - card de preço da Platform e botão para o Fale Conosco da home com `?interesse=platform#contato`.
- Meta tags: title, description, canonical, hreflang e og próprios.
- O menu, nas páginas internas, aponta para as âncoras da home (já funciona assim).

### Teste agora no WhatsApp
- Link: `https://wa.me/5531990997365?text=oi`.
- Rótulo pt "Testar agora no WhatsApp"; en "Try it now on WhatsApp".
- Em inglês fica a nota de que a demonstração é em português.
- O WhatsApp comercial do site (+1 306 985-0843) continua no menu, no botão flutuante e no rodapé.

## Inglês
- Toda chave nova existe nos dois dicionários, e a tradução é feita junto com o texto em português.
- O `I18nTest` continua passando.
- Um teste novo garante que a home em inglês e a `/en/platform/` não contêm palavras-sinal do português: "você", "empresa", "ção", "Seu ramo".

## Testes
- **PHPUnit:**
  - `ContactForm` aceita as novas chaves de interesse e de ramo, recusa valores fora da lista e aceita ramo vazio.
  - O e-mail inclui interesse e ramo.
  - A pré-seleção ignora valores fora da lista.
  - As páginas (home pt/en e platform pt/en) renderizam pelo CLI com âncoras, títulos e links esperados: `wa.me/5531990997365?text=oi`, `/platform/` e `?interesse=platform#contato`.
- **Navegador:** capturas em desktop (1440) e celular (390) da home e da `/platform/` nos dois idiomas; menu, fade e âncoras novas; `<details>` sem JS.
- **Cartão:** os testes do cartão (`tools/tests`) continuam passando sem mudança.

## Decisões tomadas pelo coordenador (o dono confere na leitura)
- Projeto de IA: "cerca de 2 semanas".
- Implementação: 1 agente ligado a 1 sistema, testes com casos reais, regras do que a IA faz sozinha.
- Âncoras antigas `#mcp`, `#rag` e `#atendimento` mantidas como apelidos.
- "Por que a Platform": a demonstração é descrita como "por ramo", sem lista fechada de ramos.

## Decisões do construtor (a registrar no plano)
- Ícones das áreas e dos segmentos: SVG inline simples, no estilo das ilustrações atuais. Não serão criadas ilustrações grandes novas.
- Redação final dos textos novos, no tom atual e fiel aos fatos acima.
- Classes Tailwind e ajustes finos de layout dos cards de preço (destaque da Platform).

## Fora deste trabalho, para depois
- Página por segmento.
- Checkout ou assinatura do SaaS.
- Preço em dólar.
