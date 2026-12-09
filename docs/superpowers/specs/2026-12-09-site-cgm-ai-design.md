# Site institucional da CGM AI — design

Data: 2026-12-09 · Domínio: cgmai.com.br

## Intenção e porquê
A CGM AI é o braço de Inteligência Artificial da CGM IT (consultoria SAP, www.cgmit.com). O site serve, por enquanto, **apenas para apresentar** a empresa e seus serviços a potenciais clientes e gerar contato (formulário e WhatsApp). Em breve, o mesmo site venderá um SaaS; a estrutura precisa acomodar isso sem refazer a home.

## Objetivos
- Apresentar os serviços: **Agents, MCP, RAG, atendimento com IA via WhatsApp e via Instagram**.
- Visual no **mesmo estilo de http://ia.cgmit.com/**: escuro, azul, moderno.
- Converter visitas em contato: formulário por e-mail e botão de WhatsApp.
- Nova logo da CGM AI, azul, inspirada (não idêntica) na logo da CGM IT.

## Não objetivos (por agora)
- SaaS, login, área de cliente, pagamentos.
- Páginas separadas por serviço e SEO por serviço.
- Versão em inglês, blog, CMS.

## Anti-objetivos (seria fracasso mesmo funcionando)
- Visual que destoe do ia.cgmit.com (claro, colorido, "template genérico").
- Logo que seja só a da CGM IT recolorida ou com o texto trocado.
- Fotos genéricas de "robô"/banco de imagens.
- Formulário que caia em spam ou exponha credenciais no código.

## Restrições
- PHP no servidor (VPS própria do cliente). Sem Node em produção.
- Credenciais fora do código (`.env` fora da raiz pública).
- Textos em português do Brasil, com boa revisão (o dono é escritor).
- Dependências novas: apenas Tailwind CSS (build, via npm) e PHPMailer (Composer).

## Abordagens consideradas
1. **PHP + Tailwind compilado (ESCOLHIDA).** Partials PHP; Tailwind gerado via `npm run build` em um CSS final estático. Visual fiel ao ia.cgmit.com (que usa Tailwind), reaproveitável no SaaS. Custo: passo de build ao mudar layout.
2. PHP + Tailwind via CDN (como o ia.cgmit.com). Zero build, mas desaconselhado em produção (peso, flash sem estilo).
3. PHP + CSS à mão. Sem dependências, mas mais trabalho para o mesmo acabamento e para evoluir.

Escolhida a 1 pelo cliente.

## Decisões do cliente
- Página única com seções e menu por âncoras (como cgmit.com e ia.cgmit.com).
- Seções de serviço em **zigue-zague**: Agents (texto à esquerda, imagem à direita), MCP (imagem à esquerda, texto à direita), e assim alternando.
- **Fade** ao clicar no menu até o tópico.
- Formulário de contato em PHP + botão de WhatsApp.
- Rodapé com os mesmos endereços da CGM IT.
- E-mail oficial: **contato@cgmai.com.br**.
- Instruções de publicação na VPS incluídas.

## Identidade visual (referência ia.cgmit.com)
- Fonte: Inter (400–800).
- Fundo: `#090d16`. Azuis: `#1e3a8a`, `#1d4ed8`, `#2563eb`, `#3b82f6`; texto claro/realce `#dbeafe`, `#eff6ff`.
- Brilhos/gradientes azuis sutis, cartões com borda translúcida.

