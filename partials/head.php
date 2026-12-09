<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="<?= e(t('html_lang')) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($tituloPagina ?? t('meta.title')) ?></title>
<meta name="description" content="<?= e(t('meta.description')) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e(t('meta.title')) ?>">
<meta property="og:description" content="<?= e(t('meta.og_description')) ?>">
<meta property="og:url" content="https://cgmai.com.br<?= e(t('home')) ?>">
<meta property="og:locale" content="<?= e(t('og_locale')) ?>">
<link rel="alternate" hreflang="pt-BR" href="https://cgmai.com.br/">
<link rel="alternate" hreflang="en" href="https://cgmai.com.br/en/">
<link rel="alternate" hreflang="x-default" href="https://cgmai.com.br/">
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
