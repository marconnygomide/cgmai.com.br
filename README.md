# cgmai.com.br

Site institucional da **CGM AI** — Agents, MCP, RAG e atendimento automático no WhatsApp e no Instagram. By [CGM IT](https://www.cgmit.com).

PHP 8.1+ sem framework, Tailwind CSS compilado, PHPMailer para o formulário.

## Rodar localmente
```bash
composer install
npm install
npm run watch                       # recompila o CSS ao salvar
php -S localhost:8000 -t public     # em outro terminal
```
Para testar o envio do formulário, copie `.env.example` para `.env` e preencha o SMTP.

## Testes
```bash
vendor/bin/phpunit
```

## Estrutura
- `public/` — raiz web (`index.php`, `contato.php`, `privacidade.php`, `pacotes/`, `platform/`, assets)
- `lang/pt.php` e `lang/en.php` — **todos os textos do site** (português em `/`, inglês em `/en/`); as chaves dos dois arquivos devem ser as mesmas (há teste para isso)
- `partials/` — pedaços da página, compartilhados pelos dois idiomas

### Seções da home
Ordem definida em `partials/pagina.php`: hero → faixa de pacotes → áreas → CGM AI Platform (Knowledge, Connect, Engage, Agents) → preços → segmentos → sites → como trabalhamos → antes de começar (FAQ) → fale conosco. A página da Platform fica em `/platform/` e `/en/platform/` (`partials/platform-pagina.php`) e a tabela por serviço em `/pacotes/` e `/en/packages/` (`partials/pacotes-pagina.php`).

- **Preços:** `precos.planos` em `lang/pt.php` e `lang/en.php` — CGM Start, CGM Piloto (destaque) e CGM Implantação Assistida, com CTA de WhatsApp por card. A mensalidade da Platform fica em `precos.platform` (faixa abaixo dos cards e página `/platform/`, onde também aparece a implantação da entrada direta, sem o Piloto). Versão em inglês em USD. Site institucional simples de até 3 páginas a partir de R$ 500 no bloco `sites`.
- **Segmentos e mini-cenas:** `segmentos.itens`; cada fala da cena é uma linha `['tipo' => 'cliente'|'ia'|'status', 'texto' => …]`. A animação é só CSS (`.cena-linha` em `src/input.css`) e fica parada para quem pede menos movimento.
- **WhatsApp:** atendimento e teste no 31 99099-7365 (`whatsapp_atendimento.url` e `teste_whatsapp.url`); só o card da Implantação Assistida chama o 31 98030-1211.
- **Formulário:** as opções de "O que você procura" e "Ramo" estão em `ContactForm::SERVICOS` e `ContactForm::RAMOS` (rótulos do e-mail) e em `contato.servicos`/`contato.ramos` (rótulos da página). Links como `/?interesse=platform#contato` e `/?ramo=outro#contato` já abrem o formulário com a opção escolhida.
- `src/` — classes do formulário (`Config`, `Csrf`, `RateLimiter`, `ContactForm`, `Mailer`) e `input.css` do Tailwind
- `storage/` — limite de envios e log de falhas de e-mail (fora da web)

## Trocar a logo
Há três variações em `public/assets/img/` (`logo-a.svg`, `logo-b.svg`, `logo-c.svg`; a C é a escolhida). A usada no site é definida em `partials/logo.php`.

## Publicar
Veja [docs/deploy.md](docs/deploy.md). Antes de publicar, rode `npm run build` e faça commit do `site.css`.

## Cartão digital
Páginas estáticas em `/cartao/` (pt) e `/en/card/` (en). Os dados ficam em `card/cartao.json`; vCard, QR Codes, prévias e ícone são gerados por `tools/build_card.py`:
```bash
python -m venv .venv
.venv/Scripts/python -m pip install -r requirements-dev.txt   # Linux/Mac: .venv/bin/python
.venv/Scripts/python tools/build_card.py
.venv/Scripts/python -m pytest tools/tests
```
Ao mudar um dado, ajuste também o texto das duas páginas (`public/cartao/index.html` e `public/en/card/index.html`); os testes acusam divergência. Os arquivos gerados são versionados, então o servidor não precisa de Python.

**A URL do QR Code é permanente:** cartões já impressos ou salvos apontam para `https://cgmai.com.br/cartao/` e `/en/card/`. Não mude esses endereços.

Depois de publicar, confira no servidor: `curl -I https://cgmai.com.br/cartao/cgm-ai-marconny.vcf` deve responder `Content-Type: text/vcard`; teste "Salvar contato" no iPhone e no Android, a prévia do link no WhatsApp e a leitura do QR com a câmera.