## Estrutura da página (proposta, aceita pelo cliente)
1. **Menu fixo**: logo · Agents · MCP · RAG · Atendimento · Contato · botão WhatsApp. Mobile: menu hambúrguer.
2. **Hero**: título forte sobre IA para empresas, subtítulo, botões "Fale conosco" (#contato) e "WhatsApp".
3. **Quatro blocos em zigue-zague** (decisão do cliente: WhatsApp e Instagram juntos), cada um com título, 1–2 parágrafos, 3–4 tópicos de benefício e ilustração:
   - Agents (texto | imagem)
   - MCP (imagem | texto)
   - RAG (texto | imagem)
   - Atendimento automático no WhatsApp e no Instagram (imagem | texto)

   **Tom dos textos (decisão do cliente):** escritos para o **empresário/decisor**, não para o analista de TI. Falam de resultado — tempo economizado, atendimento 24h, menos retrabalho, decisões mais rápidas, dados da empresa protegidos — e explicam o conceito em uma frase simples, sem jargão. O objetivo é mostrar que vale a pena contratar. Sem números, clientes ou cases inventados.
   No mobile, empilha (imagem acima do texto).
4. **Como trabalhamos**: diagnóstico → piloto → produção.
5. ~~Faixa "braço de IA"~~ removida pelo cliente. Em vez dela, um selo discreto **"by CGM IT"** com link para https://www.cgmit.com (junto da logo no rodapé e/ou abaixo do hero).
6. **Contato**: formulário — Nome*, Empresa, E-mail*, Telefone, Serviço de interesse* (Agents, MCP, RAG, Atendimento WhatsApp/Instagram, Outro), Mensagem*.
7. **Rodapé**: logo; Brasil — Rua Itajaí, 535, Caravelas, Ipatinga/MG; EUA — 6 Chatham Rd., Everett, MA; contato@cgmai.com.br; WhatsApp +55 (31) 98030-1211 (https://wa.me/5531980301211); © CGM AI.

## Comportamento
- **Fade de navegação**: ao clicar num item do menu, overlay escurece (~200 ms), a página salta/rola até a seção, overlay clareia. Atualiza a URL com a âncora. Respeita `prefers-reduced-motion` (sem fade, rolagem direta).
- **Revelação ao rolar**: seções entram com fade leve (IntersectionObserver).
- Botão flutuante de WhatsApp no canto inferior.

## Imagens
Ilustrações **SVG próprias**, azul sobre escuro, com animação leve em CSS: fluxo de agente com ferramentas; conectores MCP ligando a IA a sistemas; documentos alimentando uma busca; balões de conversa de WhatsApp e Instagram lado a lado. Trocáveis depois por imagens do cliente. Sem logos de terceiros que impliquem parceria.

## Logo
Mantém o DNA do "cgm" arredondado da CGM IT; o gancho do "g" vira um traço de circuito terminando num nó luminoso; "AI" em destaque; "inteligência artificial" abaixo; gradiente azul. Entregar **2–3 variações em SVG** (horizontal para o menu, compacta/favicon) para o cliente escolher.

## Formulário
- `contato.php` recebe POST; validação no servidor; token CSRF na sessão; campo honeypot; limite simples de envios por IP/sessão.
- Envio por **SMTP autenticado com PHPMailer**; credenciais em `.env` fora da raiz pública. Destino: contato@cgmai.com.br; `Reply-To` = e-mail do visitante.
- Saída escapada com `htmlspecialchars`; resposta com mensagem de sucesso/erro (funciona sem JS; com JS, envio via fetch sem recarregar).

## Estrutura de arquivos (proposta)
```
public/            ← raiz do Nginx
  index.php
  contato.php
  assets/css/site.css   (gerado)
  assets/js/site.js
  assets/img/*.svg
partials/          header.php, footer.php, secoes/*.php
src/               Mailer, Csrf, Config
src/input.css      (fonte do Tailwind)
.env.example
composer.json, package.json, tailwind.config.js
docs/deploy.md
```
Espaço futuro para o SaaS: nova página/rota ou subdomínio, reaproveitando partials e CSS.

## Publicação (docs/deploy.md)
Passo a passo para **Ubuntu + Nginx + PHP-FPM + Let's Encrypt (certbot)**: instalar pacotes, copiar arquivos, `composer install --no-dev`, criar `.env`, server block apontando para `public/`, HTTPS, permissões, teste do formulário. Registros DNS do domínio; nota sobre SPF/DKIM do domínio de e-mail para não cair em spam. Se a VPS usar Apache ou outra distro, adaptar.

## Decisões do Claude (revisáveis pelo cliente)
- PHP alvo: **8.1+**. VPS assumida Ubuntu + Nginx; adaptar se for diferente.
- SMTP totalmente configurável via `.env` (host, porta, usuário, senha, criptografia, remetente, destinatário) — o cliente preenche (decisão do cliente); `deploy.md` traz exemplos genéricos e a seção SPF/DKIM.
- Logo redesenhada em SVG a partir do PNG da CGM IT (`D:\DEV\CGM\cgmit.com\docs\cgm_logo.png`); não há SVG original.
- LGPD: caixa de consentimento obrigatória no formulário + página curta `privacidade.php` (dados usados só para responder ao contato).
- Limite do formulário: 5 envios por IP por hora (arquivo em diretório fora da raiz pública); sem log de conteúdo das mensagens.

## Deixado ao construtor
- Redação final dos textos (pt-BR revisado), dentro da estrutura acima.
- Detalhes das ilustrações e microanimações.
- Meta tags, Open Graph, favicon a partir da logo.
