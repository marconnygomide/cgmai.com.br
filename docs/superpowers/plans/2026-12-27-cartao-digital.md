# Cartão de visita digital CGM AI — Plano de implementação

> **Para agentes:** use superpowers:executing-plans. Passos em checkbox (`- [ ]`).

**Objetivo:** cartão digital de Marconny Gomide pela CGM AI, em pt e en, aberto por link ou QR Code, com botões Salvar contato (vCard), WhatsApp e Compartilhar.

**Base:** adaptação do plano da CGM IT (`D:\DEV\CGM\cgmit.com\docs\2026-12-26-cartao-digital.md`), com as decisões do dono em 2026-12-27. Onde divergirem, vale este documento.

**Arquitetura:** páginas estáticas em `public/cartao/index.html` (pt-BR) e `public/en/card/index.html` (en-US), servidas pelo `.htaccess` da raiz (que já manda tudo para `public/`). vCard, QR, prévia e ícone são gerados por `tools/build_card.py` a partir de `card/cartao.json`. Sem PHP, sem back-end, sem recursos de terceiros no carregamento além da fonte Inter já usada pelo site.

**Stack:** HTML/CSS/JS puro; Python ≥ 3.9 só no build e nos testes, em `venv` (`.venv/`). Dependências só de desenvolvimento em `requirements-dev.txt`: `segno` (QR), `Pillow` (PNG), `fonttools` (contornos da Keedy para desenhar a logo em PNG), `pytest`, `beautifulsoup4`.

## Dados (aprovados em 2026-12-27)
- Nome: `Marconny Gomide` (N: `Gomide;Marconny;;;`).
- Cargo pt: `Engenheiro de Dados & IA` · en: `Data & AI Engineer`.
- Empresa: `CGM AI`.
- Telefone do contato: `+55 31 98030-1211` (exibição `+55 (31) 98030-1211`).
- WhatsApp (botão e 2º telefone do vCard com rótulo "WhatsApp"): `+55 31 99099-7365` → `https://wa.me/5531990997365`.
- E-mail: `contato@cgmai.com.br`.
- Site: `https://cgmai.com.br/` (pt) e `https://cgmai.com.br/en/` (en).
- Endereços iguais ao rodapé do site: BR `Rua Itajaí, 535, Caravelas, Ipatinga/MG, Brasil` (en: `Brazil`); EUA `6 Chatham Rd., Everett, MA, USA`. Na página en, EUA primeiro.
- Imagem: logo C da CGM AI (sem foto). Nenhum link extra.
- URLs finais (QR, canonical, og:url): `https://cgmai.com.br/cartao/` e `https://cgmai.com.br/en/card/`.

## Restrições
- Visual do site: fundo `#090d16`, azuis `#1d4ed8`/`#2563eb`/`#3b82f6`, claros `#dbeafe`/`#eff6ff`, Inter; botão primário azul.
- vCard 3.0, UTF-8, CRLF, dobra em 75 octetos, escape de `\ , ;` e quebra de linha. `PHOTO` = logo em PNG (256 px), arquivo < 60 KB.
- `.htaccess` da raiz: `DirectoryIndex index.php index.html`; `AddType "text/vcard; charset=utf-8" .vcf`; sem `Content-Disposition: attachment`.
- `.gitattributes`: `*.vcf eol=crlf` (antes da regra geral `eol=lf`).
- QR: módulos `#090d16` sobre branco, zona de silêncio 4, correção M, conteúdo = URL final do idioma.
- A fonte Keedy (`docs/keedsb__.TTF`) só é lida no build local; nunca é versionada nem publicada. Os PNGs gerados são versionados, então o teste de build atualizado é pulado se a fonte não existir.
- Página utilizável sem JS; `prefers-reduced-motion` respeitado; alvos de toque ≥ 48 px.
- Commits em Conventional Commits, PT-BR, na branch `feat/cartao`. Commit e push só quando o dono pedir.

