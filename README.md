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
- `public/` — raiz web (`index.php`, `contato.php`, `privacidade.php`, assets)
- `lang/pt.php` e `lang/en.php` — **todos os textos do site** (português em `/`, inglês em `/en/`); as chaves dos dois arquivos devem ser as mesmas (há teste para isso)
- `partials/` — pedaços da página, compartilhados pelos dois idiomas
- `src/` — classes do formulário (`Config`, `Csrf`, `RateLimiter`, `ContactForm`, `Mailer`) e `input.css` do Tailwind
- `storage/` — limite de envios e log de falhas de e-mail (fora da web)

## Trocar a logo
Há três variações em `public/assets/img/` (`logo-a.svg`, `logo-b.svg`, `logo-c.svg`; a C é a escolhida). A usada no site é definida em `partials/logo.php`.

## Publicar
Veja [docs/deploy.md](docs/deploy.md). Antes de publicar, rode `npm run build` e faça commit do `site.css`.
