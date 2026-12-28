# Publicação do site CGM AI na VPS

Roteiro para **Ubuntu 22.04/24.04 + Nginx + PHP-FPM 8.1+ + HTTPS (Let's Encrypt)**. Os comandos usam `sudo`; troque `usuario@IP_DA_VPS` pelos seus dados.

## 1. DNS
No painel do domínio `cgmai.com.br`, crie:

| Tipo | Nome | Valor |
|------|------|-------|
| A | `@` | IP da VPS |
| A | `www` | IP da VPS |
| AAAA | `@` e `www` | IPv6 da VPS (se houver) |

Espere a propagação (`dig +short cgmai.com.br` deve retornar o IP).

## 2. Pacotes no servidor
```bash
sudo apt update
sudo apt install -y nginx php-fpm php-mbstring php-xml php-curl unzip composer certbot python3-certbot-nginx
php -v   # precisa ser 8.1 ou superior
```

## 3. Enviar os arquivos
Na sua máquina, gere o CSS antes de enviar:
```bash
npm install
npm run build
```
Envie o projeto, sem `node_modules`, `vendor`, `.env` e a pasta `.git`:
```bash
rsync -avz --delete \
  --exclude node_modules --exclude vendor --exclude .env --exclude .git \
  --exclude .superpowers --exclude .playwright-mcp \
  --exclude 'storage/ratelimit/*.json' --exclude 'storage/logs/*.log' \
  ./ usuario@IP_DA_VPS:/var/www/cgmai.com.br/
```
Alternativa: no servidor, `git clone https://github.com/marconnygomide/cgmai.com.br.git /var/www/cgmai.com.br` (e `git pull` para atualizar). O `public/assets/css/site.css` é versionado, então o servidor não precisa de Node — basta rodar `npm run build` e fazer commit antes de publicar.

## 4. Dependências PHP, `.env` e permissões
No servidor:
```bash
cd /var/www/cgmai.com.br
composer install --no-dev --optimize-autoloader
cp .env.example .env
nano .env          # preencha SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, SMTP_SECURE…
sudo chown -R $USER:www-data /var/www/cgmai.com.br
sudo chmod 640 .env
sudo chmod -R 770 storage
```
O `.env` e a pasta `storage/` ficam **fora** de `public/`, que é a única pasta exposta na web.

## Atenção: proxy ou CDN (Cloudflare etc.)
O limite de envios do formulário usa o IP de quem conecta (`REMOTE_ADDR`). Se o site ficar atrás de Cloudflare ou outro proxy, todos os visitantes parecerão ter o mesmo IP e o limite valerá para o site inteiro. Nesse caso, configure no Nginx o módulo `real_ip` (`set_real_ip_from` com as faixas do proxy e `real_ip_header CF-Connecting-IP`) para que o PHP receba o IP real.

## 5. Nginx
Crie `/etc/nginx/sites-available/cgmai.com.br` (ajuste a versão do socket do PHP-FPM, ex.: `php8.3-fpm.sock`, conforme `ls /run/php/`):
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name cgmai.com.br www.cgmai.com.br;
    root /var/www/cgmai.com.br/public;
    index index.php;

    add_header X-Content-Type-Options nosniff always;
    add_header X-Frame-Options SAMEORIGIN always;
    add_header Referrer-Policy strict-origin-when-cross-origin always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~* \.(css|js|svg|png|jpg|webp|woff2)$ {
        expires 30d;
        access_log off;
    }

    location ~ /\. { deny all; }
}
```
Ative e teste:
```bash
sudo ln -s /etc/nginx/sites-available/cgmai.com.br /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

## 6. HTTPS
```bash
sudo certbot --nginx -d cgmai.com.br -d www.cgmai.com.br --redirect
```
O certbot configura o certificado, o redirecionamento de HTTP para HTTPS e a renovação automática (`sudo certbot renew --dry-run` para conferir).

Para que `www` redirecione para o domínio sem `www`, acrescente no bloco HTTPS criado pelo certbot:
```nginx
if ($host = www.cgmai.com.br) { return 301 https://cgmai.com.br$request_uri; }
```

## 7. E-mail sem cair no spam
No DNS do domínio, configure conforme o seu provedor de e-mail (Google Workspace, Zoho, Hostinger etc.):
- **SPF** (TXT em `@`): ex. `v=spf1 include:_spf.google.com ~all` — use o `include` que o provedor indicar.
- **DKIM**: registro TXT gerado no painel do provedor.
- **DMARC** (TXT em `_dmarc`): `v=DMARC1; p=none; rua=mailto:contato@cgmai.com.br`.

Use em `MAIL_FROM` um endereço do próprio domínio autenticado no SMTP (ex.: `contato@cgmai.com.br`).

## 8. Teste
1. Abra `https://cgmai.com.br` e navegue pelo menu.
2. Envie o formulário. A mensagem deve chegar em `MAIL_TO`.
3. Se falhar, veja o motivo em `storage/logs/mail.log` (o visitante só vê uma mensagem amigável).

## Atualizar o site
Na sua máquina: `npm run build`, depois repita o `rsync` do passo 3. Se mudar o `composer.json`, rode `composer install --no-dev --optimize-autoloader` no servidor.

## Usando Apache em vez de Nginx
Aponte o `DocumentRoot` para `/var/www/cgmai.com.br/public`, ative `mod_rewrite` e `php-fpm` (ou `libapache2-mod-php`), e use `sudo certbot --apache`.

## Hospedagem compartilhada (Hostinger)
O projeto fica dentro de `~/domains/cgmai.com.br/public_html` (clonado do GitHub), e o `.htaccess` da raiz serve só a pasta `public/` e bloqueia o resto. Para atualizar:
1. Na sua máquina, rode `npm run build` e faça commit do `public/assets/css/site.css` junto com a mudança (o servidor não tem Node nem precisa dele).
2. Envie ao GitHub.
3. No servidor: `cd ~/domains/cgmai.com.br/public_html && git pull`. Se o `composer.json` mudou, rode também `composer install --no-dev --optimize-autoloader`.
4. Confira `https://cgmai.com.br/`, `/en/`, `/platform/` e `/en/platform/`, e envie uma mensagem de teste pelo formulário.