## Arquivos
```
card/cartao.json                        fonte única de dados
tools/build_card.py                     gera vcf, QR (svg+png), og-card.png, apple-touch-icon.png, logo-card.png
tools/tests/test_card.py                testes (pytest)
requirements-dev.txt
public/cartao/index.html                pt
public/cartao/cgm-ai-marconny.vcf       vCard (gerado; usado pelos dois idiomas)
public/cartao/qr-cartao.svg|png         QR pt (gerado)
public/cartao/manifest.webmanifest
public/en/card/index.html               en
public/en/card/qr-card.svg|png          QR en (gerado)
public/en/card/manifest.webmanifest
public/assets/img/og-card.png           prévia 1200×630 (gerada)
public/assets/img/apple-touch-icon.png  180×180 (gerado)
public/assets/css/card.css              estilos só do cartão (CSS puro, sem Tailwind)
public/assets/js/card.js                compartilhar nativo + QR em tela cheia + wake lock
```

## Foco de revisão
1. vCard abre "Novo contato" no iPhone: CRLF preservado no arquivo publicado, MIME `text/vcard`.
2. QR aponta para a URL final exata (sem `www`, com barra), nunca para `localhost`.
3. Telefone, e-mail e endereços iguais aos do site (sem divergência com `partials/footer.php`).
4. Sem JS: botões viram links (`.vcf`, `wa.me`, `wa.me/?text=`), QR visível na página.
5. Prévia do WhatsApp: `og:image` absoluta, 1200×630, < 300 KB; `og:url` = canonical.

---

### Tarefa 1: Dados, gerador e vCard
- [ ] `requirements-dev.txt` + `.venv`; testes que falham: dados completos, URLs finais, dados iguais ao rodapé do site, vCard (CRLF/versão, campos, escape, dobra ≤ 75 octetos, PHOTO PNG, < 60 KB), build atualizado (byte a byte; pula sem a fonte).
- [ ] `card/cartao.json`; `tools/build_card.py` com `load_card()`, `build_vcard(card) -> bytes`, `build_qr(url, svg, png)`, `render_logo(size) -> Image`, `build_og_image(card, path)`, `build_touch_icon(path)`, `main(out_root)`. Saída determinística.
- [ ] `.gitattributes` e `.htaccess`. Pytest → PASS. Commit `feat(cartao): dados, gerador e vCard do cartão digital`.

### Tarefa 2: Páginas pt e en
- [ ] Testes que falham (pt/en): `lang`, title, description, canonical, hreflang cruzado, `og:*` (`og:type=profile`), nome/cargo/empresa/telefone/e-mail/endereços na ordem do idioma, botões (Salvar = `/cartao/cgm-ai-marconny.vcf`; WhatsApp = `https://wa.me/5531990997365`; Compartilhar = `wa.me/?text=` + mensagem + URL codificada, com `data-share`; Mostrar QR = `#qr`), QR com `alt`, `apple-touch-icon`, manifest, `theme-color #090d16`, arquivos referenciados existem, cartão fora do menu do site.
- [ ] HTML (uma coluna ~440 px: PT|EN → logo → nome → cargo → empresa → botões → contatos → endereços → "by CGM IT" e "Ver o site"), `card.css`, `card.js`, manifests. Pytest → PASS. Commit `feat(cartao): páginas pt e en do cartão digital`.

### Tarefa 3: Verificação e publicação
- [ ] Servidor local; capturas 375×812 e 414×896; `#qr` em tela cheia; sem JS tudo visível; `.vcf` com CRLF.
- [ ] `docs/deploy.md`: seção "Cartão digital" (como atualizar os dados, aviso de que a URL do QR é permanente) e checklist pós-publicação (o dono executa: `curl -I`, iPhone, Android, prévia do WhatsApp, leitura do QR com câmera real). Commit `docs(cartao): publicação e checklist do cartão`.

## Riscos
- Android varia por fabricante ao abrir `.vcf`: texto sob o botão "Abre o arquivo de contato; confirme para salvar."
- Navegador interno do WhatsApp no Android pode bloquear o download: abrir no Chrome.
- Rótulo "WhatsApp" no 2º telefone pode aparecer como "Celular" em alguns Androids.
