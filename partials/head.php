<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="<?= e(t('html_lang')) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
// Páginas internas podem trazer $metaPagina = ['titulo', 'descricao', 'pt' => url, 'en' => url].
$meta = $metaPagina ?? null;
$urlPt = 'https://cgmai.com.br' . ($meta['pt'] ?? '/');
$urlEn = 'https://cgmai.com.br' . ($meta['en'] ?? '/en/');
$urlAtual = CgmAi\I18n::lang() === 'en' ? $urlEn : $urlPt;
$descricao = $meta['descricao'] ?? t('meta.description');
?>
<title><?= e($meta['titulo'] ?? $tituloPagina ?? t('meta.title')) ?></title>
<meta name="description" content="<?= e($descricao) ?>">
<?php if ($meta !== null): ?>
<link rel="canonical" href="<?= e($urlAtual) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($meta['titulo'] ?? t('meta.title')) ?>">
<meta property="og:description" content="<?= e($meta['descricao'] ?? t('meta.og_description')) ?>">
<meta property="og:url" content="<?= e($meta !== null ? $urlAtual : 'https://cgmai.com.br' . t('home')) ?>">
<meta property="og:locale" content="<?= e(t('og_locale')) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?= e($urlPt) ?>">
<link rel="alternate" hreflang="en" href="<?= e($urlEn) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($urlPt) ?>">
<meta name="theme-color" content="#090d16">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/site.css?v=<?= e((string) @filemtime(__DIR__ . '/../public/assets/css/site.css')) ?>">
<script src="/assets/js/site.js" defer></script>
</head>
<body>
<div id="fade" aria-hidden="true"></div>
